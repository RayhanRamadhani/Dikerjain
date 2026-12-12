<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Http\Requests\AskAiRequest;
use App\Services\AiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiController extends Controller
{
    /**
     * Display the AI assistant page.
     */
    public function index(Request $request): View
    {
        return view('ai.index', [
            'chatHistory' => $this->chatHistory($request),
            'sortedTasks' => $this->sortedTasks($request),
            'activeTaskCount' => $request->user()->tasks()->where('status', '!=', 'done')->count(),
        ]);
    }

    /**
     * Ask the AI to prioritize the user's active tasks.
     */
    public function sort(Request $request, AiService $aiService): RedirectResponse
    {
        $request->session()->forget('ai_sort_result');

        try {
            $sortedTasks = $aiService->sortTasks($request->user());
        } catch (AiServiceException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if ($sortedTasks === []) {
            return back()->with('status', 'Belum ada tugas aktif untuk diurutkan.');
        }

        return redirect()
            ->route('ai.index')
            ->with('ai_sort_result', $sortedTasks)
            ->with('status', 'Tugas berhasil diurutkan oleh AI.');
    }

    /**
     * Answer a question using the user's task context.
     */
    public function ask(AskAiRequest $request, AiService $aiService): RedirectResponse
    {
        $question = (string) $request->validated('question');
        $chatHistory = $this->chatHistory($request);

        try {
            $answer = $aiService->ask($request->user(), $question, $chatHistory);
        } catch (AiServiceException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        $chatHistory[] = [
            'role' => 'user',
            'content' => $question,
        ];
        $chatHistory[] = [
            'role' => 'assistant',
            'content' => $answer,
        ];

        $request->session()->put('ai_chat', array_slice($chatHistory, -20));

        return redirect()->route('ai.index');
    }

    /**
     * Clear the AI chat history and the last sorted result.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget(['ai_chat', 'ai_sort_result']);

        return redirect()
            ->route('ai.index')
            ->with('status', 'Riwayat AI dibersihkan.');
    }

    /**
     * Get a validated chat history from the session.
     *
     * @return list<array{role: string, content: string}>
     */
    private function chatHistory(Request $request): array
    {
        $history = $request->session()->get('ai_chat', []);

        if (! is_array($history)) {
            return [];
        }

        return array_values(array_filter($history, function (mixed $message): bool {
            return is_array($message)
                && in_array($message['role'] ?? null, ['user', 'assistant'], true)
                && is_string($message['content'] ?? null);
        }));
    }

    /**
     * Get a validated sorted result from the session.
     *
     * @return list<array{id: int, title: string, reason: string}>
     */
    private function sortedTasks(Request $request): array
    {
        $sortedTasks = $request->session()->get('ai_sort_result', []);

        if (! is_array($sortedTasks)) {
            return [];
        }

        return array_values(array_filter($sortedTasks, function (mixed $item): bool {
            return is_array($item)
                && is_int($item['id'] ?? null)
                && is_string($item['title'] ?? null)
                && is_string($item['reason'] ?? null);
        }));
    }
}
