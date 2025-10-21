<?php

namespace Core\Middleware;

class Logger {
  
  private static string $file = __DIR__ . '/../../logs/app.log';

  public static function info(string $message): void {
    self::write('INFO', $message);
  }

  public static function error(string $message): void {
    self::write('ERROR', $message);
  }

  private static function write(string $level, string $message): void {
    date_default_timezone_set('America/Lima');
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
    $log = "[$timestamp][$level][$ip] $message" . PHP_EOL;

    // Crear la carpeta logs si no existe
    $dir = dirname(self::$file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    //--

    file_put_contents(self::$file, $log, FILE_APPEND);
  }
}
