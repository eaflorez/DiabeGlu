<?php
// controllers/auth_controller.php
session_start();

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/login.php');
    exit;
}

$correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
$clave = filter_input(INPUT_POST, 'clave', FILTER_UNSAFE_RAW);

if (!$correo || empty($clave)) {
    header('Location: ../views/error.php?mensaje=' . urlencode('Correo o contraseña inválidos.'));
    exit;
}

try {
    $conexion = conectarBD();
    $stmt = $conexion->prepare('SELECT id_usuario, nombre, correo, contraseña FROM Usuario WHERE correo = ? LIMIT 1');
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        if (password_verify($clave, $usuario['contraseña'])) {
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_correo'] = $usuario['correo'];

            header('Location: ../views/dashboard.php');
            exit;
        }
    }

    header('Location: ../views/error.php?mensaje=' . urlencode('Credenciales incorrectas.'));
    exit;
} catch (Exception $e) {
    header('Location: ../views/error.php?mensaje=' . urlencode('Error de conexión o consulta.'));
    exit;
} finally {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if (isset($conexion)) {
        cerrarBD($conexion);
    }
}
