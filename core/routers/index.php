<?php
use Core\Router;

$router = new Router();

$router->get('/', function() {
    echo "Welcome to the Home Page!";
});

$router->get('/test', function() {
    echo "This is a test route.";
});

$router->get('/users', 'App\Controllers\UserController@index');
$router->get('/users/{id}', 'App\Controllers\UserController@show');


// Run the router
$router->run();
