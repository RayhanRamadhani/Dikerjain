<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

#[Signature('gemini:test {prompt? : Prompt yang akan dikirim ke Gemini} {--model= : Override model Gemini (default dari config)}')]
#[Description('Kirim satu prompt ke API Gemini untuk menguji konfigurasi dan koneksi.')]
class TestGeminiCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $prompt = $this->argument('prompt');

        if (! is_string($prompt) || trim($prompt) === '') {
            $prompt = $this->ask('Prompt yang ingin dikirim ke Gemini');
        }

        $prompt = is_string($prompt) ? trim($prompt) : '';

        if ($prompt === '') {
            $this->error('Prompt tidak boleh kosong.');

            return self::FAILURE;
        }

        $apiKey = $this->stringConfig('services.gemini.key');
        $model = $this->option('model') ?: $this->stringConfig('services.gemini.model');
        $baseUrl = $this->stringConfig('services.gemini.base_url');

        if ($apiKey === '') {
            $this->error('GEMINI_API_KEY belum diisi. Tambahkan dulu di file .env.');

            return self::FAILURE;
        }

        if ($model === '') {
            $this->error('GEMINI_MODEL belum diisi.');

            return self::FAILURE;
        }

        if ($baseUrl === '') {
            $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';
        }

        $endpoint = rtrim($baseUrl, '/').'/models/'.rawurlencode($model).':generateContent';

        $this->line("Mengirim prompt ke model <comment>{$model}</comment>...");

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->acceptJson()
                ->connectTimeout($this->intConfig('services.gemini.connect_timeout', 5))
                ->timeout($this->intConfig('services.gemini.timeout', 60))
                ->post($endpoint, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            $this->error('Gagal terhubung ke API Gemini: '.$exception->getMessage());

            return self::FAILURE;
        }

        $payload = $response->json();

        if (is_array($payload) && isset($payload['error'])) {
            $this->newLine();
            $this->error('API Gemini mengembalikan error:');

            $this->line((string) data_get($payload, 'error.message', $response->body()));

            return self::FAILURE;
        }

        if ($response->failed()) {
            $this->newLine();
            $this->error("Permintaan gagal (HTTP {$response->status()}):");
            $this->line(mb_substr($response->body(), 0, 1000));

            return self::FAILURE;
        }

        $text = $this->extractText($payload);

        if ($text === '') {
            $this->warn('Respons berhasil diterima, tetapi teks jawaban tidak ditemukan.');
            $this->line(mb_substr($response->body(), 0, 1000));

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Respons Gemini:');
        $this->line($text);

        return self::SUCCESS;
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
}
