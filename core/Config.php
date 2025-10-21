<?php

/**
	* Config para manejar variables globales de conexión.
	* IMPORTANTE: Para producción reemplazar valores de la DB en servidor.
*/

	date_default_timezone_set('America/Lima');
  define("SERVIDOR_BD", "localhost");
	define("USUARIO_BD", "root");
	define("CLAVE_BD", "");
	define("PUERTO_BD", "3306");
	define("NOMBRE_BD", "familytree_db");
	define("CHARSET", "utf8mb4");
