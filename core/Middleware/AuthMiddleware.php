<?php

namespace Core\Middleware;

use Core\Auth;

class AuthMiddleware {

  public static function check(): void {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? null;
    if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
      http_response_code(401);
      echo json_encode(['status' => 'error', 'message' => 'Token no encontrado o no válido']);
      exit;
    }

    $token = substr($authHeader, 7);
    $payload = Auth::validateToken($token);
    if (!$payload) {
      http_response_code(401);
      echo json_encode(['status' => 'error', 'message' => 'Token expirado o no válido']);
      exit;
    }
  }

}
