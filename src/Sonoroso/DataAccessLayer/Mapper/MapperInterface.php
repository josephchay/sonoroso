<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\Mapper;

interface MapperInterface
{
    /**
     * Prepare the query string
     *
     * @param string $sqlQuery
     * @return MapperInterface|bool
     */
    public function prepare(
        string $sqlQuery,
    ): MapperInterface|bool;

    /**
     * Explicit data type for the parameter using the PDO::PARAM_* constants.
     *
     * @param mixed $value
     * @return mixed
     */
    public function bind(
        mixed $value,
    );

    /**
     *
     *
     * @param array $fields
     * @param bool $isSearch
     * @return Mapper
     */
    public function bindParams(
        array $fields,
        bool $isSearch = false,
    ): Mapper;

    /**
     * Retrieves the number of rows recently affected
     *
     * @return int
     */
    public function count(): int;

    /**
     * Execute the prepared statement and returns
     *
     * @return bool
     */
    public function execute(): bool;

    /**
     * Outputs an array of PHP stdClass objects of the row(s) from the database table.
     * Outputs `false` if no record is found.
     *
     * @return Object[]|bool
     */
    public function get(): array|bool;

    /**
     * Outputs an array of the row(s) from the database table
     * Outputs `false` if no record is found.
     *
     * @return array|bool
     */
    public function getArr(): array|bool;

    /**
     * Outputs the last inserted database table row ID
     *
     * @return int
     */
    public function lastId(): int;
}