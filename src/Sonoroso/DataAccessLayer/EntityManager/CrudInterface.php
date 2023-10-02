<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

interface CrudInterface
{
    /**
     * Retrieve the database table name
     *
     * @return string
     */
    public function tableName(): string;

    /**
     * Retrieve the database table primary key name
     *
     * @return string
     */
    public function keyName(): string;

    /**
     * @return int
     */
    public function lastId(): int;

    /**
     * @param array $fields
     * @return bool
     */
    public function create(
        array $fields = [],
    ): bool;

    /**
     * @param array $selectors
     * @param array $conditions
     * @param array $parameters
     * @param array $options
     * @return array
     */
    public function read(
        array $selectors = [],
        array $conditions = [],
        array $parameters = [],
        array $options = [],
    ): array;

    /**
     * @param string $primaryKey
     * @param array $fields
     * @return bool
     */
    public function update(
        string $primaryKey,
        array $fields = [],
    ): bool;

    /**
     * @param array $conditions
     * @return mixed
     */
    public function delete(
        array $conditions = [],
    ): bool;

    /**
     * @param array $selectors
     * @param array $conditions
     * @return array
     */
    public function search(
        array $selectors = [],
        array $conditions = [],
    ): array;

    /**
     * @param string $query
     * @param array $conditions
     * @return mixed
     */
    public function raw(
        string $query,
        array $conditions = [],
    );
}