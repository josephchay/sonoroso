<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\EntityManager;

interface EntityManagerInterface
{
    public function getCrud(): Object;
}