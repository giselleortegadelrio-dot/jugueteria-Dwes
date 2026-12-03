<?php

namespace Jugueteria\Core;

use Jugueteria\Exceptions\NotFoundException;

class Router
{
    /** @var array<string, array<string, string>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public static function load(string $file): static
    {
        $router = new static();
        require $file;
        return $router;
    }

    public function get(string $uri, string $controller, string $role = 'ROLE_ANONIMO'): void
    {
        $this->routes['GET'][$uri] = ['controller' => $controller, 'role' => $role];
    }


    public function post(string $uri, string $controller, string $role = 'ROLE_ANONIMO'): void
    {
        $this->routes['POST'][$uri] = ['controller' => $controller, 'role' => $role];
    }

    private function callAction(string $controller, string $action, mixed ...$params): mixed
    {
        $controller = "Jugueteria\\App\\Controllers\\{$controller}";
        $objController = new $controller();
        if (!method_exists($objController, $action)) {
            throw new NotFoundException(
                "El controlador {$controller} no responde a la acción {$action}"
            );
        }
        return $objController->$action(...$params);
    }

    private function buildPattern(string $route): string
    {
// 'contactos/:id/edit' → ['contactos/', ':id', '/edit']
        $partes = preg_split(
            '#(:[a-zA-Z_][a-zA-Z0-9_]*)#',
            $route,
            -1,
            PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
        );
        $pattern = '';
        foreach ($partes as $parte) {
            $pattern .= str_starts_with($parte, ':')
                ? '(?P<' . substr($parte, 1) . '>[^/]+)' // parámetro
                : preg_quote($parte, '#'); // texto literal
        }
        return '#^' . $pattern . '$#';
    }

    public function direct(string $uri, string $method): mixed
    {
        foreach ($this->routes[$method] as $route => $controllerRole)
        {
            $controller = $controllerRole['controller'];
            $role = $controllerRole['role'];

            if (preg_match($this->buildPattern($route), $uri, $matches) === 1) {
// Nos quedamos sólo con los grupos con nombre
                if (!Security::isUserGranted($role)) {
                    if (App::get('user') === null)
                        $this->redirect('login');

                    http_response_code(403);
                    return $this->callAction('PagesController', 'unauthorized');
                }
                $params = array_filter(
                    $matches,
                    static fn(string|int $clave): bool => is_string($clave),
                    ARRAY_FILTER_USE_KEY
                );
                [$controller, $action] = explode('@', $controller);
                return $this->callAction($controller, $action, ...array_values($params));
            }
        }
        http_response_code(404);
        return $this->callAction('PagesController', 'notFound');
    }

    public function redirect(string $path): never
    {
        header("Location: /{$path}");
        exit;
    }
}