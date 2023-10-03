<?php

declare(strict_types=1);

namespace SonorosoCore\Session;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\Base\Factory\BaseAbstractFactory;
use Codebulous\SonorosoCore\Session\Exception\SessionException;
use Codebulous\SonorosoCore\Session\Exception\SessionStorageInvalidArgumentException;
use Codebulous\SonorosoCore\Session\SessionInterface;
use Codebulous\SonorosoCore\Session\Storage\SessionStorageInterface;
=======
use SonorosoCore\Base\Factory\BaseAbstractFactory;
use SonorosoCore\Session\Exception\SessionException;
use SonorosoCore\Session\Exception\SessionStorageInvalidArgumentException;
use SonorosoCore\Session\SessionInterface;
use SonorosoCore\Session\Storage\SessionStorageInterface;
>>>>>>> Stashed changes

class SessionFactory extends BaseAbstractFactory
{
    /**
     * @inheritDoc
     *
     * @return SessionInterface|SessionInterface[]
     * @throws SessionException|SessionStorageInvalidArgumentException
     */
    public function create(): SessionInterface|array
    {
        if (!$this->ready()) {
            throw new SessionException("The Dependencies property is empty.");
        }

        $instances = [];

        for ($i = 0; $i < $this->times; $i++) {
            $sessionStorageObject = new $this->dependencies['sessionStorageClass']($this->dependencies['options']);

            if (!$sessionStorageObject instanceof SessionStorageInterface) {
                throw new SessionStorageInvalidArgumentException("Invalid session storage object.");
            }

            $instances[] = new Session($this->dependencies['sessionName'], $sessionStorageObject);
        }

        return $this->times === 1 ? $instances[0] : $instances;
    }
}