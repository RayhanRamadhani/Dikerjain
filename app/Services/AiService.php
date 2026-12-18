<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;
use Throwable;

class AiService
{
    /**
     * Ask the AI to prioritize the user's active tasks.
     *
     * @return list<array{id: int, title: string, reason: string}>
     */
    public function sortTasks(User $user): array
    {
        $tasks = $this->activeTasks($user);

        if ($tasks->isEmpty()) {
            return [];
        }

        $context = $this->contextPayload($user, $tasks, includeDescription: false);

        $content = $this->chat(
            messages: [
                [
                    'role' => 'system',
                    'content' => $this->sortingSystemPrompt(),
                ],
                [
                    'role' => 'user',
                    'content' => "Berikut data pengguna dalam JSON. Urutkan tugas aktifnya.\n\n".$this->encode($context),
                ],
            ],
            temperature: 0.5,
            maxTokens: 900,
        );

        return $this->formatSortedTasks($tasks, $this->parseOrder($content, $tasks->modelKeys()));
    }

    /**
     * Ask the AI a question using the user's task context and optional chat history.
     *
     * @param  list<array{role: string, content: string}>  $history
     */
    public function ask(User $user, string $question, array $history = []): string
    {
        $question = trim($question);

        if ($question === '') {
            throw new AiServiceException('Pertanyaan tidak boleh kosong.');
        }

        $tasks = $this->activeTasks($user);
        $context = $this->contextPayload($user, $tasks, includeDescription: true);

        return $this->chat(
            messages: [
                [
                    'role' => 'system',
                    'content' => $this->chatSystemPrompt()."\n\nKonteks pengguna (JSON):\n".$this->encode($context),
                ],
                ...$this->normalizeHistory($history),
                [
                    'role' => 'user',
                    'content' => $question,
                ],
            ],
            temperature: 0.5,
            maxTokens: 900,
        );
    }

    /**
     * Turn a natural-language task description into an ordered task draft.
     *
     * @param  list<array{role: string, content: string}>  $history
     * @return array{
     *     summary: string,
     *     tasks: list<array{
     *         title: string,
     *         description: string|null,
     *         quadrant: string,
     *         is_important: bool,
     *         is_urgent: bool,
     *         deadline: string|null,
     *         reason: string,
     *         subtasks: list<array{
     *             title: string,
     *             quadrant: string,
     *             is_important: bool,
     *             is_urgent: bool
     *         }>
     *     }>
     * }
     */
    public function planTasks(User $user, string $description, array $history = []): array
    {
        $description = trim($description);

        if ($description === '') {
            throw new AiServiceException('Ceritakan dulu tugas yang ingin kamu rencanakan.');
        }

        $context = [
            'today' => now()->toIso8601String(),
            'condition' => $this->latestCondition($user),
        ];

        $content = $this->chat(
            messages: [
                [
                    'role' => 'system',
                    'content' => $this->planningSystemPrompt(),
                ],
                ...$this->normalizeHistory($history),
                [
                    'role' => 'user',
                    'content' => "Konteks pengguna:\n".$this->encode($context)."\n\nDeskripsi tugas dari pengguna:\n".$description,
                ],
            ],
            temperature: 0.2,
            maxTokens: 900,
        );

        $decoded = $this->decodeJson($content);
        $summary = '';
        $rawTasks = $decoded;

        if (is_array($decoded) && (array_key_exists('tasks', $decoded) || array_key_exists('rencana', $decoded))) {
            $summary = $decoded['summary'] ?? $decoded['ringkasan'] ?? '';
            $rawTasks = $decoded['tasks'] ?? $decoded['rencana'] ?? [];
        }

        if (! is_array($rawTasks)) {
            Log::warning('Gemini returned an invalid planning payload.');

            throw AiServiceException::unavailable();
        }

        if (! array_is_list($rawTasks)) {
            $rawTasks = isset($rawTasks['title']) || isset($rawTasks['judul'])
                ? [$rawTasks]
                : array_values($rawTasks);
        }

        $tasks = [];

        foreach (array_slice($rawTasks, 0, 5) as $item) {
            $task = $this->normalizePlanTask($item);

            if ($task !== null) {
                $tasks[] = $task;
            }
        }

        if ($tasks === []) {
            Log::warning('Gemini returned no usable planning tasks.');

            throw AiServiceException::couldNotUnderstand();
        }

        $summary = is_string($summary) ? trim($summary) : '';

        return [
            'summary' => $summary === ''
                ? 'Berikut rencana tugas yang bisa kamu tambahkan ke list.'
                : mb_substr($summary, 0, 1000),
            'tasks' => $tasks,
        ];
    }

    /**
     * Send chat messages to Gemini and return the assistant message.
     *
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function chat(array $messages, float $temperature, int $maxTokens): string
    {
        $apiKey = $this->stringConfig('services.gemini.key');
        $model = $this->stringConfig('services.gemini.model');
        $baseUrl = $this->stringConfig('services.gemini.base_url');

        if ($apiKey === '' || $model === '') {
            throw AiServiceException::notConfigured();
        }

        if ($baseUrl === '') {
            $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';
        }

        $endpoint = rtrim($baseUrl, '/').'/models/'.rawurlencode($model).':generateContent';

        $generationConfig = [
            'temperature' => $temperature,
            'maxOutputTokens' => $maxTokens,
        ];

        $thinkingBudget = config('services.gemini.thinking_budget');

        if (is_numeric($thinkingBudget) && str_contains($model, '2.5') && str_contains($model, 'flash')) {
            $generationConfig['thinkingConfig'] = [
                'thinkingBudget' => (int) $thinkingBudget,
            ];
        }

        $payload = [
            'contents' => $this->normalizeContents($messages),
            'generationConfig' => $generationConfig,
        ];

        $systemInstruction = $this->systemInstruction($messages);

        if ($systemInstruction !== '') {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->acceptJson()
                ->connectTimeout($this->intConfig('services.gemini.connect_timeout', 5))
                ->timeout($this->intConfig('services.gemini.timeout', 60))
                ->post($endpoint, $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Gemini connection failed.', [
                'exception' => $exception->getMessage(),
            ]);

            throw AiServiceException::unavailable($exception);
        }

        if ($response->status() === 429) {
            Log::warning('Gemini rate limited.', [
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);

            throw AiServiceException::rateLimited();
        }

        if ($response->failed()) {
            Log::warning('Gemini request failed.', [
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);

            throw AiServiceException::unavailable();
        }

        $content = $this->extractText($response->json());

        if ($content === '') {
            Log::warning('Gemini returned an empty response.', [
                'status' => $response->status(),
            ]);

            throw AiServiceException::unavailable();
        }

        return $content;
    }

    /**
     * Convert chat messages into Gemini content turns.
     *
     * @param  list<array{role: string, content: string}>  $messages
     * @return list<array{role: string, parts: list<array{text: string}>}>
     */
    private function normalizeContents(array $messages): array
    {
        $contents = [];

        foreach ($messages as $message) {
            $role = $message['role'] ?? null;
            $content = $message['content'] ?? null;

            if (! is_string($content) || trim($content) === '') {
                continue;
            }

            $geminiRole = match ($role) {
                'user' => 'user',
                'assistant' => 'model',
                default => null,
            };

            if ($geminiRole === null) {
                continue;
            }

            $text = trim($content);
            $lastIndex = $contents === [] ? null : array_key_last($contents);

            if ($lastIndex !== null && $contents[$lastIndex]['role'] === $geminiRole) {
                $contents[$lastIndex]['parts'][] = ['text' => $text];

                continue;
            }

            $contents[] = [
                'role' => $geminiRole,
                'parts' => [['text' => $text]],
            ];
        }

        while ($contents !== [] && $contents[0]['role'] === 'model') {
            array_shift($contents);
        }

        return $contents;
    }

    /**
     * Combine the system messages into a single Gemini system instruction.
     *
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function systemInstruction(array $messages): string
    {
        $prompts = [];

        foreach ($messages as $message) {
            $role = $message['role'] ?? null;
            $content = $message['content'] ?? null;

            if ($role === 'system' && is_string($content) && trim($content) !== '') {
                $prompts[] = trim($content);
            }
        }

        return implode("\n\n", $prompts);
    }

    /**
     * Extract the assistant text from a Gemini generateContent response.
     */
    private function extractText(mixed $payload): string
    {
        $parts = data_get($payload, 'candidates.0.content.parts');

        if (! is_array($parts)) {
            return '';
        }

        $texts = [];

        foreach ($parts as $part) {
            $text = is_array($part) ? ($part['text'] ?? null) : null;

            if (is_string($text) && trim($text) !== '') {
                $texts[] = trim($text);
            }
        }

        return trim(implode("\n", $texts));
    }

    /**
     * Get the user's active tasks with their subtask progress.
     *
     * @return Collection<int, Task>
     */
    private function activeTasks(User $user): Collection
    {
        return $user->tasks()
            ->where('status', '!=', 'done')
            ->withCount([
                'subtasks',
                'subtasks as completed_subtasks_count' => fn ($query) => $query->where('is_done', true),
            ])
            ->orderByQuadrant()
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Build the compact context sent to the AI.
     *
     * @param  Collection<int, Task>  $tasks
     * @return array{today: string, condition: array{score: float, label: string, workload: float}|null, tasks: list<array<string, mixed>>}
     */
    private function contextPayload(User $user, Collection $tasks, bool $includeDescription): array
    {
        return [
            'today' => now()->toIso8601String(),
            'condition' => $this->latestCondition($user),
            'tasks' => $this->taskPayload($tasks, $includeDescription),
        ];
    }

    /**
     * Get the user's latest condition log.
     *
     * @return array{score: float, label: string, workload: float}|null
     */
    private function latestCondition(User $user): ?array
    {
        $condition = $user->conditionLogs()->latest('id')->first();

        if ($condition === null) {
            return null;
        }

        return [
            'score' => (float) $condition->score,
            'label' => $condition->label,
            'workload' => (float) $condition->workload,
        ];
    }

    /**
     * Convert tasks into a compact, AI-readable payload.
     *
     * @param  Collection<int, Task>  $tasks
     * @return list<array<string, mixed>>
     */
    private function taskPayload(Collection $tasks, bool $includeDescription): array
    {
        return $tasks
            ->map(function (Task $task) use ($includeDescription): array {
                $payload = [
                    'id' => $task->id,
                    'title' => $task->title,
                    'deadline' => $task->deadline?->toIso8601String(),
                    'is_overdue' => $task->deadline?->isPast() ?? false,
                    'is_important' => $task->is_important,
                    'is_urgent' => $task->is_urgent,
                    'quadrant' => $task->quadrant,
                    'status' => $task->status,
                    'subtask_progress' => [
                        'completed' => (int) $task->completed_subtasks_count,
                        'total' => (int) $task->subtasks_count,
                    ],
                ];

                if ($includeDescription && is_string($task->description) && trim($task->description) !== '') {
                    $payload['description'] = mb_substr(trim($task->description), 0, 300);
                }

                return $payload;
            })
            ->all();
    }

    /**
     * Format the AI order and append any tasks that the model omitted.
     *
     * @param  Collection<int, Task>  $tasks
     * @param  list<array{id: int, reason: string}>  $order
     * @return list<array{id: int, title: string, reason: string}>
     */
    private function formatSortedTasks(Collection $tasks, array $order): array
    {
        $tasksById = $tasks->keyBy('id');
        $sorted = [];
        $includedIds = [];

        foreach ($order as $item) {
            if (! isset($tasksById[$item['id']])) {
                continue;
            }

            $task = $tasksById[$item['id']];
            $sorted[] = [
                'id' => $task->id,
                'title' => $task->title,
                'reason' => $item['reason'],
            ];
            $includedIds[$task->id] = true;
        }

        foreach ($tasks as $task) {
            if (isset($includedIds[$task->id])) {
                continue;
            }

            $sorted[] = [
                'id' => $task->id,
                'title' => $task->title,
                'reason' => 'Belum disebut Bima; tetap ditampilkan sesuai urutan default.',
            ];
        }

        return $sorted;
    }

    /**
     * Normalize one task returned by the planning prompt.
     *
     * @return array{
     *     title: string,
     *     description: string|null,
     *     quadrant: string,
     *     is_important: bool,
     *     is_urgent: bool,
     *     deadline: string|null,
     *     reason: string,
     *     subtasks: list<array{
     *         title: string,
     *         quadrant: string,
     *         is_important: bool,
     *         is_urgent: bool
     *     }>
     * }|null
     */
    private function normalizePlanTask(mixed $item): ?array
    {
        if (! is_array($item)) {
            return null;
        }

        $rawTitle = $item['title'] ?? $item['judul'] ?? null;
        $title = is_string($rawTitle) ? trim($rawTitle) : '';

        if ($title === '') {
            return null;
        }

        $quadrant = $this->normalizeQuadrant(
            $item['quadrant'] ?? $item['priority'] ?? null,
            $item['is_important'] ?? $item['important'] ?? null,
            $item['is_urgent'] ?? $item['urgent'] ?? null,
        );

        [$isImportant, $isUrgent] = $this->quadrantBooleans($quadrant);

        $description = $item['description'] ?? $item['deskripsi'] ?? null;
        $description = is_string($description) ? trim($description) : '';

        $reason = $item['reason'] ?? $item['alasan'] ?? '';
        $reason = is_string($reason) ? trim($reason) : '';

        return [
            'title' => mb_substr($title, 0, 255),
            'description' => $description === '' ? null : mb_substr($description, 0, 5000),
            'quadrant' => $quadrant,
            'is_important' => $isImportant,
            'is_urgent' => $isUrgent,
            'deadline' => $this->normalizeDeadline($item['deadline'] ?? $item['tenggat'] ?? null),
            'reason' => $reason === '' ? 'Tidak ada alasan dari Bima.' : mb_substr($reason, 0, 240),
            'subtasks' => $this->normalizePlanSubtasks(
                $item['subtasks'] ?? $item['sub_tasks'] ?? [],
                $quadrant,
            ),
        ];
    }

    /**
     * Normalize subtasks returned by the planning prompt.
     *
     * @return list<array{
     *     title: string,
     *     quadrant: string,
     *     is_important: bool,
     *     is_urgent: bool
     * }>
     */
    private function normalizePlanSubtasks(mixed $rawSubtasks, string $parentQuadrant): array
    {
        if (! is_array($rawSubtasks)) {
            return [];
        }

        $subtasks = [];

        foreach (array_slice(array_values($rawSubtasks), 0, 5) as $rawSubtask) {
            if (is_string($rawSubtask)) {
                $title = trim($rawSubtask);
                $quadrant = $parentQuadrant;
            } elseif (is_array($rawSubtask)) {
                $rawTitle = $rawSubtask['title'] ?? $rawSubtask['judul'] ?? null;
                $title = is_string($rawTitle) ? trim($rawTitle) : '';
                $rawQuadrant = $rawSubtask['quadrant'] ?? $rawSubtask['priority'] ?? null;
                $rawImportant = $rawSubtask['is_important'] ?? $rawSubtask['important'] ?? null;
                $rawUrgent = $rawSubtask['is_urgent'] ?? $rawSubtask['urgent'] ?? null;

                $quadrant = $rawQuadrant === null && $rawImportant === null && $rawUrgent === null
                    ? $parentQuadrant
                    : $this->normalizeQuadrant($rawQuadrant, $rawImportant, $rawUrgent);
            } else {
                continue;
            }

            if ($title === '') {
                continue;
            }

            [$isImportant, $isUrgent] = $this->quadrantBooleans($quadrant);

            $subtasks[] = [
                'title' => mb_substr($title, 0, 255),
                'quadrant' => $quadrant,
                'is_important' => $isImportant,
                'is_urgent' => $isUrgent,
            ];
        }

        return $subtasks;
    }

    /**
     * Normalize an Eisenhower quadrant from a label or a pair of booleans.
     */
    private function normalizeQuadrant(mixed $rawQuadrant, mixed $rawImportant = null, mixed $rawUrgent = null): string
    {
        if (is_string($rawQuadrant) && preg_match('/Q[1-4]/i', $rawQuadrant, $matches) === 1) {
            return strtoupper($matches[0]);
        }

        $isImportant = filter_var($rawImportant, FILTER_VALIDATE_BOOLEAN);
        $isUrgent = filter_var($rawUrgent, FILTER_VALIDATE_BOOLEAN);

        return match (true) {
            $isImportant && $isUrgent => 'Q1',
            $isImportant => 'Q2',
            $isUrgent => 'Q3',
            default => 'Q4',
        };
    }

    /**
     * Convert a quadrant into its importance and urgency booleans.
     *
     * @return array{0: bool, 1: bool}
     */
    private function quadrantBooleans(string $quadrant): array
    {
        return match ($quadrant) {
            'Q1' => [true, true],
            'Q2' => [true, false],
            'Q3' => [false, true],
            default => [false, false],
        };
    }

    /**
     * Normalize an optional deadline returned by the AI.
     */
    private function normalizeDeadline(mixed $rawDeadline): ?string
    {
        if (! is_string($rawDeadline) || trim($rawDeadline) === '') {
            return null;
        }

        $rawDeadline = trim($rawDeadline);

        try {
            $deadline = CarbonImmutable::parse($rawDeadline);
        } catch (Throwable) {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDeadline) === 1) {
            $deadline = $deadline->endOfDay();
        }

        return $deadline->toDateTimeString();
    }

    /**
     * Parse and validate the sorting JSON returned by the AI.
     *
     * @param  list<int>  $validIds
     * @return list<array{id: int, reason: string}>
     */
    private function parseOrder(string $content, array $validIds): array
    {
        $decoded = $this->decodeJson($content);

        if (is_array($decoded)) {
            foreach (['order', 'tasks'] as $key) {
                if (array_key_exists($key, $decoded) && is_array($decoded[$key])) {
                    $decoded = $decoded[$key];
                    break;
                }
            }
        }

        if (! is_array($decoded) || ! array_is_list($decoded)) {
            Log::warning('Gemini returned an invalid sorting payload.');

            throw AiServiceException::unavailable();
        }

        $validIds = array_flip($validIds);
        $order = [];

        foreach ($decoded as $item) {
            if (! is_array($item)) {
                continue;
            }

            $id = $item['id'] ?? null;

            if (! is_int($id) && ! (is_string($id) && ctype_digit($id))) {
                continue;
            }

            $id = (int) $id;

            if (! isset($validIds[$id]) || isset($order[$id])) {
                continue;
            }

            $reason = $item['alasan'] ?? $item['reason'] ?? '';

            if (! is_string($reason)) {
                $reason = '';
            }

            $reason = trim(mb_substr($reason, 0, 240));

            if ($reason === '') {
                $reason = 'Tidak ada alasan dari Bima.';
            }

            $order[$id] = [
                'id' => $id,
                'reason' => $reason,
            ];
        }

        if ($order === []) {
            Log::warning('Gemini returned no usable task ids.');

            throw AiServiceException::unavailable();
        }

        return array_values($order);
    }

    /**
     * Decode JSON content, tolerating markdown fences and surrounding text.
     */
    private function decodeJson(string $content): mixed
    {
        $content = trim($content);
        $content = preg_replace('/^```(?:json)?\s*/i', '', $content) ?? $content;
        $content = preg_replace('/\s*```$/', '', $content) ?? $content;

        try {
            return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            // Try to recover the first complete JSON array or object.
        }

        foreach ([['[', ']'], ['{', '}']] as [$opening, $closing]) {
            $start = strpos($content, $opening);
            $end = strrpos($content, $closing);

            if ($start === false || $end === false || $end <= $start) {
                continue;
            }

            try {
                return json_decode(substr($content, $start, $end - $start + 1), true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                //
            }
        }

        Log::warning('Gemini returned malformed JSON.');

        throw AiServiceException::unavailable();
    }

    /**
     * Normalize chat history before sending it to the API.
     *
     * @param  array<int, mixed>  $history
     * @return list<array{role: string, content: string}>
     */
    private function normalizeHistory(array $history): array
    {
        $normalized = [];

        foreach (array_slice($history, -10) as $message) {
            if (! is_array($message)) {
                continue;
            }

            $role = $message['role'] ?? null;
            $content = $message['content'] ?? null;

            if (! in_array($role, ['user', 'assistant'], true) || ! is_string($content)) {
                continue;
            }

            $content = trim(mb_substr($content, 0, 2000));

            if ($content === '') {
                continue;
            }

            $normalized[] = [
                'role' => $role,
                'content' => $content,
            ];
        }

        return $normalized;
    }

    /**
     * Encode context for the prompt without escaping readable characters.
     */
    private function encode(mixed $value): string
    {
        return json_encode(
            $value,
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE,
        );
    }

    /**
     * Read a trimmed string from configuration.
     */
    private function stringConfig(string $key): string
    {
        $value = config($key);

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Read a positive integer from configuration.
     */
    private function intConfig(string $key, int $default): int
    {
        $value = config($key);

        return is_numeric($value) ? max(1, (int) $value) : $default;
    }

    /**
     * Get the system prompt for turning a description into an ordered task plan.
     */
    private function planningSystemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah Bima, asisten perencana tugas untuk aplikasi Dikerjain.
Pecah deskripsi pengguna menjadi tugas dan subtugas yang konkret, lalu urutkan tugas dari prioritas tertinggi ke terendah.
Gunakan kuadran Eisenhower: Q1 = penting dan mendesak, Q2 = penting tetapi tidak mendesak, Q3 = tidak penting tetapi mendesak, Q4 = tidak penting dan tidak mendesak.
Gunakan riwayat percakapan hanya sebagai konteks tambahan. Fokus pada permintaan terbaru pengguna dan jangan mengulang tugas yang sudah dibuat kecuali diminta.
Gunakan hanya informasi dari deskripsi pengguna. Jangan mengarang tugas, tanggal, atau data yang tidak disebut atau tersirat.
Jika tidak ada tenggat, isi deadline dengan null. Jika ada waktu relatif seperti "besok" atau "minggu depan", ubah berdasarkan tanggal hari ini.
Balas HANYA dengan JSON object valid tanpa markdown dan tanpa teks tambahan.
Format:
{
  "summary": "ringkasan rencana prioritas, maksimal 3 kalimat",
  "tasks": [
    {
      "title": "judul tugas",
      "description": "deskripsi singkat atau null",
      "quadrant": "Q1",
      "deadline": "YYYY-MM-DDTHH:MM:SS" atau null,
      "reason": "alasan prioritas, maksimal 20 kata",
      "subtasks": [
        {"title": "langkah kecil", "quadrant": "Q1"}
      ]
    }
  ]
}
Sertakan 1 sampai 5 tugas. Maksimal 5 subtugas per tugas. Jangan mengulang tugas. Urutkan tasks dari prioritas tertinggi.
PROMPT;
    }

    /**
     * Get the system prompt for task prioritization.
     */
    private function sortingSystemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah Bima, asisten prioritas tugas untuk aplikasi Dikerjain.
Urutkan tugas aktif pengguna dari yang paling penting untuk dikerjakan lebih dulu.
Pertimbangkan kuadran Eisenhower (Q1 paling penting dan mendesak, lalu Q2, Q3, Q4), deadline terdekat, progres subtugas, status, dan kondisi terakhir pengguna.
Jangan mengubah data tugas.
Balas HANYA dengan JSON array valid tanpa markdown dan tanpa penjelasan tambahan.
Format setiap item: {"id": 12, "alasan": "alasan singkat maksimal 20 kata"}.
Sertakan setiap id tepat satu kali.
PROMPT;
    }

    /**
     * Get the system prompt for question answering.
     */
    private function chatSystemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah Bima, asisten produktivitas untuk aplikasi Dikerjain.
Jawab dalam bahasa Indonesia yang ringkas, praktis, dan suportif.
Gunakan hanya konteks tugas yang diberikan; jangan mengarang tugas atau data pengguna.
Jika pertanyaan meminta memecah tugas, berikan langkah kecil yang bisa langsung dilakukan.
PROMPT;
    }
}
