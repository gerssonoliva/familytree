<?php
namespace Core;

/**
	* JWT helper Simple (Sin usa librerías externas).
	* IMPORTANTE: Para producción sugiero usar alguna librería (Ejemplo: firebase/php-jwt).
	* Esta es una implementación mínima para fines de demostración / prueba.
*/

require_once 'Config.php';

use PDO;
use PDOException;

class Connection {
    
	private static ?PDO $pdo = null;

	public static function getConnection(): PDO {
		if (self::$pdo !== null) return self::$pdo;

		/* $host = '127.0.0.1';
		$db   = 'your_db';
		$user = 'your_user';
		$pass = 'your_pass';
		$charset = 'utf8mb4'; */

		$server = "mysql:host=".SERVIDOR_BD.";port=".PUERTO_BD.";dbname=".NOMBRE_BD.";charset=".CHARSET;
		$user = USUARIO_BD;
		$pass = CLAVE_BD;

		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];

		try {
			self::$pdo = new PDO($server, $user, $pass, $options);
			return self::$pdo;
		} catch (PDOException $e) {
			// En producción no mostrar mensaje crudo
			throw new \RuntimeException('Database connection failed.');
		}
	}

}
