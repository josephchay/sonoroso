<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Database\Connection\Exception;

use Throwable;

class DatabaseConnectionException extends \PDOException
{
    protected $message;

    protected $code;

    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
