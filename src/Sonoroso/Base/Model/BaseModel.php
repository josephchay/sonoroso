<?php

declare(strict_types=1);

namespace SonorosoCore\Base\Model;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepository;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepositoryAbstractFactory;
use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepositoryInterface;
=======
use SonorosoCore\DataAccessLayer\Repository\Repository;
use SonorosoCore\DataAccessLayer\Repository\DataRepositoryAbstractFactory;
use SonorosoCore\DataAccessLayer\Repository\RepositoryInterface;
>>>>>>> Stashed changes

class BaseModel
{
    /**
<<<<<<< Updated upstream
     * @var DataRepositoryInterface|DataRepositoryInterface[]
     */
    private DataRepositoryInterface|array $repository;
=======
     * @var RepositoryInterface|RepositoryInterface[]
     */
    private RepositoryInterface|array $repository;
>>>>>>> Stashed changes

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
                                                    'dataRepositoryClass' => Repository::class,
                                                ])
                                                ->create();
    }

    /**
<<<<<<< Updated upstream
     * @return DataRepositoryInterface|DataRepositoryInterface[]
     */
    public function getRepo(): DataRepositoryInterface|array
=======
     * @return RepositoryInterface|RepositoryInterface[]
     */
    public function getRepo(): RepositoryInterface|array
>>>>>>> Stashed changes
    {
        return $this->repository;
    }
}