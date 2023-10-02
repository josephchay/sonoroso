<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;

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