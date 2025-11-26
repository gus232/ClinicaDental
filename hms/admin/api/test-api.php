<?php
/**
 * Archivo de prueba para diagnosticar problemas con las APIs
 */

session_start();
header('Content-Type: application/json');

$diagnostics = [];

// 1. Verificar sesión
$diagnostics['session_active'] = isset($_SESSION['id']);
$diagnostics['session_id'] = $_SESSION['id'] ?? 'No session';

// 2. Verificar includes
try {
    include('../../include/config.php');
    $diagnostics['config_loaded'] = true;
    $diagnostics['db_connection'] = isset($con) && $con !== null;
} catch (Exception $e) {
    $diagnostics['config_loaded'] = false;
    $diagnostics['config_error'] = $e->getMessage();
}

// 3. Verificar rbac-functions
$diagnostics['hasPermission_exists'] = function_exists('hasPermission');
$diagnostics['generateCorporateEmail_exists'] = function_exists('generateCorporateEmail');

// 4. Verificar permisos
if (function_exists('hasPermission')) {
    $diagnostics['has_view_users'] = hasPermission('view_users');
    $diagnostics['has_create_user'] = hasPermission('create_user');
}

// 5. Verificar UserManagement
try {
    include('../../include/UserManagement.php');
    $diagnostics['UserManagement_loaded'] = true;

    if (isset($con)) {
        $userManager = new UserManagement($con, $_SESSION['id'] ?? 0);
        $diagnostics['UserManagement_instantiated'] = true;
    }
} catch (Exception $e) {
    $diagnostics['UserManagement_loaded'] = false;
    $diagnostics['UserManagement_error'] = $e->getMessage();
}

// 6. Test generateCorporateEmail
if (function_exists('generateCorporateEmail')) {
    try {
        $test_email = generateCorporateEmail('Antonio', 'Dona');
        $diagnostics['generateCorporateEmail_test'] = $test_email;
    } catch (Exception $e) {
        $diagnostics['generateCorporateEmail_error'] = $e->getMessage();
    }
}

echo json_encode($diagnostics, JSON_PRETTY_PRINT);
?>
