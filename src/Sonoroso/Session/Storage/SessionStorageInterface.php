<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session\Storage;

interface SessionStorageInterface
{
    /**
     * @param string $sessionName
     * @return void
     */
    public function setSessionName(
        string $sessionName,
    ): void;

    /**
     * @return string
     */
    public function getSessionName(): string;

    /**
     * @param int $sessionId
     * @return void
     */
    public function setSessionId(
        string $sessionId
    ): void;

    /**
     * @return string
     */
    public function getSessionId(): string;

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setSession(
        string $key,
        mixed $value,
    ): void;

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setSessionArr(
        string $key,
        mixed $value,
    ): void;

    /**
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public function getSession(
        string $key,
        mixed $default = null
    ): mixed;

    /**
     * @param string $key
     * @return void
     */
    public function deleteSession(
        string $key,
    ): void;

    /**
     * @return void
     */
    public function invalidate(): void;

    /**
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public function flush(
        string $key,
        mixed $default = null,
    ): mixed;

    /**
     * @param string $key
     * @return bool
     */
    public function hasSession(
        string $key
    ): bool;
}