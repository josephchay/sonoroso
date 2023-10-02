<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Base;

use Codebulous\SonorosoCore\Base\BaseFactoryInterface;

abstract class AbstractBaseFactory implements BaseFactoryInterface
{
    /**
     * Stores the dependencies required for creation
     *
     * @var array
     */
    protected array $dependencies = [];

    /**
     * Number of instances for the factory to create
     *
     * @var int
     */
    protected int $times = 1;

    private function __construct()
    {
    }

    /**
     * @inheritDoc
     */
    public static function new(): static
    {
        return new static();
    }

    /**
     * @inheritDoc
     */
    public function with(array $dependencies): static
    {
        $this->dependencies = $dependencies;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function times(int $count): static
    {
        $this->times = $count;

        return $this;
    }
}