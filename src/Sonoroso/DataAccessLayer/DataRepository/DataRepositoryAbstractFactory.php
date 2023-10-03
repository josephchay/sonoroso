<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\DataRepository;

use Codebulous\SonorosoCore\Base\Factory\AbstractBaseFactory;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\Exception\DataRepositoryException;

class DataRepositoryFactory extends AbstractBaseFactory
{
    /**
     * @inheritDoc
     *
     * @return DataRepositoryInterface|DataRepositoryInterface[]
     * @throws DataRepositoryException
     */
    public function create(): DataRepositoryInterface|array
    {
        if (!$this->ready()) {
            throw new DataRepositoryException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $dataRepositoryObject = new $this->dependencies['dataRepositoryClass']();

            if (!$dataRepositoryObject instanceof DataRepositoryInterface) {
                throw new DataRepositoryException("Invalid data repository object.");
            }

            $instances[] = $dataRepositoryObject;
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}