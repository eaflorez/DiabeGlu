<?php
// config/conexion.php
// Conexión MySQLi para el proyecto Diabet Gluc (Aiven Edition)

// 1. Datos de tu servicio en Aiven
$host = 'mysql-1c9a0cac-diabecglu2026.c.aivencloud.com';
$usuario = 'avnadmin';
$clave = 'AVNS_CRc932-UBpzrBBqX4He'; // Pega aquí la clave de tu captura
$puerto = 17259; // Puerto específico de tu instancia
$baseDatos = 'defaultdb'; // Cámbiala a 'diabet_gluc' solo si ya la creaste en el panel de Aiven

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectarBD() {
    global $host, $usuario, $clave, $puerto, $baseDatos;

    // Aiven requiere SSL. Usamos mysqli_init para configurar la conexión segura.
    $conexion = mysqli_init();
    
    // Configuramos SSL antes de conectar
    $conexion->ssl_set(NULL, NULL, NULL, NULL, NULL);

    // Realizamos la conexión con el flag de SSL
    $conexion->real_connect($host, $usuario, $clave, $baseDatos, $puerto, NULL, MYSQLI_CLIENT_SSL);
    
    $conexion->set_charset('utf8mb4');

    return $conexion;
}

function cerrarBD($conexion) {
    if ($conexion instanceof mysqli) {
        $conexion->close();
    }
}