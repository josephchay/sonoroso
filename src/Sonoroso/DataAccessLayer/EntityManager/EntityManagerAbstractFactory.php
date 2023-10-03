<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

use Codebulous\SonorosoCore\Base\Factory\AbstractBaseFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Exception\CrudException;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Exception\EntityManagerException;

class EntityManagerFactory extends AbstractBaseFactory
{
    /**
     * @inheritDoc
     *
     * @return EntityManagerInterface|EntityManagerInterface[]
     * @throws EntityManagerException|CrudException
     */
    public function create(): EntityManagerInterface|array
    {
        if (!$this->ready()) {
            throw new EntityManagerException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $crudObject = new $this->dependencies['crudClass'](
                $this->dependencies['dataMapperObject'],
                $this->dependencies['queryBuilderObject'],
                $this->dependencies['tableName'],
                $this->dependencies['keyName'],
                $this->dependencies['options'],
            );

            if (!$crudObject instanceof CrudInterface) {
                throw new CrudException("Invalid Crud object.");
            }

            $instances[] = new EntityManager($crudObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}