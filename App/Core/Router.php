<?php

declare(strict_types=1);

namespace App\Core;

use Exception;
use Throwable;

class Router
{
    private array $routes = [];
    private array $globalMiddlewares = [];
    private ?array $latestRoute = null;

    private function add_route(string $method, string $path, string|callable $controller, ?string $action = 'index'): self
    {
        $path = $this->normalize_path($path);

        if (isset($this->routes[$method][$path])) {
            throw new \LogicException("Route [$method $path] already defined.");
        }

        $this->routes[$method][$path] = [
            'controller' => $controller,
            'action' => $action,
            'middlewares' => [],
        ];

        $this->latestRoute = ['method' => $method, 'path' => $path];
        return $this;
    }

    public function get(string $path, string $controller, string $action = 'index'): self
    {
        return $this->add_route('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action = 'index'): self
    {
        return $this->add_route('POST', $path, $controller, $action);
    }

    public function put(string $path, string $controller, string $action = 'index'): self
    {
        return $this->add_route('PUT', $path, $controller, $action);
    }

    public function delete(string $path, string $controller, string $action = 'index'): self
    {
        return $this->add_route('DELETE', $path, $controller, $action);
    }

    private function normalize_path(string $path): string
    {
        return rtrim($path, '/') ?: '/';
    }

    public function middlewares(callable ...$middleware): self
    {
        if ($this->latestRoute === null) {
            throw new \LogicException('No route defined before calling middlewares().');
        }

        $method = $this->latestRoute['method'];
        $path = $this->latestRoute['path'];

        $this->routes[$method][$path]['middlewares'] = array_merge(
            $this->routes[$method][$path]['middlewares'],
            $middleware
        );

        return $this;
    }

    public function globalMiddlewares(callable ...$middlewares): void
    {
        $this->globalMiddlewares = array_merge($this->globalMiddlewares, $middlewares);
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = $this->normalize_path($path);
        $route = $this->routes[$method][$path] ?? null;

        // Route check
        if ($route === null) {
            $this->abort(404, new Exception("Page not found: $method $path"));
        }

        // Run middlewares
        foreach (array_merge($this->globalMiddlewares, $route['middlewares']) as $middleware) {
            $middleware();
        }

        // Run controller
        $controller = new $route['controller']();
        $action = $route['action'];

        if (!method_exists($controller, $action)) {
            throw new \BadMethodCallException("Method $action not found in controller " . $route['controller']);
        }

        $controller->$action();
    }


    public static function abort(int|string $status, ?Throwable $error = null): void
    {
        http_response_code((int) $status);

        // Clear any previous output
        if (ob_get_length()) {
            ob_clean();
        }

        $errorView = BASE_PATH . "/App/Views/errors/$status.php";

        if (!file_exists($errorView)) {
            http_response_code(500);
            if (ob_get_length()) ob_clean();
            view_template(
                'base.template.php',
                'errors/500.php',
                ['error' => new Exception("Error view for status $status not found.")]
            );
            exit();
        }

        if (ob_get_length()) ob_clean();
        view_template('base.template.php', "errors/$status.php", [
            'error' => $error ?? new Exception("An unknown error occurred.")
        ]);
        exit();
    }
}
