<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

use Codebulous\SonorosoCore\Base\AbstractBaseFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Exception\CrudException;

class EntityManagerFactory extends AbstractBaseFactory
{
    /**
     * @inheritDoc
     *
     * @return EntityManagerInterface|EntityManagerInterface[]
     * @throws CrudException
     */
    public function create(): EntityManagerInterface|array
    {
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