<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabet Gluc - Registro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="page-center">
        <section class="card auth-card">
            <h1>Registro de Paciente</h1>
            <p>Completa tus datos para crear tu cuenta y comenzar a registrar tu glucosa.</p>
            <form action="../controllers/register_controller.php" method="post" class="form-card">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre completo">

                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="usuario@correo.com">

                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required placeholder="********">

                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>

                <button type="submit" class="btn btn-primary">Crear Cuenta</button>
            </form>
            <p class="form-note">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </section>
    </main>
</body>
</html>
