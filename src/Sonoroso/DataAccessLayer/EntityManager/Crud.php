<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\EntityManager;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;
use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapper;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
=======
use SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;
use SonorosoCore\DataAccessLayer\Mapper\Mapper;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilder;
>>>>>>> Stashed changes

class Crud implements CrudInterface
{
    public function __construct(
        protected Mapper       $dataMapper,
        protected QueryBuilder $queryBuilder,
        protected string       $tableName,
        protected string       $keyName,
        protected array        $options = [],
    )
    {

    }

    /**
     * @inheritDoc
     */
    public function tableName(): string
    {
        return (string) $this->tableName;
    }

    /**
     * @inheritDoc
     */
    public function keyName(): string
    {
        return (string) $this->keyName;
    }

    /**
     * @inheritDoc
     */
    public function lastId(): int
    {
        return $this->dataMapper->lastId();
    }

    /**
     * @inheritDoc
     */
    public function create(array $fields = []): bool
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' => 'insert',
                'fields' => $fields,
            ];

            $query = $this->queryBuilder
                            ->build($args)
                            ->insert();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($fields));

            return $this->dataMapper->count() == 1;
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function read(array $selectors = [], array $conditions = [], array $parameters = [], array $options = []): array
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' =>'select',
                'selectors' => $selectors,
                'conditions' => $conditions,
                'params' => $parameters,
                'extras' => $options,
            ];

            $query = $this->queryBuilder->build($args)->select();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($conditions, $parameters));

            return $this->dataMapper->count() >= 1 ? $this->dataMapper->getArr() : [];
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function update(string $primaryKey, array $fields = []): bool
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' => 'update',
                'fields' => $fields,
                'primaryKey' => $primaryKey,
            ];

            $query = $this->queryBuilder->build($args)->update();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($fields));

            return $this->dataMapper->count() == 1;
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function delete(array $conditions = []): bool
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' => 'delete',
                'conditions' => $conditions,
            ];

            $query = $this->queryBuilder->build($args)->delete();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($conditions));

            return $this->dataMapper->count() == 1;
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function search(array $selectors = [], array $conditions = []): array
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' => 'search',
                'selectors' => $selectors,
                'conditions' => $conditions,
            ];

            $query = $this->queryBuilder->build($args)->search();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($conditions));

            return ($this->dataMapper->count() >= 1) ? $this->dataMapper->getArr() : [];
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function raw(string $query, array $conditions = [])
    {
        try {
            $args = [
                'table' => $this->tableName(),
                'type' => 'raw',
                'raw' => $query,
                'conditions' => $conditions,
            ];

            $query = $this->queryBuilder->build($args)->raw();

            $this->dataMapper->persist($query, $this->dataMapper->buildParams($conditions));

        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }
}