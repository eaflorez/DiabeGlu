<?php
// 1. Configuración de conexión a la base de datos remota
$host = 'sql5.freesqldatabase.com';
$usuario = 'sql5824222';
$contrasena = 'vRc7V1i3IW';
$base_datos = 'sql5824222';
$puerto = 3306;

// Intentar conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos, $puerto);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// 2. Obtener algunas estadísticas para el dashboard (ejemplos)
$stats_pacientes = $conexion->query("SELECT COUNT(*) as total FROM pacientes") ?: ['total' => 0];
$datos_pacientes = $stats_pacientes->fetch_assoc();
$cant_pacientes = $datos_pacientes['total'];

$stats_historias = $conexion->query("SELECT COUNT(*) as total FROM historia_clinica") ?: ['total' => 0];
$datos_historias = $stats_historias->fetch_assoc();
$cant_historias = $datos_historias['total'];

$stats_recomendaciones = $conexion->query("SELECT COUNT(*) as total FROM recomendaciones_alimentarias") ?: ['total' => 0];
$datos_recomendaciones = $stats_recomendaciones->fetch_assoc();
$cant_recomendaciones = $datos_recomendaciones['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiabeGlu - Dashboard</title>
    <!-- Tailwind CSS desde CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fuente Inter -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-menu a:hover { background-color: #f0f9ff; }
        .sidebar-menu a.active { background-color: #e0f2fe; border-right: 3px solid #0284c7; }
    </style>
</head>
<body class="bg-white text-gray-800">
    <div class="flex h-screen min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg border-r border-gray-200 flex flex-col">
            <!-- Logo Header -->
            <div class="p-5 border-b border-gray-200 flex items-center justify-center">
                <h1 class="text-xl font-bold text-blue-700">DiabeGlu</h1>
            </div>

            <!-- Main Menu -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2 sidebar-menu">
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg active">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">🏠</span>
                            <span class="font-medium">Inicio</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">👥</span>
                            <span class="font-medium">Pacientes</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">📊</span>
                            <span class="font-medium">Historia Clínica</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">🥗</span>
                            <span class="font-medium">Recomendaciones Alimentarias</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">📈</span>
                            <span class="font-medium">Seguimiento y Reportes</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <span class="inline-block w-5 h-5 mr-3 text-blue-600">⚙️</span>
                            <span class="font-medium">Configuración</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- User / Footer -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-medium">U</div>
                    <div class="ml-3">
                        <div class="text-sm font-medium">Usuario</div>
                        <div class="text-xs text-gray-500">Sistema DiabeGlu</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Inicio - DiabeGlu</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600"></span>
                        <button class="text-sm text-gray-600 hover:text-gray-900">Cerrar sesión</button>
                    </div>
                </div>
            </header>

            <!-- Stats Panel (Top Cards) -->
            <div class="p-6 bg-gray-50 flex flex-wrap gap-4">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-6 py-4 flex-1 min-w-48">
                    <p class="text-sm text-gray-500">Pacientes registrados</p>
                    <p class="text-2xl font-bold text-blue-700"><?php echo $cant_pacientes; ?></p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-6 py-4 flex-1 min-w-48">
                    <p class="text-sm text-gray-500">Historias clínicas completas</p>
                    <p class="text-2xl font-bold text-blue-700"><?php echo $cant_historias; ?></p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-6 py-4 flex-1 min-w-48">
                    <p class="text-sm text-gray-500">Recomendaciones alimentarias</p>
                    <p class="text-2xl font-bold text-blue-700"><?php echo $cant_recomendaciones; ?></p>
                </div>
            </div>

            <!-- Main Dashboard Grid -->
            <div class="flex-1 p-6 space-y-6">
                <!-- Welcome Section -->
                <section class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Bienvenido a DiabeGlu</h3>
                    <p class="text-gray-600">
                        En esta plataforma podrás gestionar el seguimiento de pacientes, consultar historias clínicas,
                        revisar estados de control glucémico y recibir recomendaciones alimentarias
                        para apoyar el manejo integral de la diabetes.
                    </p>
                </section>

                <!-- Quick Actions -->
                <section class="grid md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                        <h4 class="text-sm font-medium text-gray-900">Registrar nuevo paciente</h4>
                        <p class="text-xs text-gray-500 mt-1">
                            Comienza el seguimiento desde el primer registro.
                        </p>
                        <button class="mt-3 px-4 py-2 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700 transition">
                            Ir a pacientes
                        </button>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                        <h4 class="text-sm font-medium text-gray-900">Consultar historia clínica</h4>
                        <p class="text-xs text-gray-500 mt-1">
                            Revisa antecedentes, controles y medicación.
                        </p>
                        <button class="mt-3 px-4 py-2 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700 transition">
                            Ir a historia clínica
                        </button>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 text-center">
                        <h4 class="text-sm font-medium text-gray-900">Recomendaciones alimentarias</h4>
                        <p class="text-xs text-gray-500 mt-1">
                            Genera planes de alimentación personalizados.
                        </p>
                        <button class="mt-3 px-4 py-2 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700 transition">
                            Ir a recomendaciones
                        </button>
                    </div>
                </section>

                <!-- Placeholder / Future Charts -->
                <section class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        Indicadores de seguimiento (ejemplo visual)
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-600">Gráfico de niveles promedio de glucosa</p>
                            <p class="mt-2 text-sm text-gray-500">
                                (Se integrará más adelante con datos de mediciones_glucometria)
                            </p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-600">Adherencia a recomendaciones alimentarias</p>
                            <p class="mt-2 text-sm text-gray-500">
                                (Se integrará más adelante con datos de recomendaciones_alimentarias)
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>
</html>