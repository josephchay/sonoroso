<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\DataRepository;

use Codebulous\SonorosoCore\Base\Factory\BaseAbstractFactory;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\Exception\DataRepositoryException;

class DataRepositoryFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return DataRepositorable|DataRepositorable[]
     * @throws DataRepositoryException
     */
    public function create(): DataRepositorable|array
    {
        if (!$this->ready()) {
            throw new DataRepositoryException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $dataRepositoryObject = new $this->dependencies['dataRepositoryClass']();

            if (!$dataRepositoryObject instanceof DataRepositorable) {
                throw new DataRepositoryException("Invalid data repository object.");
            }

            $instances[] = $dataRepositoryObject;
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}