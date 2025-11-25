<?php
/**
 * Configuración de Google reCAPTCHA v2
 *
 * Este archivo carga la configuración de reCAPTCHA desde variables de entorno.
 * Las claves reales están en el archivo .env (NO versionado en Git).
 *
 * IMPORTANTE: Para obtener tus propias claves de reCAPTCHA:
 * 1. Ve a: https://www.google.com/recaptcha/admin/create
 * 2. Selecciona "reCAPTCHA v2"
 * 3. Selecciona "Casilla de verificación 'No soy un robot'"
 * 4. Agrega tu dominio (localhost para desarrollo)
 * 5. Copia las claves al archivo .env
 *
 * @package ClinicaDental
 * @version 2.5.0
 * @since 2024-11-25 - Migrado a variables de entorno
 */

// Cargar variables de entorno si no están cargadas
if (!function_exists('env')) {
    require_once __DIR__ . '/env-loader.php';
}

// ===================================
// CONFIGURACIÓN DE reCAPTCHA
// ===================================

// Activar/desactivar reCAPTCHA
define('RECAPTCHA_ENABLED', env('RECAPTCHA_ENABLED', true));

// Versión de reCAPTCHA (v2 = visible, v3 = invisible)
define('RECAPTCHA_VERSION', env('RECAPTCHA_VERSION', 'v2'));

// Clave del sitio (Site Key) - Se usa en el frontend (HTML/JavaScript)
define('RECAPTCHA_SITE_KEY', env('RECAPTCHA_SITE_KEY', ''));

// Clave secreta (Secret Key) - Se usa en el backend (PHP)
define('RECAPTCHA_SECRET_KEY', env('RECAPTCHA_SECRET_KEY', ''));

// URL de la API de verificación de Google reCAPTCHA
define('RECAPTCHA_VERIFY_URL', env('RECAPTCHA_VERIFY_URL', 'https://www.google.com/recaptcha/api/siteverify'));

// ===================================
// VALIDACIÓN DE CONFIGURACIÓN
// ===================================

// Verificar que las claves estén configuradas si reCAPTCHA está activado
if (RECAPTCHA_ENABLED && (empty(RECAPTCHA_SITE_KEY) || empty(RECAPTCHA_SECRET_KEY))) {
    if (isDebugMode()) {
        error_log('ADVERTENCIA: reCAPTCHA está activado pero las claves no están configuradas en .env');
        echo "<!-- ADVERTENCIA: Configura RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY en tu archivo .env -->\n";
    }
}

// ===================================
// INFORMACIÓN DE DEBUG (Solo Desarrollo)
// ===================================

if (isDebugMode()) {
    echo "<!-- \n";
    echo "=== CONFIGURACIÓN DE reCAPTCHA (DEBUG) ===\n";
    echo "Estado: " . (RECAPTCHA_ENABLED ? "ACTIVADO ✓" : "DESACTIVADO ✗") . "\n";
    echo "Versión: " . RECAPTCHA_VERSION . "\n";
    echo "Site Key configurada: " . (!empty(RECAPTCHA_SITE_KEY) ? "SÍ ✓" : "NO ✗") . "\n";
    echo "Secret Key configurada: " . (!empty(RECAPTCHA_SECRET_KEY) ? "SÍ ✓" : "NO ✗") . "\n";
    echo "==========================================\n";
    echo "-->\n";
}
