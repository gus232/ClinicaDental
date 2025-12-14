<?php
/**
 * Archivo de Configuración Principal
 *
 * Este archivo carga la configuración de la base de datos desde variables de entorno.
 * Las credenciales reales están en el archivo .env (NO versionado en Git).
 *
 * @package ClinicaDental
 * @version 2.5.0
 * @since 2024-11-25 - Migrado a variables de entorno
 */

// Cargar variables de entorno
require_once __DIR__ . '/env-loader.php';

// Cargar headers de seguridad (OWASP ZAP - correcciones)
require_once __DIR__ . '/security_headers.php';

/**
 * Verificar si estamos en entorno de producción
 * @return bool
 */
if (!function_exists('isProduction')) {
    function isProduction() {
        return env('APP_ENV', 'development') === 'production';
    }
}

// ===================================
// CONFIGURACIÓN DE BASE DE DATOS
// ===================================

// Obtener credenciales desde variables de entorno
define('DB_SERVER', env('DB_SERVER', 'localhost'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_NAME', env('DB_NAME', 'hms_v2'));

// Conectar a la base de datos
$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if (mysqli_connect_errno()) {
    // En producción, no mostrar detalles del error
    if (isProduction()) {
        die('Error: No se pudo conectar a la base de datos. Por favor contacte al administrador.');
    } else {
        // En desarrollo, mostrar detalles
        die('Error de conexión MySQL: ' . mysqli_connect_error() . '<br>' .
            'Verifica tu archivo .env con las credenciales correctas.');
    }
}

// Configurar el conjunto de caracteres
mysqli_set_charset($con, 'utf8mb4');

// ===================================
// INCLUIR FUNCIONES RBAC
// ===================================
// Cargar funciones de control de acceso basado en roles
require_once __DIR__ . '/rbac-functions.php';

// ===================================
// CONFIGURACIÓN REGIONAL
// ===================================

// Configurar zona horaria desde .env
$timezone = env('TIMEZONE', 'America/La_Paz');
date_default_timezone_set($timezone);

// Configurar zona horaria en MySQL
// Calcular el offset según la zona horaria
$datetime = new DateTime('now', new DateTimeZone($timezone));
$offset = $datetime->format('P'); // Formato: +04:00 o -04:00
mysqli_query($con, "SET time_zone = '$offset'");

// ===================================
// NOTA: Configuración de reCAPTCHA
// ===================================
// Las constantes de reCAPTCHA se definen en recaptcha-config.php
// (incluido en login.php y registration.php según sea necesario)

// ===================================
// NOTA: Configuración de Sesiones
// ===================================
// Las configuraciones de sesiones (timeouts, duración, advertencias) se gestionan
// desde la base de datos (tabla system_settings) y se pueden modificar desde
// la página web en: admin/security-settings.php
//
// SessionManager.php las lee automáticamente de la BD.
// NO es necesario definirlas aquí.

// ===================================
// INFORMACIÓN DE DEBUG (Solo Desarrollo)
// ===================================
// COMENTADO: Este output corrompe las respuestas JSON de las APIs
/*
if (isDebugMode()) {
    // Mostrar información de configuración en comentarios HTML (no visible en la página)
    echo "<!-- \n";
    echo "=== INFORMACIÓN DE CONFIGURACIÓN (DEBUG) ===\n";
    echo "Servidor BD: " . DB_SERVER . "\n";
    echo "Usuario BD: " . DB_USER . "\n";
    echo "Base de datos: " . DB_NAME . "\n";
    echo "Zona horaria: " . $timezone . "\n";
    echo "Charset: utf8mb4\n";
    echo "Entorno: " . env('ENVIRONMENT', 'development') . "\n";
    echo "Conexión: " . ($con ? "EXITOSA ✓" : "FALLIDA ✗") . "\n";
    echo "============================================\n";
    echo "-->\n";
}
*/
