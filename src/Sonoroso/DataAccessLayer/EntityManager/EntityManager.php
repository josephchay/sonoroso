<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\EntityManager;

use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;

class EntityManager implements EntityManagerInterface
{
    public function __construct(protected CrudInterface $crud)
    {

    }

    /**
     * @inheritDoc
     */
    public function getCrud(): object
    {
        return $this->crud;
    }
}