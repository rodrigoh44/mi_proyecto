<?php
declare(strict_types=1);

/*
 * Completa estos datos en el archivo que subirás al hosting.
 * No compartas este archivo ni su contenido, especialmente la contraseña.
 */
const DB_HOST = 'localhost';
const DB_NAME = 'sxwhdfbiqx_citas';
const DB_USER = 'sxwhdfbiqx_root';
const DB_PASS = 'Jazminyaritzel12.';
const ADMIN_PASSWORD = 'Agendabarberia';

function db(): PDO
{
    static $conexion = null;

    if ($conexion instanceof PDO) {
        return $conexion;
    }

    $conexion = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $conexion;
}
