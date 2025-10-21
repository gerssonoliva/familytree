<?php

require_once __DIR__ . '/../core/Connection.php';

use Core\Connection;

try {
  $db = Connection::getConnection();
  echo "Conexión exitosa a la base de datos.\n";

  // Mostrar base de datos actual y versión
  $stmt = $db->query("SELECT DATABASE() AS db, VERSION() AS version");
  $info = $stmt->fetch();
  echo "Base de datos: " . $info['db'] . "\n";
  echo "Versión MySQL: " . $info['version'] . "\n";
} catch (Throwable $e) {
  echo "Error: " . $e->getMessage() . "\n";
}
