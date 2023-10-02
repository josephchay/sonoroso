<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session;

interface SessionInterface
{
    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(
        string $key,
        mixed $value,
    ): void;

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setArr(
        string $key,
        mixed $value,
    ): void;

    /**
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public function get(
        string $key,
        mixed $default = null,
    ): mixed;

    /**
     * @param string $key
     * @return bool
     */
    public function delete(
        string $key,
    ): bool;

    /**
     * @return void
     */
    public function invalidate(): void;

    /**
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function flush(
        string $key,
        mixed $value,
    ): mixed;

    /**
     * @param string $key
     * @return bool
     */
    public function has(
        string $key,
    ): bool;
}