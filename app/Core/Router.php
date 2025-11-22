<?php
namespace App\Core;

class Router{

    private $routes = [];

    public function get($uri , $callback){
        $this->routes['GET'][$uri] =$callback;
    }


    public function post($uri,$callback) {
        $this->routes['POST'][$uri] = $callback;
    }


public function dispatch($uri){
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = strtok($uri, '?');


    if(!isset($this->routes[$method][$uri])){
          // Route not found → show 404 view
            http_response_code(404);
            $notFound = __DIR__ . '/../Views/notFound/404.php';
            if (file_exists($notFound)) {
                require $notFound;
            } else {
                echo "<h2 class='text-red-500 text-xl'>404 - Page Not Found</h2>";
            }
        return;
    }

    $callback = $this->routes[$method][$uri];

    // If callback is array [ControllerClass, 'method']
    if(is_array($callback)) {
        $controller = new $callback[0](); // instantiate the controller
        $methodName = $callback[1];
        return $controller->$methodName();
    }

    // If callback is a simple callable function
    if(is_callable($callback)) {
        return call_user_func($callback);
    }

    // If callback is invalid
    http_response_code(500);
    echo "Invalid callback";
}

    


    // public function dispatch($uri){


    //     $method =$_SERVER['REQUEST_METHOD'];
    //     $uri = strtok($uri,'?');


    //     if(!isset($this->routes[$method][$uri])){
    //         http_response_code(404);

    //         echo "404 - Not Found";

    //         return;
    //     }

    //     call_user_func($this->routes[$method][$uri]);
    // }

};