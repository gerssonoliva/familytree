<?php

namespace Controllers;

use Core\Auth;
use Models\UserModel;
use Exception;

class AuthController {

  private UserModel $users;

  public function __construct() {
    $this->users = new UserModel();
  }

  public function register(): array {
    $input = json_decode(file_get_contents('php://input'), true);
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        throw new Exception("Todos los campos son obligatorios");
    }

    if ($this->users->findByEmail($email)) {
        throw new Exception("Email ya registrado");
    }

    $id = $this->users->create($name, $email, $password);
    $token = Auth::generateToken(['user_id' => $id, 'email' => $email], 86400); // 24h

    return [
        'message' => 'Usuario registrado con éxito',
        'token' => $token
    ];
  }

  public function login(): array {
    $input = json_decode(file_get_contents('php://input'), true);
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if ($email === '' || $password === '') {
        throw new Exception("Email y contraseña son obligatorios");
    }

    $user = $this->users->verifyCredentials($email, $password);
    if (!$user) {
        throw new Exception("Credenciales inválidas");
    }

    $token = Auth::generateToken(['user_id' => $user['id'], 'email' => $user['email']], 86400);

    return [
        'message' => 'Login exitoso',
        'token' => $token
    ];
  }

}
