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
}
