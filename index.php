<?php
// Define global constants
define('ROOT', __DIR__);

// Load Autoloader
require_once ROOT . '/core/Autoloader.php';
Core\Autoloader::register();

// Load Router (We will initialize it next)
use Core\Router;

// For now, let's just test if it works
// echo "Framework initialized.";

// Load Routes
require_once ROOT . '/core/routers/index.php';
