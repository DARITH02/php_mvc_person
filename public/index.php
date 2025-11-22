<?php
date_default_timezone_set('Asia/Phnom_Penh'); // Set timezone to Cambodia

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../helpers.php";
use App\Core\Router;

$router = new Router();

require __DIR__ . "/../app/routes.php";

$router->dispatch($_SERVER['REQUEST_URI']);