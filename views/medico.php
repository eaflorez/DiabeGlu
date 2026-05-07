<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabet Gluc - Panel Médico</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="page-center dashboard-page">
        <section class="card dashboard-card">
            <div class="dashboard-header">
                <div>
                    <h1>Panel Médico</h1>
                    <p>Consulta tus pacientes, sus últimos registros de glucosa y los datos de su médico asignado.</p>
                </div>
                <a href="login.php" class="btn btn-secondary">Volver al inicio</a>
            </div>

            <article class="card summary-card">
                <h2>Doctores registrados</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Especialidad</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                            </tr>
                        </thead>
                        <tbody id="doctoresBody">
                            <tr><td colspan="4" class="empty-state">Cargando doctores...</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="card table-card">
                <h2>Pacientes y registros recientes</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Correo</th>
                                <th>Médico</th>
                                <th>Último nivel</th>
                                <th>Última medición</th>
                            </tr>
                        </thead>
                        <tbody id="pacientesBody">
                            <tr><td colspan="5" class="empty-state">Cargando pacientes...</td></tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <script src="../assets/js/medico.js"></script>
</body>
</html>
