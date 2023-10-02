<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\DataRepository;

interface DataRepositoryInterface
{
    /**
     * @param int $id
     * @return array
     */
    public function find(
        int $id
    ): array;

    /**
     * @return array
     */
    public function findAll(): array;

    /**
     * @param array $selectors
     * @param array $conditions
     * @param array $parameters
     * @param array $options
     * @return array
     */
    public function findBy(
        array $selectors = [],
        array $conditions = [],
        array $parameters = [],
        array $options = [],
    ): array;

    /**
     * @param array $conditions
     * @return array
     */
    public function findOneBy(
        array $conditions,
    ): array;

    /**
     * @param array $conditions
     * @param array $selectors
     * @return Object
     */
    public function findObjectBy(
        array $conditions = [],
        array $selectors = [],
    ): Object;

    /**
     * @param array $selectors
     * @param array $conditions
     * @param array $parameters
     * @param array $options
     * @return array
     */
    public function findBySearch(
        array $selectors = [],
        array $conditions = [],
        array $parameters = [],
        array $options = [],
    ): array;

    /**
     * @param array $conditions
     * @return bool
     */
    public function findByIdAndDelete(
        array $conditions,
    ): bool;

    /**
     * @param int $id
     * @param array $fields
     * @return bool
     */
    public function findByIdAndUpdate(
        int $id,
        array $fields = [],
    ): bool;

    /**
     * @param array $args
     * @param Object $request
     * @return array
     */
    public function findWithSearchAndPaging(
        array $args,
        Object $request,
    ): array;

    /**
     * @param int $id
     * @param array $selectors
     * @return DataRepositoryInterface
     */
    public function findAndReturn(
        int $id,
        array $selectors = [],
    ): DataRepositoryInterface;
}