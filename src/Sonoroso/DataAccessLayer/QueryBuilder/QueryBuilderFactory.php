<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder;

use Codebulous\SonorosoCore\Base\AbstractBaseFactory;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\Exception\QueryBuilderException;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderInterface;

class QueryBuilderFactory extends AbstractBaseFactory
{
    /**
     * @inheritDoc
     *
     * @return QueryBuilderInterface|QueryBuilderInterface[]
     * @throws QueryBuilderException
     */
    public function create(): QueryBuilderInterface|array
    {
        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $queryBuilderObject = new $this->dependencies['queryBuilderClass']();

            if (!$queryBuilderObject instanceof QueryBuilderInterface) {
                throw new QueryBuilderException("Invalid query builder object.");
            }

            $instances[] = $queryBuilderObject;
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}