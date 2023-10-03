<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Global;

interface GlobalHandlerInterface
{
    /**
     * Stores the new global key and the provided value to it.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set(
        string $key,
        mixed $value,
    ): void;

    /**
     * Retrieves the previously key-set global value.
     *
     * @param string $key
     * @return mixed
     */
    public static function get(
        string $key,
    ): mixed;

    /**
     * Retrieves all the previously set global key-value pairs.
     *
     * @return array
     */
    public static function getAll(): array;

    /**
     * Retrieves all the global variable keys.
     *
     * @return array
     */
    public static function getAllKeys(): array;

    /**
     * Unsets a global key-value pair
     *
     * @param string $key
     * @return bool
     */
    public static function remove(
        string $key
    ): bool;

    /**
     * Validates if a global key-value pair exist.
     *
     * @param string $key
     * @return bool
     */
    public static function exists(
        string $key
    ): bool;

    /**
     * Checks if the given value belongs to the given key.
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public static function belongs(
        string $key,
        mixed $value
    ): bool;
}