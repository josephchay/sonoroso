<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Error;

class ErrorHandler
{
    public static function handle(string $message, int $code = 0, int $severity = E_ERROR, ?string $file = null, ?int $line = null): void
    {
        if (!(error_reporting() && $severity)) {
            return;
        }

        throw new \ErrorException($message, $code, $severity, $file, $line);
    }
}