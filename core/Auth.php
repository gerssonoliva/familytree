<?php

namespace Core;

/**
	* JWT helper Simple (Sin usa librerías externas).
	* IMPORTANTE: Para producción sugiero usar alguna librería (Ejemplo: firebase/php-jwt).
	* Esta es una implementación mínima para fines de demostración / prueba.
*/

class Auth {
	private static string $secret = 'CHANGE_THIS_SECRET_TO_A_STRONG_KEY';

	public static function generateToken(array $payload, int $ttl = 3600): string {
		$header = ['alg' => 'HS256', 'typ' => 'JWT'];
		$iat = time();
		$exp = $iat + $ttl;
		$payload['iat'] = $iat;
		$payload['exp'] = $exp;

		$segments = [];
		$segments[] = self::base64url_encode(json_encode($header));
		$segments[] = self::base64url_encode(json_encode($payload));
		$signing_input = implode('.', $segments);
		$signature = hash_hmac('sha256', $signing_input, self::$secret, true);
		$segments[] = self::base64url_encode($signature);
		return implode('.', $segments);
	}

	public static function validateToken(string $token): ?array {
		$parts = explode('.', $token);
		if (count($parts) !== 3) return null;

		[$header_b64, $payload_b64, $sig_b64] = $parts;
		$header = json_decode(self::base64url_decode($header_b64), true);
		$payload = json_decode(self::base64url_decode($payload_b64), true);
		$signature = self::base64url_decode($sig_b64);

		$valid_sig = hash_hmac('sha256', $header_b64.'.'.$payload_b64, self::$secret, true);
		if (!hash_equals($valid_sig, $signature)) return null;
		if (!isset($payload['exp']) || time() > $payload['exp']) return null;
		return $payload;
	}

	private static function base64url_encode($data) {
		return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
	}

	private static function base64url_decode($data) {
		$remainder = strlen($data) % 4;
		if ($remainder) $data .= str_repeat('=', 4 - $remainder);
		return base64_decode(strtr($data, '-_', '+/'));
	}

}
