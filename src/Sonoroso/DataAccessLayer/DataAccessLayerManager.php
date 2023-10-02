<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer;

use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapperEnvironmentConfiguration;
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapperFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Crud;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderFactory;
use Codebulous\SonorosoCore\DatabaseConnection\DatabaseConnection;

class DataAccessLayerManager
{
    public function __construct(
        protected DataMapperEnvironmentConfiguration $environmentConfiguration,
        protected string $tableName,
        protected string $keyName,
        protected array $options = [],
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