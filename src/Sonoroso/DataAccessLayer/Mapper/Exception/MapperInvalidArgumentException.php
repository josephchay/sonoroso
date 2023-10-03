<?php

namespace SonorosoCore\DataAccessLayer\Mapper;

class MapperInvalidArgumentException extends \InvalidArgumentException
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}