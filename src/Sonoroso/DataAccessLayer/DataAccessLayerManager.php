<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer;

use SonorosoCore\DataAccessLayer\Mapper\DataMapperEnvironmentConfiguration;
use SonorosoCore\DataAccessLayer\Mapper\DataMapperFactory;
use SonorosoCore\DataAccessLayer\EntityManager\Crud;
use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerFactory;
use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderFactory;
use SonorosoCore\Database\Connection\DatabaseConnection;

class DataAccessLayerManager
{
    public function __construct(
        protected DataMapperEnvironmentConfiguration $environmentConfiguration,
        protected string                             $tableName,
        protected string                             $keyName,
        protected array                              $options = [],
    )
    {
    }

    public function initialize(): EntityManagerInterface
    {
        $dataMapper = DataMapperFactory::new()
                                        ->with([
                                            'databaseConnectionClass' => DatabaseConnection::class,
                                            'dataMapperEnvironmentConfigurationClass' => DataMapperEnvironmentConfiguration::class,
                                        ])
                                        ->create();

        $queryBuilder = QueryBuilderFactory::new()
                                            ->with([
                                                'queryBuilderClass' => QueryBuilder::class,
                                            ])
                                            ->create();

        return EntityManagerFactory::new()
                                    ->with([
                                        'dataMapperObject' => $dataMapper,
                                        'queryBuilderObject' => $queryBuilder,
                                        'crudClass' => Crud::class,
                                        'tableName' => $this->tableName,
                                        'keyName' => $this->keyName,
                                        'options' => $this->options,
                                    ])
                                    ->create();
    }
}