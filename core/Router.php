<?php
namespace Core;

class Router
{
    use Router\Get;
    use Router\Post;
    use Router\Put;
    use Router\Delete;

    private $routes = [];


    private function addRoute($method, $path, $callable)
    {
        $this->routes[$method][$path] = $callable;
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        
        // Basic cleanup of URI (remove query string, etc if needed)
        $uri = strtok($uri, '?');

        // Check if route exists directly
        if (isset($this->routes[$method][$uri])) {
            $callable = $this->routes[$method][$uri];
            return $this->call($callable);
        }
        
        // Handle 404
        header("HTTP/1.0 404 Not Found");
        echo "404 Not Found";
    }

    private function call($callable)
    {
        if (is_callable($callable)) {
            return call_user_func($callable);
        }
        
        if (is_string($callable)) {
            $parts = explode('@', $callable);
            $controllerName = "Core\\Controller\\" . $parts[0]; // Adjust namespace as needed
            // OR if user controllers are in App\Controllers
            // Let's assume global namespace or App\Controllers for user content
            // For now, let's try to autoload it.
            
            // If the string is like "HomeController@index"
            // We need to know where the controllers are.
            // Let's assume they are directly in core/../controllers (root/controllers)
            // mapped by Autoloader.
            
            // BETTER: Let the autoloader handle it.
            // If the user passes "HomeController@index", we assume HomeController is autoloadable.
            
            $controller = new $parts[0]();
            $method = $parts[1];
            return $controller->$method();
        }
    }
}
