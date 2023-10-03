<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\Repository;

use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\DataAccessLayer\Repository\Exception\RepositoryException;

class RepositoryFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return RepositoryInterface|RepositoryInterface[]
     * @throws RepositoryException
     */
    public function create(): RepositoryInterface|array
    {
        if (!$this->ready()) {
            throw new RepositoryException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $dataRepositoryObject = new $this->dependencies['dataRepositoryClass']();

            if (!$dataRepositoryObject instanceof RepositoryInterface) {
                throw new RepositoryException("Invalid data repository object.");
            }

            $instances[] = $dataRepositoryObject;
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}