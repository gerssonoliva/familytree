<?php

namespace Core;

use Core\Middleware\Logger;
use Core\Middleware\AuthMiddleware;

class Router {

  private array $routes = [];

  public function get(string $path, $handler, bool $protected = false): void {
    $this->routes['GET'][$path] = ['handler' => $handler, 'protected' => $protected];
  }

  public function post(string $path, $handler, bool $protected = false): void {
    $this->routes['POST'][$path] = ['handler' => $handler, 'protected' => $protected];
  }

  public function put(string $path, $handler, bool $protected = false): void {
    $this->routes['PUT'][$path] = ['handler' => $handler, 'protected' => $protected];
  }

  public function delete(string $path, $handler, bool $protected = false): void {
    $this->routes['DELETE'][$path] = ['handler' => $handler, 'protected' => $protected];
  }

  public function run(): void {
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = str_replace('/public/index.php', '', $uri);

    Logger::info("Request: {$method} {$uri}");

    foreach ($this->routes[$method] ?? [] as $path => $config) {
      $pattern = "@^" . preg_replace('/\{[a-zA-Z_]+\}/', '([0-9]+)', $path) . "$@";
      if (preg_match($pattern, $uri, $matches)) {
        array_shift($matches);
        $handler = $config['handler'];
        $protected = $config['protected'];

        // Soporte para [Clase::class, 'método']
        if (is_array($handler) && count($handler) === 2 && class_exists($handler[0])) {
          $instance = new $handler[0]();
          $handler = [$instance, $handler[1]];
        }

        // Autenticación JWT si la ruta es protegida
        if ($protected) {
            AuthMiddleware::check();
        }

        $response = call_user_func_array($handler, $matches);
        echo json_encode(['status' => 'ok', 'data' => $response]);
        return;
      }
    }

    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Route not found']);
  }

}
