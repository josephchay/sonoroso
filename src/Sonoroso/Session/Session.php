<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session;

use Codebulous\SonorosoCore\Session\Exception\SessionException;
use Codebulous\SonorosoCore\Session\Exception\SessionInvalidArgumentException;
use Codebulous\SonorosoCore\Session\Storage\SessionStorageInterface;

class Session implements SessionInterface
{
    protected const SESSION_PATTERN = '/^[a-zA-Z0-9_\.]{1,64}$/';

    public function __construct(
        protected string $sessionName,
        protected SessionStorageInterface $storage = null,
    )
    {
        if ($this->isValidSessionKey($this->sessionName) === false) {
            throw new SessionInvalidArgumentException("Invalid session name. Argument for \$sessionName: $this->sessionName");
        }
    }

    private function isValidSessionKey(string $key): bool
    {
        return preg_match(static::SESSION_PATTERN, $key) === 1;
    }

    /**
     * @inheritDoc
     */
    public function set(string $key, mixed $value): void
    {
        try {
            if (!$this->isValidSessionKey($key)) {
                throw new SessionException("Invalid key given. Argument for \$key: $key.");
            }

            $this->storage->setSession($key, $value);
        } catch (\Throwable $throwable) {
            throw new SessionException("Exception thrown when retrieving key from session storage. Argument for \$key: $key");
        }
    }

    /**
     * @inheritDoc
     */
    public function setArr(string $key, mixed $value): void
    {
        try {
            if (!$this->isValidSessionKey($key)) {
                throw new SessionException("Invalid key given. Argument for \$key: $key.");
            }

            $this->storage->setSessionArr($key, $value);
        } catch (\Throwable $throwable) {
            throw new SessionException("Exception thrown when retrieving key from session storage. Argument for \$key: $key");
        }
    }

    /**
     * @inheritDoc
     */
    public function get(string $key, mixed $default = null): mixed
    {
        try {
            return $this->storage->getSession($key, $default);
        } catch (\Throwable $throwable) {
            throw new SessionException("Exception thrown when retrieving key from session storage. Argument for \$key: $key");
        }
    }

    /**
     * @inheritDoc
     */
    public function delete(string $key): bool
    {
        if (!$this->isValidSessionKey($key)) {
            throw new SessionException("Invalid key given. Argument for \$key: $key.");
        }

        try {
            return $this->storage->deleteSession($key);
        } catch (\Throwable $throwable) {
            throw new SessionException("Exception thrown when retrieving key from session storage. Argument for \$key: $key");
        }
    }

    /**
     * @inheritDoc
     */
    public function invalidate(): void
    {
        $this->storage->invalidate();
    }

    /**
     * @inheritDoc
     */
    public function flush(string $key, mixed $value): mixed
    {
        if (!$this->isValidSessionKey($key)) {
            throw new SessionException("Invalid key given. Argument for \$key: $key.");
        }

        try {
            $this->storage->flush($key, $value);
        } catch (\Throwable $throwable) {
            throw new SessionException("Exception thrown when retrieving key from session storage. Argument for \$key: $key");
        }
    }

    /**
     * @inheritDoc
     */
    public function has(string $key): bool
    {
        if (!$this->isValidSessionKey($key)) {
            throw new SessionException("Invalid key given. Argument for \$key: $key.");
        }

        return $this->storage->hasSession($key);
    }
}