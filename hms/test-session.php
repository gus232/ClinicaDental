<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Test de Sesión</title></head><body>";
echo "<h2>🔍 Diagnóstico de Sesión Actual</h2>";

// Mostrar toda la información de sesión
echo "<h3>Variables de Sesión:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Intentar conectar a BD
include('include/config.php');

if ($con) {
    echo "<p style='color:green'>✅ Conexión a BD exitosa</p>";
    
    if (isset($_SESSION['id'])) {
        $user_id = $_SESSION['id'];
        echo "<h3>Información del Usuario (ID: $user_id):</h3>";
        
        // Verificar usuario
        $user_query = mysqli_query($con, "SELECT * FROM users WHERE id = '$user_id'");
        if ($user_query && mysqli_num_rows($user_query) > 0) {
            $user = mysqli_fetch_array($user_query);
            echo "<p>✅ Usuario encontrado: " . $user['full_name'] . "</p>";
            echo "<p>Email: " . $user['email'] . "</p>";
        } else {
            echo "<p style='color:red'>❌ Usuario no encontrado en BD</p>";
        }
        
        // Verificar roles
        echo "<h3>Roles del Usuario:</h3>";
        $roles_query = mysqli_query($con, "
            SELECT r.role_name 
            FROM user_roles ur
            JOIN roles r ON ur.role_id = r.id
            WHERE ur.user_id = '$user_id'
        ");
        
        if ($roles_query && mysqli_num_rows($roles_query) > 0) {
            echo "<ul>";
            while ($role = mysqli_fetch_array($roles_query)) {
                echo "<li>✅ " . $role['role_name'] . "</li>";
            }
            echo "</ul>";
            
            // Verificar específicamente rol patient
            mysqli_data_seek($roles_query, 0);
            $is_patient = false;
            while ($role = mysqli_fetch_array($roles_query)) {
                if ($role['role_name'] == 'patient') {
                    $is_patient = true;
                    break;
                }
            }
            
            if ($is_patient) {
                echo "<p style='color:green; font-size:18px; font-weight:bold'>✅ El usuario ES un paciente</p>";
                echo "<a href='my-medical-history.php' style='padding:10px 20px; background:#2196F3; color:white; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>Ir a Mi Historial Médico</a>";
            } else {
                echo "<p style='color:red; font-size:18px; font-weight:bold'>❌ El usuario NO es un paciente</p>";
            }
        } else {
            echo "<p style='color:red'>❌ No se encontraron roles para este usuario</p>";
            echo "<p>Query de verificación:</p>";
            echo "<code>SELECT r.role_name FROM user_roles ur JOIN roles r ON ur.role_id = r.id WHERE ur.user_id = '$user_id'</code>";
        }
        
    } else {
        echo "<p style='color:red'>❌ No hay ID de usuario en la sesión</p>";
    }
    
} else {
    echo "<p style='color:red'>❌ Error de conexión a BD</p>";
}

echo "<hr>";
echo "<a href='dashboard1.php' style='padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>Dashboard Paciente</a> ";
echo "<a href='doctor/doctor-dashboard.php' style='padding:10px 20px; background:#FF9800; color:white; text-decoration:none; border-radius:5px;'>Dashboard Doctor</a>";

echo "</body></html>";
?>
