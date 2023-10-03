<?php

namespace SonorosoCore\DataAccessLayer\Mapper;

class DataMapperInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}