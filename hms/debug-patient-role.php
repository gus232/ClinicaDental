<?php
session_start();
error_reporting(E_ALL);
include('include/config.php');

echo "<h2>🔍 Debug de Roles y Permisos del Paciente</h2>";

if (!isset($_SESSION['id'])) {
    echo "<p style='color:red'>❌ No hay sesión activa. Por favor inicia sesión primero.</p>";
    echo "<a href='login.php'>Ir a Login</a>";
    exit();
}

$user_id = $_SESSION['id'];

echo "<h3>Información de Sesión:</h3>";
echo "<ul>";
echo "<li><strong>User ID:</strong> " . $user_id . "</li>";
echo "<li><strong>Login:</strong> " . ($_SESSION['login'] ?? 'No definido') . "</li>";
echo "<li><strong>Full Name:</strong> " . ($_SESSION['full_name'] ?? 'No definido') . "</li>";
echo "</ul>";

// Verificar roles del usuario
echo "<h3>Roles del Usuario:</h3>";
$roles_query = mysqli_query($con, "
    SELECT r.role_name 
    FROM user_roles ur
    JOIN roles r ON ur.role_id = r.id
    WHERE ur.user_id = '$user_id'
");

if (mysqli_num_rows($roles_query) > 0) {
    echo "<ul>";
    while($role = mysqli_fetch_array($roles_query)) {
        echo "<li>✅ <strong>" . $role['role_name'] . "</strong></li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ Este usuario NO tiene roles asignados</p>";
}

// Probar función hasRole()
echo "<h3>Prueba de hasRole():</h3>";
echo "<ul>";
echo "<li>hasRole('patient'): " . (hasRole('patient') ? '<span style="color:green">✅ TRUE</span>' : '<span style="color:red">❌ FALSE</span>') . "</li>";
echo "<li>hasRole('doctor'): " . (hasRole('doctor') ? '<span style="color:green">✅ TRUE</span>' : '<span style="color:red">❌ FALSE</span>') . "</li>";
echo "<li>hasRole('admin'): " . (hasRole('admin') ? '<span style="color:green">✅ TRUE</span>' : '<span style="color:red">❌ FALSE</span>') . "</li>";
echo "</ul>";

// Verificar permisos
echo "<h3>Permisos del Usuario:</h3>";
$permissions = getUserPermissions($user_id);
if (!empty($permissions)) {
    echo "<ul>";
    foreach($permissions as $perm) {
        echo "<li>" . $perm . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:orange'>⚠️ No se encontraron permisos específicos</p>";
}

// Verificar tabla patients
echo "<h3>Registro en tabla 'patients':</h3>";
$patient_query = mysqli_query($con, "SELECT * FROM patients WHERE user_id = '$user_id'");
if (mysqli_num_rows($patient_query) > 0) {
    $patient = mysqli_fetch_array($patient_query);
    echo "<p>✅ Usuario registrado en tabla patients</p>";
    echo "<ul>";
    echo "<li><strong>Phone:</strong> " . ($patient['phone'] ?? 'N/A') . "</li>";
    echo "<li><strong>Gender:</strong> " . ($patient['gender'] ?? 'N/A') . "</li>";
    echo "<li><strong>Blood Type:</strong> " . ($patient['blood_type'] ?? 'N/A') . "</li>";
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ Usuario NO registrado en tabla patients</p>";
}

// Verificar historial médico
echo "<h3>Historial Médico:</h3>";
$history_query = mysqli_query($con, "
    SELECT COUNT(*) as total 
    FROM dental_medical_records 
    WHERE patient_id = '$user_id'
");
$history = mysqli_fetch_array($history_query);
echo "<p>Total de registros médicos: <strong>" . $history['total'] . "</strong></p>";

echo "<hr>";
echo "<h3>Acciones:</h3>";
echo "<a href='my-medical-history.php' style='padding:10px 20px; background:#2196F3; color:white; text-decoration:none; border-radius:5px;'>Ir a Mi Historial Médico</a> ";
echo "<a href='dashboard1.php' style='padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>Ir al Dashboard</a>";
?>
