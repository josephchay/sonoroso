<?php

declare(strict_types=1);

namespace SonorosoCore\Base\Model;
use SonorosoCore\DataAccessLayer\Repository\Exception\DataRepositoryException;
use SonorosoCore\DataAccessLayer\Repository\DataDataRepository;
use SonorosoCore\DataAccessLayer\Repository\DataRepositoryFactory;
use SonorosoCore\DataAccessLayer\Repository\DataRepositoryInterface;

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
        private readonly string $tableName,
        private readonly string $keyName,
    )
    {
        $this->repository = DataRepositoryFactory::new()
                                            ->with([
                                                'crudIdentifier' => '',
                                                'tableName' => $this->tableName,
                                                'keyName' => $this->keyName,
                                                'dataRepositoryClass' => DataDataRepository::class,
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