<?php

declare(strict_types=1);

namespace SonorosoCore\Router;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\Router\RouterInterface;
use Codebulous\SonorosoCore\Router\Exception\RouterException;
use Codebulous\SonorosoCore\Router\Exception\RouterBadMethodCallException;
use Codebulous\SonorosoCore\Utility\Str;
=======
use SonorosoCore\Router\RouterInterface;
use SonorosoCore\Router\Exception\RouterException;
use SonorosoCore\Router\Exception\RouterBadMethodCallException;
use SonorosoCore\Utility\Str;
>>>>>>> Stashed changes

/**
 *
 */
class Router implements RouterInterface
{
    /**
     * Array of route from the routing table
     *
     * @var array
     */
    protected array $routes = [];

    /**
     * Array of route parameters
     *
     * @var array
     */
    protected array $params = [];

    /**
     * Suffix for controller class name
     *
     * @var string
     */
    protected string $controllerSuffix = 'controller';

    /**
     * @param string $route
     * @param array $params
     * @return void
     */
    public function add(string $route, array $params = []): void
    {
        $this->routes[$route] = $params;
    }

    /**
     * @param string $url
     * @return void
     */
    public function dispatch(string $url): void
    {
        if ($this->match($url)) {
            $controllerString = $this->params['controller'];
            $controllerString = Str::studly($controllerString);
            $controllerString = $this->getNamespace($controllerString) . $controllerString;

            if (class_exists($controllerString)) {
                $controllerObject = new $controllerString();
                $actionString = $this->params['action'];
                $actionString = Str::camel($actionString);

                if (\is_callable([$controllerObject, $actionString])) {
                    $controllerObject->$actionString();
                } else {
                    throw new RouterBadMethodCallException();
                }
            } else {
                throw new RouterException();
            }
        } else {
            throw new RouterException();
        }
    }

    /**
     * Match the route to the routes in the routing table and set the "params" object property if a route is found
     *
     * @param string $url
     * @return bool
     */
    private function match(string $url): bool
    {
        foreach ($this->routes as $route => $params) {
            if (preg_match($route, $url, $matches)) {
                foreach ($matches as $key => $param) {
                    if (is_string($key)) {
                        $params[$key] = $param;
                    }
                }

                $this->params = $params;

                return true;
            }
        }

        return false;
    }

    /**
     * Retrieve the namespace for the controller class
     *
     * @param string $string
     * @return string
     */
    public function getNamespace(string $string): string
    {
        $namespace = 'App\Controller\\';
        if (array_key_exists('namespace', $this->params)) {
            $namespace .= $this->params['namespace'] . '\\';
        }

        return $namespace;
    }
}
