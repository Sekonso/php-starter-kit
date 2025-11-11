<?php

use App\Core\Database;
use App\Core\Router;

set_error_handler(require BASE_PATH . '/App/Core/errorHandler.php');

initEnv();

try {
    session_init();

    Database::config(
        host: $_ENV['DB_HOST'],
        dbname: $_ENV['DB_NAME'],
        charset: $_ENV['DB_CHARSET'],
        username: $_ENV['DB_USERNAME'],
        password: $_ENV['DB_PASSWORD']
    );

    $router = new Router();
    require BASE_PATH . '/App/Core/routes.php';

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

    $router->dispatch($method, $path);
} catch (Throwable $th) {
    Router::abort(500, $th);
}
