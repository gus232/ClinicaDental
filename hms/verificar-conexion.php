<?php
/**
 * ============================================================================
 * SCRIPT DE VERIFICACIÓN DE CONEXIÓN A BASE DE DATOS
 * ============================================================================
 * Este script verifica que la configuración de base de datos esté correcta
 * Acceso: http://localhost/ClinicaDental/hms/verificar-conexion.php
 * ============================================================================
 */

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Verificación de Conexión - HMS</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 20px;
            margin: 0;
        }
        .container { 
            max-width: 800px; 
            margin: 40px auto; 
            background: rgba(255,255,255,0.95);
            padding: 40px; 
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            color: #333;
        }
        h1 { 
            color: #667eea; 
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
        }
        .success { 
            color: #28a745; 
            background: #d4edda;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #28a745;
            margin: 15px 0;
        }
        .error { 
            color: #dc3545; 
            background: #f8d7da;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #dc3545;
            margin: 15px 0;
        }
        .info { 
            color: #0066cc; 
            background: #cce5ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #0066cc;
            margin: 15px 0;
        }
        .warning { 
            color: #856404; 
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid #ffc107;
            margin: 15px 0;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0;
            background: white;
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd;
        }
        th { 
            background: #667eea; 
            color: white;
            font-weight: 600;
        }
        tr:hover { 
            background: #f5f5f5; 
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 600;
        }
        .badge-success { background: #28a745; color: white; }
        .badge-error { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 10px 5px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        code {
            background: #e9ecef;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            color: #d63384;
        }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1>🔍 Verificación de Conexión - HMS</h1>";

// PASO 1: Verificar archivo .env
echo "<div class='section'>";
echo "<h2>📄 PASO 1: Archivo .env</h2>";

$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
    echo "<div class='success'><strong>✓ Archivo .env encontrado</strong><br>";
    echo "Ruta: <code>" . realpath($env_path) . "</code></div>";
} else {
    echo "<div class='error'><strong>✗ Archivo .env NO encontrado</strong><br>";
    echo "Buscado en: <code>$env_path</code><br>";
    echo "Copia <code>.env.example</code> a <code>.env</code> y configura tus credenciales</div>";
    die("</div></div></body></html>");
}
echo "</div>";

// PASO 2: Cargar configuración
echo "<div class='section'>";
echo "<h2>⚙️ PASO 2: Cargando Configuración</h2>";

try {
    require_once __DIR__ . '/include/config.php';
    echo "<div class='success'><strong>✓ Configuración cargada exitosamente</strong></div>";
} catch (Exception $e) {
    echo "<div class='error'><strong>✗ Error al cargar configuración:</strong><br>";
    echo htmlspecialchars($e->getMessage()) . "</div>";
    die("</div></div></body></html>");
}
echo "</div>";

// PASO 3: Verificar variables
echo "<div class='section'>";
echo "<h2>📊 PASO 3: Variables de Configuración</h2>";

echo "<table>";
echo "<tr><th>Variable</th><th>Valor</th><th>Estado</th></tr>";

$config_vars = [
    ['DB_SERVER', DB_SERVER],
    ['DB_USER', DB_USER],
    ['DB_PASS', DB_PASS === '' ? '(vacío)' : '******'],
    ['DB_NAME', DB_NAME],
];

foreach ($config_vars as $var) {
    $status = !empty($var[1]) || $var[0] === 'DB_PASS' 
        ? "<span class='badge badge-success'>OK</span>" 
        : "<span class='badge badge-error'>VACÍO</span>";
    echo "<tr>";
    echo "<td><code>{$var[0]}</code></td>";
    echo "<td><strong>" . htmlspecialchars($var[1]) . "</strong></td>";
    echo "<td>$status</td>";
    echo "</tr>";
}

echo "</table>";
echo "</div>";

// PASO 4: Probar conexión
echo "<div class='section'>";
echo "<h2>🔌 PASO 4: Prueba de Conexión</h2>";

if (mysqli_connect_errno()) {
    echo "<div class='error'>";
    echo "<strong>✗ ERROR DE CONEXIÓN</strong><br>";
    echo "<strong>Código:</strong> " . mysqli_connect_errno() . "<br>";
    echo "<strong>Mensaje:</strong> " . mysqli_connect_error() . "<br><br>";
    
    echo "<strong>Posibles soluciones:</strong><br>";
    echo "<ul>";
    echo "<li>Verifica que XAMPP esté ejecutándose</li>";
    echo "<li>Verifica que MySQL esté en el puerto <strong>3307</strong> (o cambia en .env)</li>";
    echo "<li>Verifica que la base de datos <code>" . DB_NAME . "</code> exista</li>";
    echo "<li>Verifica las credenciales en el archivo <code>.env</code></li>";
    echo "</ul>";
    echo "</div>";
    die("</div></div></body></html>");
} else {
    echo "<div class='success'>";
    echo "<strong>✓ CONEXIÓN EXITOSA</strong><br>";
    echo "Conectado a: <code>" . DB_NAME . "</code> en <code>" . DB_SERVER . "</code>";
    echo "</div>";
}
echo "</div>";

// PASO 5: Verificar información del servidor
echo "<div class='section'>";
echo "<h2>🖥️ PASO 5: Información del Servidor MySQL</h2>";

$server_info = [
    ['Versión MySQL', mysqli_get_server_info($con)],
    ['Versión Protocolo', mysqli_get_proto_info($con)],
    ['Host', mysqli_get_host_info($con)],
    ['Charset', mysqli_character_set_name($con)],
];

echo "<table>";
echo "<tr><th>Parámetro</th><th>Valor</th></tr>";
foreach ($server_info as $info) {
    echo "<tr><td><strong>{$info[0]}</strong></td><td>{$info[1]}</td></tr>";
}
echo "</table>";
echo "</div>";

// PASO 6: Verificar tablas
echo "<div class='section'>";
echo "<h2>📦 PASO 6: Verificación de Tablas</h2>";

$tables_required = [
    'users', 'patients', 'doctors', 'admins', 
    'roles', 'permissions', 'role_permissions', 'user_roles',
    'appointments', 'doctorsspecilization', 'system_settings'
];

$tables_result = mysqli_query($con, "SHOW TABLES");
$tables_existing = [];

if ($tables_result) {
    while ($row = mysqli_fetch_array($tables_result)) {
        $tables_existing[] = $row[0];
    }
    
    $tables_count = count($tables_existing);
    
    echo "<div class='info'>";
    echo "<strong>Total de tablas encontradas:</strong> $tables_count";
    echo "</div>";
    
    $missing_tables = array_diff($tables_required, $tables_existing);
    
    if (empty($missing_tables)) {
        echo "<div class='success'>";
        echo "<strong>✓ Todas las tablas críticas están presentes</strong>";
        echo "</div>";
    } else {
        echo "<div class='warning'>";
        echo "<strong>⚠️ Tablas faltantes:</strong> " . implode(', ', $missing_tables);
        echo "<br>Necesitas importar <code>database/hms_v2.sql</code>";
        echo "</div>";
    }
    
    // Mostrar algunas tablas encontradas
    echo "<details>";
    echo "<summary style='cursor: pointer; padding: 10px; background: #e9ecef; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>Ver todas las tablas ($tables_count)</strong>";
    echo "</summary>";
    echo "<ul>";
    foreach ($tables_existing as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    echo "</details>";
    
} else {
    echo "<div class='error'>";
    echo "<strong>✗ Error al obtener tablas:</strong> " . mysqli_error($con);
    echo "</div>";
}
echo "</div>";

// PASO 7: Verificar datos de prueba
echo "<div class='section'>";
echo "<h2>👥 PASO 7: Usuarios de Prueba</h2>";

$users_result = mysqli_query($con, "SELECT COUNT(*) as total FROM users");
if ($users_result) {
    $users_row = mysqli_fetch_assoc($users_result);
    $users_count = $users_row['total'];
    
    if ($users_count > 0) {
        echo "<div class='success'>";
        echo "<strong>✓ Usuarios encontrados:</strong> $users_count";
        echo "</div>";
        
        // Mostrar desglose por tipo
        $types_result = mysqli_query($con, "SELECT user_type, COUNT(*) as count FROM users GROUP BY user_type");
        if ($types_result) {
            echo "<table>";
            echo "<tr><th>Tipo de Usuario</th><th>Cantidad</th></tr>";
            while ($type_row = mysqli_fetch_assoc($types_result)) {
                $type_name = $type_row['user_type'];
                $type_count = $type_row['count'];
                echo "<tr><td><strong>$type_name</strong></td><td>$type_count</td></tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<div class='warning'>";
        echo "<strong>⚠️ No hay usuarios en la base de datos</strong><br>";
        echo "La base de datos está vacía. Asegúrate de haber importado <code>database/hms_v2.sql</code>";
        echo "</div>";
    }
} else {
    echo "<div class='error'>";
    echo "<strong>✗ Error al verificar usuarios:</strong> " . mysqli_error($con);
    echo "</div>";
}
echo "</div>";

// PASO 8: Verificar Stored Procedures
echo "<div class='section'>";
echo "<h2>⚙️ PASO 8: Stored Procedures (RBAC)</h2>";

$sp_result = mysqli_query($con, "SHOW PROCEDURE STATUS WHERE Db = '" . DB_NAME . "'");
if ($sp_result) {
    $sp_count = mysqli_num_rows($sp_result);
    
    if ($sp_count >= 6) {
        echo "<div class='success'>";
        echo "<strong>✓ Stored Procedures instalados:</strong> $sp_count";
        echo "</div>";
    } else if ($sp_count > 0) {
        echo "<div class='warning'>";
        echo "<strong>⚠️ Stored Procedures encontrados:</strong> $sp_count (se esperan 6+)<br>";
        echo "Ejecuta: <code>database/instalar-sp.php</code>";
        echo "</div>";
    } else {
        echo "<div class='error'>";
        echo "<strong>✗ No hay Stored Procedures instalados</strong><br>";
        echo "Ejecuta: <a href='../../database/instalar-sp.php'>database/instalar-sp.php</a>";
        echo "</div>";
    }
} else {
    echo "<div class='warning'>";
    echo "<strong>⚠️ No se pudo verificar los Stored Procedures</strong>";
    echo "</div>";
}
echo "</div>";

// RESUMEN FINAL
echo "<div class='section' style='text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;'>";
echo "<h2>✅ VERIFICACIÓN COMPLETADA</h2>";
echo "<p style='font-size: 1.2em;'>El sistema está configurado y listo para usar</p>";
echo "<a href='login.php' class='btn'>🚀 Ir al Login</a>";
echo "<a href='admin/dashboard.php' class='btn'>🏠 Dashboard Admin</a>";
echo "</div>";

// Información adicional
echo "<div class='info' style='margin-top: 30px;'>";
echo "<strong>📚 Documentación:</strong><br>";
echo "<ul>";
echo "<li><code>README.md</code> - Documentación completa del proyecto</li>";
echo "<li><code>SETUP_DESARROLLO.md</code> - Guía de instalación paso a paso</li>";
echo "<li><code>docs/</code> - Documentación técnica detallada</li>";
echo "</ul>";
echo "</div>";

mysqli_close($con);

echo "</div></body></html>";
?>
