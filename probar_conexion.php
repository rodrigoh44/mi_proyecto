<?php
declare(strict_types=1);

/*
 * Archivo temporal de diagnóstico.
 * Súbelo, abrelo una vez y ELIMÍNALO después de comprobar la conexión.
 */
header('Content-Type: text/plain; charset=utf-8');

try {
    require __DIR__ . '/config.php';
    $conexion = db();
    $base = $conexion->query('SELECT DATABASE()')->fetchColumn();
    echo "Conexión correcta a la base de datos: {$base}\n";
    echo "Elimina ahora probar_conexion.php del hosting.";
} catch (Throwable $error) {
    echo "Error de conexión: " . $error->getMessage() . "\n";
    echo "No compartas la contraseña de config.php.";
}
