<?php
namespace App\Core;

use App\Core\Database; // make sure you have this
use PDO;

class Router
{
    private array $routes = [];
    private PDO $pdo;

    public function __construct()
    {
        // Create PDO instance once for all controllers
        $this->pdo = Database::connect();
    }

    // Register GET route
    public function get($uri, $callback, $middleware = null)
    {
        $this->routes['GET'][$uri] = [
            'callback' => $callback,
            'middleware' => $middleware
        ];
    }

    // Register POST route
    public function post($uri, $callback, $middleware = null)
    {
        $this->routes['POST'][$uri] = [
            'callback' => $callback,
            'middleware' => $middleware
        ];
    }

    // Dispatch current request
    public function dispatch($uri)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = strtok($uri, '?'); // remove query string

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            $notFound = __DIR__ . '/../Views/notFound/404.php';
            if (file_exists($notFound)) require $notFound;
            else echo "<h2 class='text-red-500 text-xl'>404 - Page Not Found</h2>";
            return;
        }

        $route = $this->routes[$method][$uri];

        // Run middleware if exists
        if (!empty($route['middleware'])) {
            $middlewareClass = $route['middleware'];
            $middleware = new $middlewareClass();
            if (method_exists($middleware, 'handle') && $middleware->handle() === false) return;
        }

        $callback = $route['callback'];

        // If callback is array [ControllerClass, 'method']
        if (is_array($callback)) {
            $controllerClass = $callback[0];
            $methodName = $callback[1];

            // Pass PDO to controller
            $controller = new $controllerClass($this->pdo);

            if (!method_exists($controller, $methodName)) {
                http_response_code(500);
                echo "Method $methodName not found in controller $controllerClass";
                return;
            }

            return $controller->$methodName();
        }

        if (is_callable($callback)) return call_user_func($callback);

        http_response_code(500);
        echo "Invalid callback";
    }
}