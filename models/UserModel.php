<?php

namespace Models;

use Core\Connection;
use PDO;

class UserModel {

  private PDO $db;

  public function __construct() {
    $this->db = Connection::getConnection();
  }

  public function findByEmail(string $email): ?array {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function create(string $name, string $email, string $password): int {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash]);
    return (int)$this->db->lastInsertId();
  }

  public function verifyCredentials(string $email, string $password): ?array {
    $user = $this->findByEmail($email);
    if (!$user) return null;
    if (!password_verify($password, $user['password'])) return null;
    return $user;
  }

}
