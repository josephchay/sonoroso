<?php

namespace Codebulous\SonorosoCore\RobustOrm\DataMapper;

use Codebulous\SonorosoCore\DatabaseConnection\DatabaseConnectionInterface;
use Codebulous\SonorosoCore\RobustOrm\DataMapper\Exception\DataMapperException;

class DataMapperFactory
{
    /**
     * Class constructor
     */
    public function __construct()
    {
    }

    /**
     * Creates an object for `DataMapper` class and inject its required dependency.
     *
     * @param string $dbConnStr
     * @param string $dataMapperEnvConfig
     * @return DataMapperInterface
     * @throws DataMapperException
     */
    public function create(string $dbConnStr, string $dataMapperEnvConfig): DataMapperInterface
    {
        $credentials = (new $dataMapperEnvConfig([]))->getDbCredentials('mysql');

        $dbConnObj = new $dbConnStr($credentials);
        if (!$dbConnObj instanceof DatabaseConnectionInterface) {
            throw new DataMapperException("Invalid database connection object. Argument for `\$dbConnStr`: $dbConnStr");
        }

        return new DataMapper($dbConnObj);
    }
}