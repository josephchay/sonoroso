<?php

namespace Codebulous\SonorosoCore\DataAccessLayer\DataMapper;

use Codebulous\SonorosoCore\Base\AbstractBaseFactory;
use Codebulous\SonorosoCore\DatabaseConnection\DatabaseConnectionInterface;
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\Exception\DataMapperException;

class DataMapperFactory extends AbstractBaseFactory
{

    /**
     * @inheritDoc
     *
     * @return DataMapperInterface|DataMapperInterface[]
     * @throws DataMapperException
     */
    public function create(): DataMapperInterface|array
    {
        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $credentials = (new $this->dependencies['dataMapperEnvironmentConfigurationClass']([]))->getDbCredentials('mysql');

            $databaseConnectionObject = new $this->dependencies['databaseConnectionClass']($credentials);
            if (!$databaseConnectionObject instanceof DatabaseConnectionInterface) {
                throw new DataMapperException("Invalid database connection object.");
            }

            $instances[] = new DataMapper($databaseConnectionObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}