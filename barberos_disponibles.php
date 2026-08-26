<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config.php';

$fecha = $_GET['fecha'] ?? '';
$hora = $_GET['hora'] ?? '';
$fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
$horaValida = DateTime::createFromFormat('H:i', $hora);

if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fecha || !$horaValida || $horaValida->format('H:i') !== $hora) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Fecha u hora no válidas.']);
    exit;
}

try {
    $consulta = db()->prepare('SELECT barbero FROM citas WHERE fecha = :fecha AND hora = :hora');
    $consulta->execute(['fecha' => $fecha, 'hora' => $hora]);
    $ocupados = array_column($consulta->fetchAll(), 'barbero');
    $todos = ['Juan Pérez', 'Luis Hernández', 'Carlos Ramírez'];
    $disponibles = in_array('Por asignar', $ocupados, true) ? [] : array_values(array_diff($todos, $ocupados));
    echo json_encode(['ok' => true, 'barberos' => $disponibles]);
} catch (Throwable $error) {
    error_log('Barbería Elite - barberos_disponibles.php: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No fue posible consultar los barberos disponibles.']);
}
