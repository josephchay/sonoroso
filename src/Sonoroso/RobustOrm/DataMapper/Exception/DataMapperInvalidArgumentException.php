<?php

namespace Codebulous\SonorosoCore\RobustOrm\DataMapper;

class DataMapperInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}