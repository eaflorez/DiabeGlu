<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$nombreUsuario = htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Paciente');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabet Gluc - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="page-center dashboard-page">
        <section class="card dashboard-card">
            <div class="dashboard-header">
                <div>
                    <h1>Bienvenido, <?php echo $nombreUsuario; ?></h1>
                    <p>Monitorea tu historial de glucosa y registra nuevas mediciones.</p>
                </div>
                <a href="../controllers/logout.php" class="btn btn-secondary">Cerrar sesión</a>
            </div>

            <div class="dashboard-grid">
                <article class="card summary-card">
                    <h2>Registrar glucosa</h2>
                    <form action="../controllers/glucosa_controller.php" method="post" class="form-card small-form">
                        <label for="nivel_glucosa">Nivel de glucosa (mg/dL)</label>
                        <input type="number" step="0.01" id="nivel_glucosa" name="nivel_glucosa" required placeholder="120.00">

                        <label for="fecha_hora">Fecha y hora</label>
                        <input type="datetime-local" id="fecha_hora" name="fecha_hora" required>

                        <label for="notas">Notas (opcional)</label>
                        <textarea id="notas" name="notas" rows="3" placeholder="Ejemplo: Antes de desayuno"></textarea>

                        <button type="submit" class="btn btn-primary">Guardar registro</button>
                    </form>
                </article>

                <article class="card chart-card">
                    <h2>Historial de glucosa</h2>
                    <canvas id="glucosaChart"></canvas>
                </article>
            </div>

            <article class="card table-card">
                <h2>Registros recientes</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha y hora</th>
                                <th>Nivel</th>
                                <th>Notas</th>
                            </tr>
                        </thead>
                        <tbody id="registrosBody">
                            <tr><td colspan="3" class="empty-state">Cargando datos...</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../assets/js/chart_glucosa.js"></script>
</body>
</html>
