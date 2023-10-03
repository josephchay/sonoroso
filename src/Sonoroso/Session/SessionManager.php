<?php

declare(strict_types=1);

namespace SonorosoCore\Session;

use SonorosoCore\Global\GlobalHandler;
use SonorosoCore\Session\Storage\NativeSessionStorage;

class SessionManager
{
    protected bool $inGlobals = false;

    public function storeInGlobals(): static
    {
        $this->inGlobals = true;

        return $this;
    }

    public function initialize(): SessionInterface
    {
        $session = SessionFactory::create('sonoroso', NativeSessionStorage::class, []);

        if ($this->inGlobals) {
            GlobalHandler::set('global_session', $session);
        }

        return $session;
    }
}