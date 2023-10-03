<?php

namespace SonorosoCore\Global\Exception;

use SonorosoCore\Base\Exception\BaseException;

class GlobalHandlerException extends BaseException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}