<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\EntityManager;

use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\DataAccessLayer\EntityManager\Exception\CrudException;
use SonorosoCore\DataAccessLayer\EntityManager\Exception\EntityManagerException;

class EntityManagerFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return EntityManagerable|EntityManagerable[]
     * @throws EntityManagerException|CrudException
     */
    public function create(): EntityManagerable|array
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

            if (!$crudObject instanceof Crudable) {
                throw new CrudException("Invalid Crud object.");
            }

            $instances[] = new EntityManager($crudObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}