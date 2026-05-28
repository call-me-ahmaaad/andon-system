<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

match (true) {
    // * Authentication
    $method === 'GET' && $uri === '/login' => $auth->index(),
    $method === 'POST' && $uri === '/login' => $auth->login(),
    $method === 'GET' && $uri === '/logout' => $auth->logout(),

    // * Dashboard
    $method === 'GET' && $uri === '/' => $dashboard->index(),

    default => http_response_code(404)
};