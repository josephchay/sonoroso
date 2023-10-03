<?php

declare(strict_types=1);

namespace SonorosoCore\DataAccessLayer\EntityManager;

interface EntityManagerInterface
{
    /**
     * Retrieve the Crud object which will expose all the method within the Crud Class
     *
     * @return Object
     */
    public function getCrud(): Object;
}