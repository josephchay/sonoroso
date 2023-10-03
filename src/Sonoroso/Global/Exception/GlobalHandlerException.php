<?php

namespace Codebulous\SonorosoCore\Global\Exception;

use Codebulous\SonorosoCore\Base\Exception\BaseException;

class GlobalHandlerException extends BaseException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}