<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Session;

<<<<<<< HEAD
use Codebulous\SonorosoCore\Base\Factory\AbstractBaseFactory;
=======
use Codebulous\SonorosoCore\Base\AbstractBaseFactory;
use Codebulous\SonorosoCore\Session\Exception\SessionException;
>>>>>>> develop
use Codebulous\SonorosoCore\Session\Exception\SessionStorageInvalidArgumentException;
use Codebulous\SonorosoCore\Session\Storage\SessionStorageInterface;

class SessionFactory extends AbstractBaseFactory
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