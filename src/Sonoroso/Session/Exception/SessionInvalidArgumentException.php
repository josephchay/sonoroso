<?php

declare(strict_types=1);

namespace SonorosoCore\Session\Exception;

class SessionInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}