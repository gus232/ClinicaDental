<?php
/**
 * Configuración Segura de Sesiones
 * Este archivo debe incluirse ANTES de session_start() en todos los archivos
 * OWASP ZAP - Corrección de vulnerabilidades de cookies
 */

// Configurar parámetros de cookies de sesión antes de session_start()
session_set_cookie_params([
    'lifetime' => 0,              // Cookie de sesión (expira al cerrar navegador)
    'path' => '/',                // Disponible en todo el sitio
    'domain' => '',               // Dominio actual
    'secure' => false,            // Cambiar a true si se usa HTTPS
    'httponly' => true,           // No accesible desde JavaScript (previene XSS)
    'samesite' => 'Strict'        // Previene CSRF (Strict o Lax)
]);

// Configurar nombre de sesión personalizado (opcional, mayor seguridad)
session_name('HMS_SESSION');

// Regenerar ID de sesión periódicamente (previene session fixation)
if (session_status() === PHP_SESSION_ACTIVE) {
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 1800) {
        // Regenerar cada 30 minutos
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}
?>
