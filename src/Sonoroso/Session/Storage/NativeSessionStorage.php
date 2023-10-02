<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session\Storage;

class NativeSessionStorage extends AbstractSessionStorage
{
    public function __construct(array $options = [])
    {
        parent::__construct($options);
    }

    public function setSession(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function setSessionArr(string $key, mixed $value): void
    {
        $_SESSION[$key][] = $value;
    }

    public function getSession(string $key, mixed $default = null): mixed
    {
        return !$this->hasSession($key) ? $default : $_SESSION[$key];
    }

    public function deleteSession(string $key): void
    {
        if ($this->hasSession($key)) {
            unset($_SESSION[$key]);
        }
    }

    public function invalidate(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie($this->getSessionName(), '', time() - $params['lifetime'], $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_unset();
        session_destroy();
    }

    public function flush(string $key, mixed $default = null): mixed
    {
        if (!$this->hasSession($key)) {
            return $default;
        }

        $value = $_SESSION[$key];
        $this->deleteSession($key);

        return $value;
    }

    public function hasSession(string $key): bool
    {
        return isset($_SESSION[$key]);
    }
}