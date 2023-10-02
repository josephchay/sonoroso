<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder;

interface QueryBuilderInterface
{
    public function select(): string|bool;

    public function insert(): string|bool;

    public function update(): string|bool;

    public function delete(): string|bool;

    public function search() : string|bool;

    public function raw(): string|bool;
}