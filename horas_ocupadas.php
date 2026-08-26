<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/config.php';

$fecha = $_GET['fecha'] ?? '';
if (!DateTime::createFromFormat('Y-m-d', $fecha)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensaje' => 'Datos de consulta no válidos.']);
    exit;
}

try {
    $consulta = db()->prepare('SELECT TIME_FORMAT(hora, "%H:%i") AS hora, barbero FROM citas WHERE fecha = :fecha');
    $consulta->execute(['fecha' => $fecha]);
    $ocupacion = [];
    foreach ($consulta->fetchAll() as $cita) {
        $ocupacion[$cita['hora']][] = $cita['barbero'];
    }

    $barberos = ['Juan Pérez', 'Luis Hernández', 'Carlos Ramírez'];
    $horasOcupadas = [];
    foreach ($ocupacion as $hora => $barberosOcupados) {
        if (in_array('Por asignar', $barberosOcupados, true) || count(array_intersect($barberos, $barberosOcupados)) === count($barberos)) {
            $horasOcupadas[] = $hora;
        }
    }
    echo json_encode(['ok' => true, 'horas' => $horasOcupadas]);
} catch (Throwable $error) {
    error_log('Barbería Elite - horas_ocupadas.php: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No fue posible consultar la disponibilidad.']);
}
