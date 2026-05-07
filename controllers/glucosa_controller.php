<?php
// controllers/glucosa_controller.php
session_start();

require_once __DIR__ . '/../config/conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}

$usuarioId = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nivel_glucosa = filter_input(INPUT_POST, 'nivel_glucosa', FILTER_VALIDATE_FLOAT);
    $fecha_hora = filter_input(INPUT_POST, 'fecha_hora', FILTER_SANITIZE_STRING);
    $notas = trim(filter_input(INPUT_POST, 'notas', FILTER_SANITIZE_STRING));

    if ($nivel_glucosa === false || empty($fecha_hora)) {
        header('Location: ../views/error.php?mensaje=' . urlencode('Datos de glucosa inválidos.'));
        exit;
    }

    try {
        $conexion = conectarBD();
        $stmt = $conexion->prepare('INSERT INTO Registro_Glucosa (id_usuario, nivel_glucosa, fecha_hora, notas) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('idss', $usuarioId, $nivel_glucosa, $fecha_hora, $notas);
        $stmt->execute();

        header('Location: ../views/dashboard.php?registro=success');
        exit;
    } catch (Exception $e) {
        header('Location: ../views/error.php?mensaje=' . urlencode('Error al guardar el registro de glucosa.'));
        exit;
    } finally {
        if (isset($stmt) && $stmt instanceof mysqli_stmt) {
            $stmt->close();
        }
        if (isset($conexion)) {
            cerrarBD($conexion);
        }
    }
}

try {
    $conexion = conectarBD();
    $stmt = $conexion->prepare('SELECT id_registro, nivel_glucosa, fecha_hora, notas FROM Registro_Glucosa WHERE id_usuario = ? ORDER BY fecha_hora DESC');
    $stmt->bind_param('i', $usuarioId);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $registros = [];
    while ($fila = $resultado->fetch_assoc()) {
        $registros[] = $fila;
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($registros);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo obtener el historial de glucosa.']);
    exit;
} finally {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion)) {
        cerrarBD($conexion);
    }
}
