<?php
/**
 * Security Headers Configuration
 * Implementa headers de seguridad para proteger contra vulnerabilidades comunes
 * OWASP ZAP - Correcciones de vulnerabilidades detectadas
 */

// Content Security Policy - Previene XSS y otros ataques de inyección
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:;");

// X-Frame-Options - Previene Clickjacking
header("X-Frame-Options: SAMEORIGIN");

// X-Content-Type-Options - Previene MIME-type sniffing
header("X-Content-Type-Options: nosniff");

// X-XSS-Protection - Activa filtro XSS del navegador (legacy, pero útil para navegadores viejos)
header("X-XSS-Protection: 1; mode=block");

// Referrer-Policy - Controla información de referrer
header("Referrer-Policy: strict-origin-when-cross-origin");

// Permissions-Policy - Controla APIs del navegador
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");

// Ocultar información del servidor
header_remove('X-Powered-By');

// Prevenir cache de páginas sensibles (opcional, comentar si no se necesita)
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");
// header("Expires: 0");
?>
