<?php

namespace Codebulous\SonorosoCore\DataAccessLayer\DataMapper;

class DataMapperInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}