<?php

namespace SonorosoCore\DataAccessLayer\Mapper;

use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\DataAccessLayer\Mapper\Exception\DataMapperException;
use SonorosoCore\Database\Connection\DatabaseConnectionInterface;

class DataMapperFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return DataMapperInterface|DataMapperInterface[]
     * @throws DataMapperException
     */
    public function create(): DataMapperInterface|array
    {
        if (!$this->ready()) {
            throw new DataMapperException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $credentials = (new $this->dependencies['dataMapperEnvironmentConfigurationClass']([]))->getDbCredentials('mysql');

            $databaseConnectionObject = new $this->dependencies['databaseConnectionClass']($credentials);
            if (!$databaseConnectionObject instanceof DatabaseConnectionInterface) {
                throw new DataMapperException("Invalid database connection object.");
            }

            $instances[] = new DataDataMapper($databaseConnectionObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}