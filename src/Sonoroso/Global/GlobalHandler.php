<?php

declare(strict_types=1);

namespace SonorosoCore\Global;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\Global\Exception\GlobalHandlerException;
use Codebulous\SonorosoCore\Global\GlobalHandlerInterface;
=======
use SonorosoCore\Global\Exception\GlobalHandlerException;
use SonorosoCore\Global\GlobalHandlerInterface;
>>>>>>> Stashed changes

class GlobalHandler implements GlobalHandlerInterface
{
    /**
     * @inheritDoc
     */
    public static function set(string $key, mixed $value): void
    {
        $GLOBALS[$key] = $value;
    }

    /**
     * @inheritDoc
     */
    public static function get(string $key): mixed
    {
        if (!static::exists($key)) {
            return false;
        }

        try {
            return $GLOBALS[$key];
        } catch (\Throwable $throwable) {
            throw new GlobalHandlerException("Generic Exception thrown when attempting to retrieve the global value.");
        }
    }

    /**
     * @inheritDoc
     */
    public static function getAll(): array
    {
        return $GLOBALS;
    }

    /**
     * @inheritDoc
     */
    public static function getAllKeys(): array
    {
        return array_keys($GLOBALS);
    }

    /**
     * @inheritDoc
     */
    public static function remove(string $key): bool
    {
        if (!static::exists($key)) {
            return false;
        }

        unset($GLOBALS[$key]);

        return true;
    }

    /**
     * @inheritDoc
     */
    public static function exists(string $key): bool
    {
        return isset($GLOBALS[$key]);
    }

    /**
     * @inheritDoc
     */
    public static function belongs(string $key, mixed $value): bool
    {
        return static::exists($key) && $GLOBALS[$key] === $value;
    }
}