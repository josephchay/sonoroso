<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerable;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\Crudable;

class EntityManager implements EntityManagerable
{
    public function __construct(protected Crudable $crud)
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