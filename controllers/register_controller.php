<?php
// controllers/register_controller.php

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/registro.php');
    exit;
}

$nombre = trim(filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING));
$correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$clave = filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW);
$fecha_nacimiento = filter_input(INPUT_POST, 'fecha_nacimiento', FILTER_SANITIZE_STRING);

if (!$nombre || !$correo || empty($clave) || !$fecha_nacimiento) {
    header('Location: ../views/error.php?mensaje=' . urlencode('Todos los campos son obligatorios.'));
    exit;
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_nacimiento)) {
    header('Location: ../views/error.php?mensaje=' . urlencode('Fecha de nacimiento inválida.'));
    exit;
}

$hashedPassword = password_hash($clave, PASSWORD_DEFAULT);

try {
    $conexion = conectarBD();
    $stmt = $conexion->prepare('INSERT INTO Usuario (nombre, correo, contraseña, fecha_nacimiento) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $nombre, $correo, $hashedPassword, $fecha_nacimiento);
    $stmt->execute();

    header('Location: ../views/login.php?registro=success');
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        header('Location: ../views/error.php?mensaje=' . urlencode('El correo ya está registrado.'));
    } else {
        header('Location: ../views/error.php?mensaje=' . urlencode('Error al registrar el usuario.'));
    }
    exit;
} finally {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion)) {
        cerrarBD($conexion);
    }
}
