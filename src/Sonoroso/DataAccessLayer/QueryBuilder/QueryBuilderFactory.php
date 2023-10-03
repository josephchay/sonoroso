<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\QueryBuilder;

use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\DataAccessLayer\QueryBuilder\Exception\QueryBuilderException;

class QueryBuilderFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return QueryBuilderable|QueryBuilderable[]
     * @throws QueryBuilderException
     */
    public function create(): QueryBuilderable|array
    {
        if (!$this->ready()) {
            throw new QueryBuilderException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $queryBuilderObject = new $this->dependencies['queryBuilderClass']();

            if (!$queryBuilderObject instanceof QueryBuilderable) {
                throw new QueryBuilderException("Invalid query builder object.");
            }

            $instances[] = $queryBuilderObject;
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}