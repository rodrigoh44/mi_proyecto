<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

$datos = json_decode(file_get_contents('php://input'), true);
if (!is_array($datos)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'mensaje' => 'Datos de reserva no válidos.']);
    exit;
}

function texto(array $datos, string $campo): string
{
    return trim((string) ($datos[$campo] ?? ''));
}

$nombre = texto($datos, 'nombre');
$apellido = texto($datos, 'apellido');
$telefono = texto($datos, 'telefono');
$servicio = texto($datos, 'servicio');
$barbero = texto($datos, 'barbero');
$fecha = texto($datos, 'fecha');
$hora = texto($datos, 'hora');

$precios = [
    'Fade Bajo' => 150, 'Mid Fade' => 150, 'Taper Fade' => 150,
    'French Crop' => 180, 'Buzz Cut' => 150, 'Escolar' => 120,
    'Barba y Bigote' => 100, 'Perfilado' => 100, 'Ceja' => 80,
    'Mascarilla Negra' => 100, 'Servicio a domicilio' => 190, 'Pompadour' => 150,
];
$barberosPermitidos = ['Juan Pérez', 'Luis Hernández', 'Carlos Ramírez'];
$fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
$horaValida = DateTime::createFromFormat('H:i', $hora);

if (
    mb_strlen($nombre) < 2 || mb_strlen($apellido) < 2 || !preg_match('/^\d{10,15}$/', $telefono)
    || !isset($precios[$servicio]) || !in_array($barbero, $barberosPermitidos, true)
    || !$fechaValida || $fechaValida->format('Y-m-d') !== $fecha
    || !$horaValida || $horaValida->format('H:i') !== $hora
) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Revisa los datos de la cita.']);
    exit;
}

try {
    $verificar = db()->prepare('SELECT 1 FROM citas WHERE fecha = :fecha AND hora = :hora AND (barbero = :barbero OR barbero = "Por asignar") LIMIT 1');
    $verificar->execute(['fecha' => $fecha, 'hora' => $hora, 'barbero' => $barbero]);
    if ($verificar->fetchColumn()) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'Ese barbero ya no está disponible en ese horario.']);
        exit;
    }

    $consulta = db()->prepare(
        'INSERT INTO citas (nombre, apellido, telefono, servicio, precio, barbero, fecha, hora) VALUES (:nombre, :apellido, :telefono, :servicio, :precio, :barbero, :fecha, :hora)'
    );
    $consulta->execute([
        'nombre' => $nombre, 'apellido' => $apellido, 'telefono' => $telefono,
        'servicio' => $servicio, 'precio' => $precios[$servicio], 'barbero' => $barbero,
        'fecha' => $fecha, 'hora' => $hora,
    ]);
    echo json_encode(['ok' => true, 'mensaje' => 'Cita registrada correctamente.']);
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        http_response_code(409);
        echo json_encode(['ok' => false, 'mensaje' => 'Esa hora acaba de ser reservada. Elige otra.']);
        exit;
    }
    error_log('Barbería Elite - guardar_cita.php: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No fue posible guardar la cita.']);
}
