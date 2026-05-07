# Documentación Integral del Proyecto: Diabet Gluc

## 1. Requisitos del Producto
Diabet Gluc es un sistema de software diseñado para el manejo integral de la información clínica y los hábitos de pacientes diabéticos, facilitando su autocuidado y el monitoreo de sus niveles [1]. El sistema permitirá:
* Autenticación de usuarios mediante correo y contraseña [3].
* Registro de nuevos pacientes capturando sus datos personales [3].
* Un panel de control (Dashboard) para registrar y visualizar el historial de los niveles de glucosa mediante un gráfico interactivo y una tabla [3].
* Prevención de errores informando al usuario en caso de datos inválidos mediante una pantalla de error [3, 4].

## 2. Arquitectura y Stack
* **Backend:** PHP puro (Vanilla PHP) sin frameworks.
* **Base de Datos:** MySQL puro gestionado a través de Docker en el puerto `3306`.
* **Servidor Local:** Apache (mediante XAMPP, con el módulo MySQL de XAMPP desactivado).
* **URL Base del Proyecto Local:** `http://localhost/3070430/tatiana`
* **Implementación:** Modular. Te pediré generar el código fase por fase, pero debes tener en cuenta toda esta arquitectura desde el inicio.

## 3. Modelo de Datos
El modelo lógico relacional debe estar normalizado hasta la Tercera Forma Normal (3FN) para evitar redundancias y asegurar la integridad referencial [5, 6]. 
* **Credenciales de Acceso Local:** Usuario: `root` | Contraseña: `123` | Host: `127.0.0.1` o `localhost` | Puerto: `3306`.
* **Script SQL requerido (Tablas principales):**
  * `Usuario` (o `Paciente`): `id_usuario` (INT, PK), `nombre` (VARCHAR), `correo` (VARCHAR, UNIQUE), `contraseña` (VARCHAR 255), `fecha_nacimiento` (DATE) [5, 7].
  * `Registro_Glucosa`: `id_registro` (INT, PK), `id_usuario` (INT, FK), `nivel_glucosa` (DECIMAL 5,2), `fecha_hora` (DATETIME), `notas` (VARCHAR) [5, 7].
  * Tablas secundarias para integridad médica: `Medico`, `Dieta` (o `Alimento`) y `Registro_Insulina` [5, 7].
* **Políticas de Seguridad:** Se debe garantizar la confidencialidad (acceso solo a autorizados), la integridad (proteger de modificaciones no autorizadas) y la disponibilidad [8].

## 4. Ruta y Lógica
* **Conexión a BD (`conexion.php`):** Utilizar la extensión **MySQLi**. 
* **Seguridad en Consultas:** Es OBLIGATORIO utilizar sentencias preparadas (prepared statements) de MySQLi en todos los CRUDs para prevenir inyecciones SQL y cumplir con la política de integridad [8]. Las contraseñas deben guardarse con `password_hash()`.
* **Gestión de Sesiones:** Proteger las rutas internas (como el Dashboard) usando `$_SESSION`. Si no hay sesión, redirigir al login.
* **Flujo de Rutas:**
  1. `/login.php`: Valida correo y contraseña. Si falla, redirige a `/error.php`.
  2. `/registro.php`: Inserta un nuevo usuario en la base de datos y redirige al login.
  3. `/dashboard.php`: Recupera el historial de glucosa del usuario activo en sesión y lo devuelve en JSON para el renderizado del gráfico, además de mostrarlo en una tabla.

## 5. Diseño UI y UX
La interfaz debe cumplir con el estándar de calidad **ISO/IEC 25010**, priorizando la **usabilidad**, la facilidad de aprendizaje, la accesibilidad y la prevención de errores para los pacientes diabéticos [9, 10].
* **Maquetación:** HTML5 y CSS3 nativo (sin Bootstrap ni Tailwind). Diseño basado en tarjetas (cards) centradas, limpias y responsivas [3].
* **Paleta de Colores:** 
  * Azul oscuro: Para botones primarios y encabezados [3].
  * Azul claro: Para fondos secundarios o cabeceras de tablas [3].
  * Verde: Para botones de acción positiva (ej. "Iniciar Sesión") [3].
  * Blanco/Gris claro: Para fondos de la aplicación y tarjetas [3].
  * Rojo/Alerta: Para la pantalla de error (`error.php`) acompañada de un ícono de advertencia [3].
* **Gráficos:** El dashboard debe integrar la librería externa **Chart.js** (vía CDN) para renderizar un gráfico de líneas con el historial de glucosa [3].

## Estructura de Carpetas Sugerida
Crea la siguiente estructura para el desarrollo del proyecto:

```text
/htdocs/3070430/tatiana/
│
├── config/
│   └── conexion.php          # Configuración de BD (MySQLi, root, 123)
│
├── assets/
│   ├── css/
│   │   └── style.css         # Estilos UI/UX (Paleta de colores, cards)
│   ├── js/
│   │   └── chart_glucosa.js  # Lógica de Chart.js consumiendo JSON
│   └── img/                  # Íconos de alerta u otros recursos
│
├── views/
│   ├── login.php             # Pantalla de autenticación
│   ├── registro.php          # Pantalla de registro
│   ├── error.php             # Pantalla de notificación de error
│   └── dashboard.php         # Panel principal (Gráfico y Tabla)
│
├── controllers/
│   ├── auth_controller.php   # Lógica de login y sesiones
│   ├── register_controller.php # Lógica de inserción de usuarios
│   └── glucosa_controller.php  # Lógica para guardar/leer niveles de glucosa
│
├── database/
│   └── diabet_gluc.sql       # Script SQL (Tablas en 3FN)
│
└── index.php                 # Archivo raíz que redirige a views/login.php

***