<?php
/**
 * Script de diagnóstico para verificar configuración y detectar errores
 */

// Activar todos los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "<h1>Diagnóstico del Sistema</h1>";
echo "<hr>";

// 1. Verificar sesión
echo "<h2>1. Estado de la Sesión</h2>";
if (isset($_SESSION['id'])) {
    echo "✅ Sesión activa<br>";
    echo "User ID: " . $_SESSION['id'] . "<br>";
    echo "Email: " . $_SESSION['login'] . "<br>";
    echo "Tipo de usuario: " . ($_SESSION['user_type'] ?? 'No definido') . "<br>";
} else {
    echo "❌ No hay sesión activa<br>";
}

echo "<hr>";

// 2. Verificar archivo de configuración
echo "<h2>2. Configuración de Base de Datos</h2>";
try {
    include('include/config.php');
    echo "✅ config.php cargado correctamente<br>";
    
    if (isset($con) && $con) {
        echo "✅ Conexión a BD establecida<br>";
        echo "Base de datos: " . DB_NAME . "<br>";
        echo "Servidor: " . DB_SERVER . "<br>";
    } else {
        echo "❌ Error en conexión a BD<br>";
    }
} catch (Exception $e) {
    echo "❌ Error cargando config.php: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// 3. Verificar funciones RBAC
echo "<h2>3. Funciones RBAC</h2>";
if (function_exists('hasRole')) {
    echo "✅ hasRole() existe<br>";
} else {
    echo "❌ hasRole() NO existe<br>";
}

if (function_exists('hasPermission')) {
    echo "✅ hasPermission() existe<br>";
} else {
    echo "❌ hasPermission() NO existe<br>";
}

if (function_exists('isAdminRole')) {
    echo "✅ isAdminRole() existe<br>";
} else {
    echo "❌ isAdminRole() NO existe<br>";
}

if (class_exists('RBAC')) {
    echo "✅ Clase RBAC existe<br>";
} else {
    echo "❌ Clase RBAC NO existe<br>";
}

echo "<hr>";

// 4. Verificar tablas necesarias
echo "<h2>4. Tablas de Base de Datos</h2>";
if (isset($con) && $con) {
    $tables = ['users', 'roles', 'user_roles', 'permissions', 'role_permissions'];
    
    foreach ($tables as $table) {
        $result = mysqli_query($con, "SHOW TABLES LIKE '$table'");
        if (mysqli_num_rows($result) > 0) {
            echo "✅ Tabla '$table' existe<br>";
        } else {
            echo "❌ Tabla '$table' NO existe<br>";
        }
    }
}

echo "<hr>";

// 5. Si hay sesión, probar funciones RBAC
if (isset($_SESSION['id']) && $con) {
    echo "<h2>5. Pruebas de Funciones RBAC con Usuario Actual</h2>";
    
    try {
        // Probar hasRole
        $isDoctor = hasRole('doctor');
        echo "hasRole('doctor'): " . ($isDoctor ? "✅ Sí" : "❌ No") . "<br>";
        
        $isPatient = hasRole('patient');
        echo "hasRole('patient'): " . ($isPatient ? "✅ Sí" : "❌ No") . "<br>";
        
        $isAdmin = isAdminRole();
        echo "isAdminRole(): " . ($isAdmin ? "✅ Sí" : "❌ No") . "<br>";
        
        // Probar hasPermission
        $canView = hasPermission('view_own_appointments');
        echo "hasPermission('view_own_appointments'): " . ($canView ? "✅ Sí" : "❌ No") . "<br>";
        
    } catch (Exception $e) {
        echo "❌ Error ejecutando funciones RBAC: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h2>6. Rutas de Archivos</h2>";
echo "Archivo actual: " . __FILE__ . "<br>";
echo "Directorio actual: " . __DIR__ . "<br>";
echo "include/config.php existe: " . (file_exists(__DIR__ . '/include/config.php') ? "✅ Sí" : "❌ No") . "<br>";
echo "include/rbac-functions.php existe: " . (file_exists(__DIR__ . '/include/rbac-functions.php') ? "✅ Sí" : "❌ No") . "<br>";
echo "include/sidebar.php existe: " . (file_exists(__DIR__ . '/include/sidebar.php') ? "✅ Sí" : "❌ No") . "<br>";

echo "<hr>";
echo "<p><strong>Diagnóstico completado</strong></p>";
?>
