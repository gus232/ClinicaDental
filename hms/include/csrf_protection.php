<?php
/**
 * CSRF Protection Functions
 * Funciones para generar y validar tokens CSRF
 * OWASP ZAP - Corrección de vulnerabilidades Anti-CSRF
 */

/**
 * Generar token CSRF y almacenarlo en sesión
 * @return string Token CSRF generado
 */
function generateCSRFToken() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Obtener token CSRF actual de la sesión
 * @return string|null Token CSRF o null si no existe
 */
function getCSRFToken() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    return $_SESSION['csrf_token'] ?? null;
}

/**
 * Validar token CSRF enviado en formulario
 * @param string $token Token a validar
 * @return bool True si es válido, False si no
 */
function validateCSRFToken($token) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }

    // Usar hash_equals para prevenir timing attacks
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generar campo oculto HTML con token CSRF
 * @return string HTML del campo oculto
 */
function getCSRFField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Verificar token CSRF de solicitud actual
 * Termina el script si la validación falla
 * @param string $error_message Mensaje de error personalizado (opcional)
 */
function requireCSRFToken($error_message = 'Token CSRF inválido o expirado') {
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';

    if (!validateCSRFToken($token)) {
        http_response_code(403);
        die($error_message);
    }
}
?>
