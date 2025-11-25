<?php

use App\Controllers\AuthController;
use App\Controllers\Persons\PersonController;
use App\Controllers\DashboardController;
use App\Middleware\AuthMiddleware; // Make sure you have this middleware



$router->get('/login',[AuthController::class,'index']);
$router->post('/login',[AuthController::class,'login']);
$router->get('/register',[AuthController::class,'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);


$router->get('/setting', [AuthController::class, 'showProfile'],AuthMiddleware::class);
$router->post('/setting', [AuthController::class, 'setting'],AuthMiddleware::class);



// Dashboard routes

$router->get('/', [DashboardController::class, 'index'], AuthMiddleware::class);
$router->get('/data-dashboard', [DashboardController::class, 'getPersonsData'], AuthMiddleware::class);

// Person routes
$router->get('/show-person', [PersonController::class, 'index'], AuthMiddleware::class);
$router->get('/create', [PersonController::class, 'create'], AuthMiddleware::class);

// Add new person (POST)
$router->post('/people/store', [PersonController::class, 'store'], AuthMiddleware::class);

// AJAX / Data routes
$router->get('/persons-data', [PersonController::class, 'getPersonsData'], AuthMiddleware::class);
$router->get('/persons-edit', [PersonController::class, 'show'], AuthMiddleware::class);

// Update / Delete
$router->post('/people/update', [PersonController::class, 'update'], AuthMiddleware::class);
$router->post('/people/delete', [PersonController::class, 'delete'], AuthMiddleware::class);