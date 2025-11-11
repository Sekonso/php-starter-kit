<?php

use App\Controllers\HomeController;
use App\Controllers\PerusahaanController;
use App\Controllers\CustomerController;
use App\Controllers\PenjualanController;

require BASE_PATH . '/App/Core/middlewares.php';

// Base
$router->get('/', HomeController::class);