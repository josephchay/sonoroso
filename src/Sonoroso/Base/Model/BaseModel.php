<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Base\Model;

use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepository;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepositoryAbstractFactory;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepositoryInterface;

class BaseModel
{
    /**
     * @var DataRepositoryInterface|DataRepositoryInterface[]
     */
    private DataRepositoryInterface|array $repository;

    /**
     * @param string $tableName
     * @param string $keyName
     * @throws DataRepositoryException
     */
    public function __construct(
        private string $tableName,
        private string $keyName,
    )
    {
        $this->repository = DataRepositoryAbstractFactory::new()
                                                ->with([
                                                    'crudIdentifier' => '',
                                                    'tableName' => $this->tableName,
                                                    'keyName' => $this->keyName,
                                                    'dataRepositoryClass' => DataRepository::class,
                                                ])
                                                ->create();
    }

    /**
     * @return DataRepositoryInterface|DataRepositoryInterface[]
     */
    public function getRepo(): DataRepositoryInterface|array
    {
        return $this->repository;
    }
}