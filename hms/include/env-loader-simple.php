<?php
/**
 * Cargador Simple de Variables de Entorno (SIN Dotenv)
 * 
 * Este archivo lee el .env manualmente sin necesidad de la librería phpdotenv
 * Útil cuando composer no se puede instalar correctamente
 */

/**
 * Cargar archivo .env manualmente
 */
function loadEnvFile() {
    $envPath = __DIR__ . '/../../.env';
    
    if (!file_exists($envPath)) {
        die('<h1>Error: Archivo .env no encontrado</h1>' .
            '<p>Por favor copia <code>.env.example</code> a <code>.env</code> en la raíz del proyecto.</p>' .
            '<p>Ruta buscada: ' . realpath(__DIR__ . '/../..') . '/.env</p>');
    }
    
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Ignorar comentarios y líneas vacías
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        // Parsear línea KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remover comillas si existen
            $value = trim($value, '"\'');
            
            // Establecer en $_ENV y putenv
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Cargar el archivo .env
loadEnvFile();

/**
 * Helper function para obtener variables de entorno
 * 
 * @param string $key Nombre de la variable
 * @param mixed $default Valor por defecto
 * @return mixed
 */
if (!function_exists('env')) {
    function env($key, $default = null) {
        // Intentar obtener de $_ENV
        if (isset($_ENV[$key])) {
            $value = $_ENV[$key];
        }
        // Intentar obtener de getenv()
        elseif (getenv($key) !== false) {
            $value = getenv($key);
        }
        // Usar valor por defecto
        else {
            return $default;
        }
        
        // Convertir valores booleanos de string a bool
        if (strtolower($value) === 'true') {
            return true;
        }
        if (strtolower($value) === 'false') {
            return false;
        }
        if (strtolower($value) === 'null' || $value === '') {
            return null;
        }
        
        return $value;
    }
}

/**
 * Helper: Verificar si estamos en modo debug
 */
if (!function_exists('isDebugMode')) {
    function isDebugMode() {
        return env('DEBUG_MODE', false) === true || env('DEBUG_MODE') === 'true';
    }
}

/**
 * Helper: Verificar si estamos en producción
 */
if (!function_exists('isProduction')) {
    function isProduction() {
        return env('ENVIRONMENT', 'development') === 'production';
    }
}
