# Plan de Desarrollo: Diabet Gluc

## Objetivo
Definir las tareas necesarias para desarrollar el proyecto Diabet Gluc con PHP puro, MySQL, Apache/XAMPP y frontend HTML/CSS nativo.

## Fases de Desarrollo

### Fase 1: Estructura y Base de Datos
1. Crear la carpeta `database/`.
2. Crear el script SQL `database/diabet_gluc.sql`.
   - Definir la base de datos `diabet_gluc`.
   - Crear tabla `Usuario` con campos: `id_usuario`, `nombre`, `correo`, `contraseña`, `fecha_nacimiento`, `created_at`, `updated_at`.
   - Crear tabla `Medico` con campos: `id_medico`, `nombre`, `especialidad`, `correo`, `telefono`.
   - Crear tabla `Dieta` con campos: `id_dieta`, `id_usuario`, `descripcion`, `fecha_inicio`, `objetivo`.
   - Crear tabla `Registro_Insulina` con campos: `id_insulina`, `id_usuario`, `tipo_insulina`, `dosis`, `fecha_hora`, `notas`.
   - Crear tabla `Registro_Glucosa` con campos: `id_registro`, `id_usuario`, `nivel_glucosa`, `fecha_hora`, `notas`.
   - Definir claves primarias y foráneas, índices, y restricciones de unicidad.
3. Documentar el script SQL con comentarios y la normalización 3FN.

### Fase 2: Configuración y Conexión
1. Crear la carpeta `config/`.
2. Implementar `config/conexion.php` con MySQLi.
   - Conexión usando host `127.0.0.1` / `localhost`, puerto `3306`, usuario `root`, contraseña `123`.
   - Manejo de errores de conexión.
   - Uso de `mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)` opcional.

### Fase 3: Backend y Controladores
1. Crear la carpeta `controllers/`.
2. Implementar `controllers/auth_controller.php`.
   - Validar login con correo y contraseña.
   - Consultas preparadas MySQLi.
   - Verificar `password_verify()`.
   - Iniciar sesión y redirigir a `views/dashboard.php`.
   - Redirigir a `views/error.php` en caso de fallo.
3. Implementar `controllers/register_controller.php`.
   - Validar datos de registro.
   - Hash de contraseña con `password_hash()`.
   - Insertar usuario con consultas preparadas.
   - Redirigir a `views/login.php` tras registro exitoso.
4. Implementar `controllers/glucosa_controller.php`.
   - Guardar registros de glucosa.
   - Leer historial de glucosa del usuario activo.
   - Devolver datos en formato JSON para Chart.js.

### Fase 4: Vistas y UI
1. Crear la carpeta `views/`.
2. Implementar `views/login.php`.
   - Formulario de correo y contraseña.
   - Envío a `controllers/auth_controller.php`.
   - Interfaz basada en tarjetas.
3. Implementar `views/registro.php`.
   - Formulario de registro con nombre, correo, contraseña, fecha de nacimiento.
   - Envío a `controllers/register_controller.php`.
   - Validación básica en frontend.
4. Implementar `views/dashboard.php`.
   - Comprobar sesión activa.
   - Mostrar tarjeta de bienvenida y opciones.
   - Mostrar tabla de historial de glucosa.
   - Incluir `assets/js/chart_glucosa.js` y la librería Chart.js desde CDN.
   - Consumir JSON de `controllers/glucosa_controller.php` o ruta AJAX.
5. Implementar `views/error.php`.
   - Mensaje de error con ícono de advertencia.
   - Estilos rojos para alerta.

### Fase 5: Frontend Estático y Recursos
1. Crear la carpeta `assets/css/` y `assets/js/`.
2. Crear `assets/css/style.css`.
   - Estilos responsivos, cards, paleta de colores.
   - Botones primarios en azul oscuro y verde para acciones.
   - Fondos blanco/gris claro y cabeceras azul claro.
   - Estilos de error rojo.
3. Crear `assets/js/chart_glucosa.js`.
   - Código para solicitar historial JSON.
   - Renderizar gráfico de líneas con Chart.js.
4. Añadir carpeta `assets/img/` para íconos y recursos.

### Fase 6: Rutas y Archivo Raíz
1. Crear `index.php` en la raíz.
   - Redirigir a `views/login.php`.
2. Revisar rutas y URLs relativas para `views`, `config`, `controllers` y `assets`.

### Fase 7: Validación y Seguridad
1. Asegurar que todas las consultas usan prepared statements.
2. Proteger rutas internas con `session_start()` y verificación de sesión.
3. Sanitizar entradas básicas y manejar errores de formulario.
4. Proteger contra accesos directos no autorizados.

### Fase 8: Pruebas y Documentación
1. Probar registro, login y redirección a dashboard.
2. Probar que errores van a `views/error.php`.
3. Verificar renderizado del gráfico de glucosa.
4. Documentar cómo ejecutar el script SQL y levantar el servidor.

## Archivos Resultantes Esperados
- `database/diabet_gluc.sql`
- `config/conexion.php`
- `controllers/auth_controller.php`
- `controllers/register_controller.php`
- `controllers/glucosa_controller.php`
- `views/login.php`
- `views/registro.php`
- `views/dashboard.php`
- `views/error.php`
- `assets/css/style.css`
- `assets/js/chart_glucosa.js`
- `assets/img/` (ícono de alerta)
- `index.php`

## Notas Adicionales
- Mantener compatibilidad con Apache/XAMPP y MySQL en Docker.
- Usar `localhost` o `127.0.0.1` en la conexión.
- Mantener la estructura modular solicitada.
