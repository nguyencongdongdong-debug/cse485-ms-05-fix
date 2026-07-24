<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$controllerMap = [
    'category' => [
        'class' => 'CategoryController',
        'file' => __DIR__ . '/../controllers/CategoryController.php',
        'actions' => [
            'index',
            'create',
            'edit',
            'delete',
        ],
    ],
];

$controllerKey = strtolower(
    trim((string) ($_GET['controller'] ?? 'category'))
);

$action = strtolower(
    trim((string) ($_GET['action'] ?? 'index'))
);

if (!isset($controllerMap[$controllerKey])) {
    http_response_code(404);
    echo 'Controller không hợp lệ.';
    exit;
}

$route = $controllerMap[$controllerKey];

if (!in_array($action, $route['actions'], true)) {
    http_response_code(404);
    echo 'Action không hợp lệ.';
    exit;
}

require_once $route['file'];

$controllerClass = $route['class'];
$controller = new $controllerClass();
$controller->{$action}();
