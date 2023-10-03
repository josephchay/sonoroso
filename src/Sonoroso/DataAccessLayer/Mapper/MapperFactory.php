<?php

namespace SonorosoCore\DataAccessLayer\Mapper;

use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\DataAccessLayer\Mapper\Exception\MapperException;
use SonorosoCore\Database\Connection\DatabaseConnectionInterface;

class MapperFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return MapperInterface|MapperInterface[]
     * @throws MapperException
     */
    public function create(): MapperInterface|array
    {
        if (!$this->ready()) {
            throw new MapperException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $credentials = (new $this->dependencies['dataMapperEnvironmentConfigurationClass']([]))->getDbCredentials('mysql');

            $databaseConnectionObject = new $this->dependencies['databaseConnectionClass']($credentials);
            if (!$databaseConnectionObject instanceof DatabaseConnectionInterface) {
                throw new MapperException("Invalid database connection object.");
            }

            $instances[] = new Mapper($databaseConnectionObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}