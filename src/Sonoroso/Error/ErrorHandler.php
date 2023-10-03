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

    public static function handleException($exception): void
    {
        $code = $exception->getCode();

        if ($code != 404) {
            $code = 500;
        }

        http_response_code($code);

        $error = true;

        echo "<h1>Fatal Error</h1>";
        echo "<p>Uncaught exception: " . get_class($exception) . "</p>";
        echo "<p>Message: " . $exception->getMessage() . "</p>";
        echo "<p>Stack trace: " . $exception->getTraceAsString() . "</p>";
        echo "<p>Thrown in " . $exception->getFile() . " on line " . $exception->getLine() . "</p>";
    }
}