<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapperEnvironmentConfiguration;
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapperFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Crud;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerFactory;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderFactory;
use Codebulous\SonorosoCore\DatabaseConnection\DatabaseConnection;
=======
use SonorosoCore\DataAccessLayer\Mapper\MapperEnvironmentConfiguration;
use SonorosoCore\DataAccessLayer\Mapper\MapperFactory;
use SonorosoCore\DataAccessLayer\EntityManager\Crud;
use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerFactory;
use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderFactory;
use SonorosoCore\DatabaseConnection\DatabaseConnection;
>>>>>>> Stashed changes

class DataAccessLayerManager
{
    public function __construct(
        protected MapperEnvironmentConfiguration $environmentConfiguration,
        protected string                         $tableName,
        protected string                         $keyName,
        protected array                          $options = [],
    )
    {
    }

    public function initialize(): EntityManagerInterface
    {
        $dataMapper = MapperFactory::new()
                                        ->with([
                                            'databaseConnectionClass' => DatabaseConnection::class,
                                            'dataMapperEnvironmentConfigurationClass' => MapperEnvironmentConfiguration::class,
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