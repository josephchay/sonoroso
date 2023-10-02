<?php

namespace Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\Exception;

class QueryBuilderException extends \Exception
{

    /**
     * @param string $string
     */
    public function __construct(string $string)
    {
    }
}