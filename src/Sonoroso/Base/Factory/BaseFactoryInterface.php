<?php

namespace Codebulous\SonorosoCore\Base\Factory;

interface BaseFactoryInterface
{
    /**
     * Instantiates the factory class
     *
     * @return static
     */
    public static function new(): static;

    /**
     * Sets the dependencies needed to create the object
     *
     * @param array $dependencies
     * @return $this
     *
     * @todo Check if the method name suitable
     */
    public function with(
        array $dependencies
    ): static;

    /**
     * Sets the number of object instances for the factory to create.
     *
     * @param int $count
     * @return $this
     */
    public function times(
        int $count
    ): static;

    /**
     * Creates the instance(s) of the class.
     *
     * @return Object|Object[]
     */
    public function create(): Object|array;
}