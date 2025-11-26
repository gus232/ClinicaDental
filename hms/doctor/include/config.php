<?php
/**
 * Archivo de Configuración para Módulo Doctor
 *
 * Este archivo simplemente redirige al archivo de configuración principal.
 * No duplicamos configuración para mantener el principio DRY (Don't Repeat Yourself).
 *
 * @package ClinicaDental
 * @version 2.5.0
 * @since 2024-11-25 - Centralizado a un solo config.php
 */

// Incluir el archivo de configuración principal
require_once __DIR__ . '/../../include/config.php';

// Incluir funciones RBAC (necesarias para permisos y sidebar)
require_once __DIR__ . '/../../include/rbac-functions.php';

// Nota: Todas las variables (DB_SERVER, DB_USER, DB_PASS, DB_NAME, $con)
// y funciones RBAC (hasPermission, hasRole, etc.) ya están disponibles.
