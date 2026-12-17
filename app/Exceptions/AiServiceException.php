<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class AiServiceException extends Exception
{
    /**
     * Create an exception for missing AI configuration.
     */
    public static function notConfigured(): self
    {
        return new self('Layanan AI belum dikonfigurasi.');
    }

    /**
     * Create an exception for an unavailable or invalid AI response.
     */
    public static function unavailable(?Throwable $previous = null): self
    {
        return new self('AI lagi sibuk, coba lagi.', previous: $previous);
    }

    /**
     * Create an exception for a temporary AI rate limit.
     */
    public static function rateLimited(): self
    {
        return new self('AI sedang mencapai batas permintaan. Tunggu sebentar, lalu coba lagi.');
    }

    /**
     * Create an exception for a plan that could not be understood.
     */
    public static function couldNotUnderstand(): self
    {
        return new self('AI belum bisa memahami daftar tugasnya. Coba jelaskan lebih spesifik.');
    }
}
