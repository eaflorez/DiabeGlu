<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabet Gluc - Error</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="page-center">
        <section class="card error-card">
            <h1>¡Algo salió mal!</h1>
            <p class="error-icon">⚠️</p>
            <p class="error-message"><?php echo isset($_GET['mensaje']) ? htmlspecialchars($_GET['mensaje']) : 'Ocurrió un error inesperado.'; ?></p>
            <a href="login.php" class="btn btn-secondary">Volver al inicio</a>
        </section>
    </main>
</body>
</html>
