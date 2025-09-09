<?php
namespace App\Core;

class App {
    private array $routes = [];
    public function __construct(array $routes){ $this->routes = $routes; }

    public function run(): void {
        $r = trim($_GET['r'] ?? '', '/');
        if ($r === '') $r = 'dashboard'; // default
        if (!isset($this->routes[$r])) {
            http_response_code(404);
            echo "<h1>404</h1><p>No route for: ".htmlspecialchars($r)."</p>"; return;
        }
        [$controller, $method] = $this->routes[$r];
        $fqcn = 'App\\Controllers\\'.$controller;
        if (!class_exists($fqcn)) { http_response_code(500); echo "Controller not found: $fqcn"; return; }
        $obj = new $fqcn();
        if (!method_exists($obj, $method)) { http_response_code(500); echo "Method not found: $controller::$method"; return; }
        $obj->$method();
    }
}
