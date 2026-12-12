<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;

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
            temperature: 0.2,
            maxTokens: 1200,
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
     * Send chat messages to Groq and return the assistant message.
     *
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function chat(array $messages, float $temperature, int $maxTokens): string
    {
        $apiKey = $this->stringConfig('services.groq.key');
        $model = $this->stringConfig('services.groq.model');
        $baseUrl = $this->stringConfig('services.groq.base_url');

        if ($apiKey === '' || $model === '') {
            throw AiServiceException::notConfigured();
        }

        if ($baseUrl === '') {
            $baseUrl = 'https://api.groq.com/openai/v1';
        }

        $endpoint = rtrim($baseUrl, '/').'/chat/completions';

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout($this->intConfig('services.groq.connect_timeout', 5))
                ->timeout($this->intConfig('services.groq.timeout', 30))
                ->post($endpoint, [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => $temperature,
                    'max_tokens' => $maxTokens,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Groq connection failed.', [
                'exception' => $exception->getMessage(),
            ]);

            throw AiServiceException::unavailable($exception);
        }

        if ($response->failed()) {
            Log::warning('Groq request failed.', [
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);

            throw AiServiceException::unavailable();
        }

        $content = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            Log::warning('Groq returned an empty response.', [
                'status' => $response->status(),
            ]);

            throw AiServiceException::unavailable();
        }

        return trim($content);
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
                'reason' => 'Belum disebut AI; tetap ditampilkan sesuai urutan default.',
            ];
        }

        return $sorted;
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
            Log::warning('Groq returned an invalid sorting payload.');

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
                $reason = 'Tidak ada alasan dari AI.';
            }

            $order[$id] = [
                'id' => $id,
                'reason' => $reason,
            ];
        }

        if ($order === []) {
            Log::warning('Groq returned no usable task ids.');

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

        Log::warning('Groq returned malformed JSON.');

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
     * Get the system prompt for task prioritization.
     */
    private function sortingSystemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah asisten prioritas tugas untuk aplikasi Dikerjain.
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
Kamu adalah asisten produktivitas untuk aplikasi Dikerjain.
Jawab dalam bahasa Indonesia yang ringkas, praktis, dan suportif.
Gunakan hanya konteks tugas yang diberikan; jangan mengarang tugas atau data pengguna.
Jika pertanyaan meminta memecah tugas, berikan langkah kecil yang bisa langsung dilakukan.
PROMPT;
    }
}
