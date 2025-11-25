<?php
/**
 * Cargador de Variables de Entorno
 *
 * Este archivo carga las variables del archivo .env usando la librería vlucas/phpdotenv
 * y proporciona funciones helper para acceder a ellas de forma segura.
 *
 * @package ClinicaDental
 * @version 2.5.0
 */

// Cargar el autoloader de Composer
$autoloadPath = __DIR__ . '/../../vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die('<h1>Error: Dependencias no instaladas</h1>' .
        '<p>Por favor ejecuta: <code>composer install</code> en la raíz del proyecto.</p>' .
        '<p>Ver documentación en: SETUP_DESARROLLO.md</p>');
}

require_once $autoloadPath;

// Importar la clase Dotenv
use Dotenv\Dotenv;

try {
    // Cargar archivo .env desde la raíz del proyecto
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->load();

    // Validar variables requeridas (esto lanzará excepción si faltan)
    $dotenv->required([
        'DB_SERVER',
        'DB_USER',
        'DB_NAME'
    ])->notEmpty();

} catch (Exception $e) {
    // Manejar error de forma amigable
    die('<h1>Error de Configuración</h1>' .
        '<p><strong>Mensaje:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>' .
        '<p><strong>Solución:</strong></p>' .
        '<ol>' .
        '<li>Verifica que existe el archivo <code>.env</code> en la raíz del proyecto</li>' .
        '<li>Si no existe, copia <code>.env.example</code> a <code>.env</code></li>' .
        '<li>Edita <code>.env</code> con tus credenciales de base de datos</li>' .
        '</ol>' .
        '<p>Ver documentación en: <code>SETUP_DESARROLLO.md</code></p>');
}

/**
 * Función helper para obtener variables de entorno
 *
 * @param string $key Nombre de la variable
 * @param mixed $default Valor por defecto si la variable no existe
 * @return mixed Valor de la variable o el valor por defecto
 */
if (!function_exists('env')) {
    function env($key, $default = null) {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        // Si no se encontró el valor, retornar el default
        if ($value === false || $value === null) {
            return $default;
        }

        // Convertir strings especiales a sus valores reales
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;

            case 'false':
            case '(false)':
                return false;

            case 'empty':
            case '(empty)':
                return '';

            case 'null':
            case '(null)':
                return null;
        }

        return $value;
    }
}

/**
 * Función helper para obtener una variable requerida
 * Lanza excepción si la variable no existe
 *
 * @param string $key Nombre de la variable
 * @return mixed Valor de la variable
 * @throws Exception Si la variable no existe
 */
if (!function_exists('envRequired')) {
    function envRequired($key) {
        $value = env($key);

        if ($value === null) {
            throw new Exception("Variable de entorno requerida no encontrada: $key");
        }

        return $value;
    }
}

/**
 * Función helper para verificar si estamos en modo debug
 *
 * @return bool
 */
if (!function_exists('isDebugMode')) {
    function isDebugMode() {
        return env('DEBUG_MODE', false) === true || env('DEBUG_MODE') === 'true';
    }
}

/**
 * Función helper para verificar si estamos en producción
 *
 * @return bool
 */
if (!function_exists('isProduction')) {
    function isProduction() {
        return env('ENVIRONMENT', 'development') === 'production';
    }
}

/**
 * Configurar PHP según el entorno
 */
if (isDebugMode() && !isProduction()) {
    // Modo desarrollo: mostrar todos los errores
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    // Modo producción: ocultar errores pero registrarlos
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Mensaje de éxito (solo en debug)
if (isDebugMode()) {
    // Comentar esta línea en producción si es muy verboso
    // echo "<!-- Variables de entorno cargadas correctamente -->\n";
}
