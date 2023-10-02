<?php

namespace Codebulous\SonorosoCore\Session\Exception;

class SessionStorageInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}