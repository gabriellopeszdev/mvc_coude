<?php
// routes.php

use Lopee\MvcCoude\controllers\AuthController;
use Lopee\MvcCoude\controllers\UserController;

global $router;

$router->get('/', function() {
    redirect('/login');
});

// Auth
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// User CRUD e Dashboard    
$router->get('/dashboard', [Lopee\MvcCoude\controllers\FinanceController::class, 'index']);
$router->post('/transaction/add', [Lopee\MvcCoude\controllers\FinanceController::class, 'storeTransaction']);
$router->post('/transaction/delete', [Lopee\MvcCoude\controllers\FinanceController::class, 'deleteTransaction']);
$router->post('/transaction/update', [Lopee\MvcCoude\controllers\FinanceController::class, 'updateTransaction']);
$router->post('/goal/add', [Lopee\MvcCoude\controllers\FinanceController::class, 'storeGoal']);

$router->get('/edit', [UserController::class, 'showEdit']);
$router->post('/update', [UserController::class, 'update']);
$router->post('/delete', [UserController::class, 'delete']);
