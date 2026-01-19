<?php
namespace Core;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    public static function autoload($class)
    {
        // Default mapping
        $path = '';

        if (strpos($class, 'Core\\') === 0) {
            $class = str_replace('Core\\', '', $class);
            $path = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
        } elseif (strpos($class, 'App\\') === 0) {
            $class = str_replace('App\\', '', $class);
            // Assuming App classes are in the root directory (or separate 'app' folder)
            // Let's map App\Controllers\Foo to root/controllers/Foo.php
            // and App\Models\Foo to root/models/Foo.php if we want strict structure.
            // For simplicity in this project structure:
            // "App\Controllers" -> "controllers"
             /*
             *  Mapping:
             *  App\Controllers -> /controllers
             *  App\Models      -> /models (or core/models depending on preference, but usually user models are app specific)
             */
            
            // Minimalistic approach: Map App\ to root folder
             $path = dirname(__DIR__) . '/' . str_replace('\\', '/', $class) . '.php';
             
             // Fix for Controllers folder lowercase vs Capitalized class
             // If class is App\Controllers\UserController, path becomes .../Controllers/UserController.php
             // But folder might be 'controllers'. 
             // Let's handle lowercase 'controllers' folder.
             $path = str_replace('Controllers/', 'controllers/', $path);
        }

        if ($path && file_exists($path)) {
            require_once $path;
        }
    }
}
