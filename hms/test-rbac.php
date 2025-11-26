<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TEST RBAC ===<br><br>";

// Cargar config
echo "1. Cargando config.php...<br>";
include('include/config.php');
echo "   ✓ Config cargado<br><br>";

// Verificar conexión
echo "2. Verificando conexión BD...<br>";
echo "   Conexión: " . (isset($con) && $con ? "✓ OK" : "✗ FAIL") . "<br><br>";

// Verificar funciones RBAC
echo "3. Verificando funciones RBAC...<br>";
echo "   hasPermission: " . (function_exists('hasPermission') ? "✓ EXISTS" : "✗ NOT FOUND") . "<br>";
echo "   hasRole: " . (function_exists('hasRole') ? "✓ EXISTS" : "✗ NOT FOUND") . "<br>";
echo "   generateCorporateEmail: " . (function_exists('generateCorporateEmail') ? "✓ EXISTS" : "✗ NOT FOUND") . "<br>";
echo "   isAdminRole: " . (function_exists('isAdminRole') ? "✓ EXISTS" : "✗ NOT FOUND") . "<br><br>";

// Verificar archivo rbac-functions.php
echo "4. Verificando archivo rbac-functions.php...<br>";
$rbac_file = __DIR__ . '/include/rbac-functions.php';
echo "   Ruta: $rbac_file<br>";
echo "   Existe: " . (file_exists($rbac_file) ? "✓ YES" : "✗ NO") . "<br>";
echo "   Tamaño: " . (file_exists($rbac_file) ? filesize($rbac_file) . " bytes" : "N/A") . "<br><br>";

// Listar archivos incluidos
echo "5. Archivos incluidos:<br>";
$included = get_included_files();
foreach ($included as $file) {
    if (strpos($file, 'rbac') !== false) {
        echo "   ✓ $file<br>";
    }
}

echo "<br>Total archivos incluidos: " . count($included) . "<br>";
?>
