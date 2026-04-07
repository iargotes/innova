<?php
declare(strict_types=1);

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$endpointFromEnv = trim((string) getenv('ZENTRUM_LEADS_ENDPOINT'));
$crmEndpointCandidates = array_values(array_filter(array_unique([
    $endpointFromEnv !== '' ? $endpointFromEnv : null,
    'https://crm.innova.com.pa/index.php?route=leads_capture',
    'https://crm.myzentrum360.com/index.php?route=leads_capture',
    $scheme . '://' . $host . '/zentrumgl2/index.php?route=leads_capture',
    $scheme . '://' . $host . '/crm-mvp-myzentrum/public/index.php?route=leads_capture',
    $scheme . '://' . $host . '/index.php?route=leads_capture',
])));
$rateLimitSeconds = 120;
$emailCooldownSeconds = 300;
$maxIpPerHour = 10;
$maxIpPerDay = 40;
$maxEmailPerHour = 4;
$maxFormAgeMs = 7200000;
$minFillTimeMs = 2000;
$error = '';

$logDir = __DIR__ . '/logs';
$attemptLog = $logDir . '/form_attempts.log';
$ratePrefix = $logDir . '/rate_limit_';

$respond = static function (bool $success, string $message, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
};

$getClientIp = static function (): string {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    if ($ip !== '') {
        $parts = explode(',', $ip);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
};

$writeLog = static function (string $message) use ($logDir, $attemptLog): void {
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    @file_put_contents($attemptLog, $line, FILE_APPEND);
};

$buildLandingUrl = static function () use ($scheme, $host): string {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    return $scheme . '://' . $host . $uri;
};

$readRateState = static function (string $file): array {
    if (!is_file($file)) {
        return ['last' => 0, 'events' => []];
    }

    $data = json_decode((string) @file_get_contents($file), true);
    if (!is_array($data)) {
        return ['last' => 0, 'events' => []];
    }

    $last = isset($data['last']) ? (int) $data['last'] : 0;
    $events = [];
    if (!empty($data['events']) && is_array($data['events'])) {
        foreach ($data['events'] as $timestamp) {
            $value = (int) $timestamp;
            if ($value > 0) {
                $events[] = $value;
            }
        }
    }

    return ['last' => $last, 'events' => $events];
};

$writeRateState = static function (string $file, array $state) use ($logDir): void {
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    @file_put_contents($file, json_encode($state, JSON_UNESCAPED_UNICODE));
};

$sendToCrm = static function (string $endpoint, array $payload, string &$error): bool {
    $payload = array_filter($payload, static function ($value) {
        return $value !== null;
    });

    $response = null;
    $httpCode = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
                'X-Requested-With: XMLHttpRequest',
            ],
            CURLOPT_TIMEOUT => 15,
        ]);
        $response = curl_exec($ch);
        if ($response === false) {
            $error = 'No se pudo conectar al CRM.';
            curl_close($ch);
            return false;
        }
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\nAccept: application/json\r\nX-Requested-With: XMLHttpRequest\r\n",
                'content' => http_build_query($payload),
                'timeout' => 15,
            ],
        ]);

        $response = @file_get_contents($endpoint, false, $context);
        if ($response === false) {
            $error = 'No se pudo conectar al CRM.';
            return false;
        }

        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
            $httpCode = (int) $matches[1];
        }
    }

    $data = json_decode((string) $response, true);

    if ($httpCode >= 200 && $httpCode < 300 && is_array($data) && isset($data['success']) && $data['success'] === true) {
        return true;
    }

    if (is_array($data) && !empty($data['message'])) {
        $error = (string) $data['message'];
        return false;
    }

    $snippet = trim(substr((string) $response, 0, 120));
    $error = $snippet !== '' ? 'Respuesta invalida del CRM.' : 'No se pudo enviar el formulario.';
    return false;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $respond(false, 'Metodo no permitido.', 405);
}

$nombre = trim(strip_tags((string) ($_POST['nombre'] ?? '')));
$institucion = trim(strip_tags((string) ($_POST['institucion'] ?? '')));
$cargo = trim(strip_tags((string) ($_POST['cargo'] ?? '')));
$email = trim((string) ($_POST['email'] ?? ''));
$telefono = trim(strip_tags((string) ($_POST['telefono'] ?? '')));
$interes = trim(strip_tags((string) ($_POST['interes'] ?? '')));
$mensaje = trim(strip_tags((string) ($_POST['mensaje'] ?? '')));
$honeypot = trim((string) ($_POST['website_url'] ?? ''));
$formNonce = trim((string) ($_POST['form_nonce'] ?? ''));
$cookieNonce = trim((string) ($_COOKIE['z_form_nonce'] ?? ''));
$submittedAtMs = (int) ($_POST['form_ts'] ?? 0);
$nowMs = (int) (microtime(true) * 1000);
$ua = trim((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));

$ip = $getClientIp();
$rateKeyIp = preg_replace('/[^a-f0-9]/', '', md5($ip));
$rateFileIp = $ratePrefix . 'ip_' . $rateKeyIp . '.json';
$rateKeyEmail = preg_replace('/[^a-f0-9]/', '', md5(strtolower($email)));
$rateFileEmail = $ratePrefix . 'email_' . $rateKeyEmail . '.json';
$now = time();

$strLen = static function (string $value): int {
    if (function_exists('mb_strlen')) {
        return (int) mb_strlen($value);
    }
    return (int) strlen($value);
};

$isLikelyBotUa = $ua === '' || preg_match('/bot|spider|crawler|scrapy|curl|wget|python-requests|httpclient/i', strtolower($ua));
$nameTooLong = $strLen($nombre) > 120;
$institutionTooLong = $strLen($institucion) > 160;
$cargoTooLong = $strLen($cargo) > 100;
$messageTooLong = $strLen($mensaje) > 2000;
$messageTooShort = $strLen($mensaje) < 10;

if ($honeypot !== '') {
    $error = 'No se pudo enviar el formulario.';
    $writeLog("honeypot ip=$ip email=$email");
} elseif ($formNonce === '' || $cookieNonce === '' || !hash_equals($cookieNonce, $formNonce)) {
    $error = 'No se pudo validar el envio del formulario.';
    $writeLog("nonce_mismatch ip=$ip email=$email");
} elseif ($submittedAtMs <= 0 || $submittedAtMs > ($nowMs + 30000)) {
    $error = 'No se pudo validar el envio del formulario.';
    $writeLog("invalid_form_ts ip=$ip email=$email");
} elseif (($nowMs - $submittedAtMs) < $minFillTimeMs) {
    $error = 'Envio demasiado rapido.';
    $writeLog("fast_submit ip=$ip email=$email");
} elseif (($nowMs - $submittedAtMs) > $maxFormAgeMs) {
    $error = 'El formulario expiro. Actualiza la pagina e intenta de nuevo.';
    $writeLog("stale_form ip=$ip email=$email");
} elseif ($isLikelyBotUa) {
    $error = 'No se pudo validar el cliente.';
    $writeLog("invalid_ua ip=$ip email=$email ua=$ua");
} elseif ($nameTooLong || $institutionTooLong || $cargoTooLong || $messageTooLong) {
    $error = 'Uno o mas campos exceden el limite permitido.';
    $writeLog("field_too_long ip=$ip email=$email");
} elseif (preg_match('/https?:\\/\\//i', $mensaje)) {
    $error = 'No se permiten enlaces en el mensaje.';
    $writeLog("message_link_block ip=$ip email=$email");
} elseif ($messageTooShort) {
    $error = 'El mensaje es demasiado corto.';
    $writeLog("message_too_short ip=$ip email=$email");
} elseif ($nombre === '' || $institucion === '' || $email === '' || $interes === '' || $mensaje === '') {
    $error = 'Complete los campos obligatorios.';
    $writeLog("missing_fields ip=$ip email=$email");
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'El correo no es valido.';
    $writeLog("invalid_email ip=$ip email=$email");
}

$ipRate = $readRateState($rateFileIp);
$emailRate = $readRateState($rateFileEmail);
$ipEvents = array_values(array_filter($ipRate['events'], static function ($timestamp) use ($now) {
    return ($now - (int) $timestamp) <= 86400;
}));
$emailEvents = array_values(array_filter($emailRate['events'], static function ($timestamp) use ($now) {
    return ($now - (int) $timestamp) <= 86400;
}));
$ipPerHour = count(array_filter($ipEvents, static function ($timestamp) use ($now) {
    return ($now - (int) $timestamp) <= 3600;
}));
$emailPerHour = count(array_filter($emailEvents, static function ($timestamp) use ($now) {
    return ($now - (int) $timestamp) <= 3600;
}));

if ($error === '' && ($now - (int) $ipRate['last']) < $rateLimitSeconds) {
    $error = 'Demasiados intentos. Intentalo en unos minutos.';
    $writeLog("rate_limited ip=$ip email=$email");
} elseif ($error === '' && $ipPerHour >= $maxIpPerHour) {
    $error = 'Se alcanzo el limite de envios por hora.';
    $writeLog("ip_hour_limit ip=$ip email=$email");
} elseif ($error === '' && count($ipEvents) >= $maxIpPerDay) {
    $error = 'Se alcanzo el limite diario de envios.';
    $writeLog("ip_day_limit ip=$ip email=$email");
} elseif ($error === '' && (int) $emailRate['last'] > 0 && ($now - (int) $emailRate['last']) < $emailCooldownSeconds) {
    $error = 'Ya recibimos una solicitud reciente con ese correo.';
    $writeLog("email_cooldown ip=$ip email=$email");
} elseif ($error === '' && $emailPerHour >= $maxEmailPerHour) {
    $error = 'Ya recibimos varios envios con ese correo en poco tiempo.';
    $writeLog("email_hour_limit ip=$ip email=$email");
}

if ($error !== '') {
    $respond(false, $error, 422);
}

if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$ipEvents[] = $now;
$emailEvents[] = $now;
$writeRateState($rateFileIp, ['last' => $now, 'events' => $ipEvents]);
$writeRateState($rateFileEmail, ['last' => $now, 'events' => $emailEvents]);

$mensajeConInteres = $mensaje;
if ($interes !== '') {
    $mensajeConInteres = '[Interes: ' . $interes . "]\n" . $mensajeConInteres;
}

$payload = [
    'nombre' => $nombre,
    'email' => $email,
    'telefono' => $telefono,
    'empresa' => $institucion,
    'institucion' => $institucion,
    'rol' => $cargo !== '' ? $cargo : null,
    'cargo' => $cargo !== '' ? $cargo : null,
    'interes' => $interes,
    'mensaje' => $mensajeConInteres,
    'source' => 'zentrum_landing',
    'origen' => 'zentrum_landing',
    'product' => 'zentrum_360',
    'producto' => 'Zentrum 360',
    'landing_url' => $buildLandingUrl(),
    'form_ts' => $_POST['form_ts'] ?? null,
    'utm_source' => $_POST['utm_source'] ?? ($_GET['utm_source'] ?? ''),
    'utm_medium' => $_POST['utm_medium'] ?? ($_GET['utm_medium'] ?? ''),
    'utm_campaign' => $_POST['utm_campaign'] ?? ($_GET['utm_campaign'] ?? ''),
    'utm_content' => $_POST['utm_content'] ?? ($_GET['utm_content'] ?? ''),
    'utm_term' => $_POST['utm_term'] ?? ($_GET['utm_term'] ?? ''),
];

$lastError = '';
$usedEndpoint = '';
$sent = false;
foreach ($crmEndpointCandidates as $endpoint) {
    $localError = '';
    if ($sendToCrm($endpoint, $payload, $localError)) {
        $sent = true;
        $usedEndpoint = $endpoint;
        break;
    }
    $lastError = $localError;
    $writeLog("crm_attempt_failed ip=$ip email=$email endpoint=$endpoint error=$localError");
}

if (!$sent) {
    $respond(false, $lastError !== '' ? $lastError : 'No se pudo conectar al pipeline de leads.', 502);
}

$writeLog("ok ip=$ip email=$email endpoint=$usedEndpoint");
$respond(true, 'Solicitud enviada correctamente.');
