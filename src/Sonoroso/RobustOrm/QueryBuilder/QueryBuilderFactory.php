<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\RobustOrm\QueryBuilder;

use Codebulous\SonorosoCore\RobustOrm\QueryBuilder\Exception\QueryBuilderException;
use Codebulous\SonorosoCore\RobustOrm\QueryBuilder\QueryBuilder;
use Codebulous\SonorosoCore\RobustOrm\QueryBuilder\QueryBuilderInterface;

class QueryBuilderFactory
{
    public function __construct()
    {

    }

    /**
     * @param string $queryBuilderStr
     * @return \Codebulous\SonorosoCore\RobustOrm\QueryBuilder\QueryBuilderInterface
     * @throws QueryBuilderException
     */
    public function create(string $queryBuilderStr): QueryBuilderInterface
    {
        $queryBuilderObj = new $queryBuilderStr();

        if (!$queryBuilderStr instanceof  QueryBuilderInterface) {
            throw new QueryBuilderException("Invalid database connection object. Argument for `\$queryBuilderStr`: $queryBuilderStr");
        }

        return $queryBuilderObj;
    }
}