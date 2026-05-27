<?php
/**
 * /var/www/miguel/config/app.php
 * 
 * Cargador de variables de entorno desde .env
 */

$envFilePath = __DIR__ . '/../.env';

if (!file_exists($envFilePath)) {
    die("ERROR: Archivo .env no encontrado en: $envFilePath");
}

$lines = file($envFilePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($lines === false) {
    die("ERROR: No se pudo leer el archivo .env");
}

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || strpos($line, '#') === 0) {
        continue;
    }
    if (strpos($line, '=') === false) {
        continue;
    }

    $pos = strpos($line, '=');
    $name = trim(substr($line, 0, $pos));
    $value = trim(substr($line, $pos + 1));

    // Strip surrounding quotes if present
    if (strlen($value) >= 2) {
        $first = $value[0];
        $last = $value[strlen($value) - 1];
        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
            $value = substr($value, 1, -1);
            $value = trim($value);
        }
    }

    if ($name !== '' && !defined($name)) {
        define($name, $value);
    }
}

// Verificar que las constantes críticas estén definidas
$required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'LOG_PATH'];
foreach ($required as $const) {
    if (!defined($const)) {
        die("ERROR: Constante $const no definida. Revisa el archivo .env");
    }
}
