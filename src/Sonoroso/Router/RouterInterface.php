<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Router;

/**
 * Interface for Router Class
 */
interface RouterInterface
{
    /**
     * Add a route to the routing table
     *
     * @param string $route
     * @param array $params
     * @return void
     */
    public function add(
        string $route,
        array $params = [],
    ): void;

    /**
     * @param string $url
     * @return void
     */
    public function dispatch(
        string $url,
    ): void;
}