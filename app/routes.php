<?php

use App\Controllers\Persons\PersonController;
use App\Controllers\DashboardController;

$router->get('/',[DashboardController::class,'index']);
$router->get('/show-person',[PersonController::class,'index']);
$router->get('/create',[PersonController::class,'create']);
// Add new person (POST)
$router->post('/people/store', [PersonController::class,'store']);





// For AJAX request
$router->get('/data-dashboard',[DashboardController::class,'getPersonsData']);

$router->get('/persons-data', [PersonController::class, 'getPersonsData']);
$router->get('/persons-edit', [PersonController::class, 'show']); // remove {id}

// post 

$router->post('/people/update', [PersonController::class, 'update']);
$router->post('/people/delete', [PersonController::class, 'delete']);