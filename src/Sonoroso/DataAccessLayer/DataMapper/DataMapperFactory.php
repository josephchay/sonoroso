<?php

namespace Codebulous\SonorosoCore\DataAccessLayer\DataMapper;

use Codebulous\SonorosoCore\Base\Factory\BaseAbstractFactory;
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\Exception\DataMapperException;
use Codebulous\SonorosoCore\Database\Connection\DatabaseConnectionable;

class DataMapperFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return DataMapperable|DataMapperable[]
     * @throws DataMapperException
     */
    public function create(): DataMapperable|array
    {
        if (!$this->ready()) {
            throw new DataMapperException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $credentials = (new $this->dependencies['dataMapperEnvironmentConfigurationClass']([]))->getDbCredentials('mysql');

            $databaseConnectionObject = new $this->dependencies['databaseConnectionClass']($credentials);
            if (!$databaseConnectionObject instanceof DatabaseConnectionable) {
                throw new DataMapperException("Invalid database connection object.");
            }

            $instances[] = new DataMapper($databaseConnectionObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}