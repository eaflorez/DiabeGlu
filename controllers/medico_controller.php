<?php
// controllers/medico_controller.php
require_once __DIR__ . '/../config/conexion.php';

try {
    $conexion = conectarBD();

    $doctores = [];
    $stmtMedico = $conexion->prepare('SELECT id_medico, nombre, especialidad, correo, telefono FROM Medico ORDER BY nombre');
    $stmtMedico->execute();
    $resultadoMedico = $stmtMedico->get_result();
    while ($fila = $resultadoMedico->fetch_assoc()) {
        $doctores[] = $fila;
    }
    $stmtMedico->close();

    $pacientes = [];
    $stmtUsuario = $conexion->prepare(
        'SELECT u.id_usuario,
                u.nombre,
                u.correo,
                u.fecha_nacimiento,
                m.nombre AS medico,
                m.especialidad AS especialidad_medico,
                (SELECT nivel_glucosa FROM Registro_Glucosa WHERE id_usuario = u.id_usuario ORDER BY fecha_hora DESC LIMIT 1) AS ultimo_nivel,
                (SELECT fecha_hora FROM Registro_Glucosa WHERE id_usuario = u.id_usuario ORDER BY fecha_hora DESC LIMIT 1) AS ultima_medicion
         FROM Usuario u
         LEFT JOIN Medico m ON u.id_medico = m.id_medico
         ORDER BY u.nombre'
    );
    $stmtUsuario->execute();
    $resultadoUsuario = $stmtUsuario->get_result();
    while ($fila = $resultadoUsuario->fetch_assoc()) {
        $pacientes[] = $fila;
    }
    $stmtUsuario->close();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['doctores' => $doctores, 'pacientes' => $pacientes]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo obtener la información médica.']);
    exit;
} finally {
    if (isset($conexion)) {
        cerrarBD($conexion);
    }
}
