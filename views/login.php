<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabet Gluc - Iniciar Sesión</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="page-center">
        <section class="card auth-card">
            <h1>Iniciar Sesión</h1>
            <p>Accede para ver tu panel de control y registrar tus niveles de glucosa.</p>
            <form action="../controllers/auth_controller.php" method="post" class="form-card">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="usuario@correo.com">

                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required placeholder="********">

                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
            </form>
            <p class="form-note">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
            <p class="form-note">¿Eres médico? <a href="medico.php">Ir al panel médico</a></p>
        </section>
    </main>
</body>
</html>
