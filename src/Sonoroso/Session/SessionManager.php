<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session;

use Codebulous\SonorosoCore\Session\Storage\NativeSessionStorage;

class SessionManager
{
    public function initialize(): SessionInterface
    {
        return SessionFactory::create('', NativeSessionStorage::class, []);
    }
}