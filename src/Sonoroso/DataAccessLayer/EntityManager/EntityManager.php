<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\EntityManager;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;
=======
use SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;
use SonorosoCore\DataAccessLayer\EntityManager\CrudInterface;
>>>>>>> Stashed changes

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