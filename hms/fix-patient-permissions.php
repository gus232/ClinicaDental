<?php
/**
 * Script para verificar y asignar permisos correctos al rol de paciente
 */
session_start();
include('include/config.php');

echo "<h1>Verificación y Corrección de Permisos</h1>";
echo "<hr>";

// 1. Verificar el rol de paciente
echo "<h2>1. Verificar Rol 'patient'</h2>";
$role_check = mysqli_query($con, "SELECT * FROM roles WHERE role_name = 'patient'");
if ($role_check && mysqli_num_rows($role_check) > 0) {
    $role = mysqli_fetch_assoc($role_check);
    echo "✅ Rol 'patient' existe - ID: {$role['id']}<br>";
    $patient_role_id = $role['id'];
} else {
    echo "❌ Rol 'patient' NO existe<br>";
    exit;
}

echo "<hr>";

// 2. Verificar permisos existentes
echo "<h2>2. Permisos del Sistema</h2>";
$permissions = ['create_appointment', 'view_own_appointments', 'cancel_own_appointment', 'view_own_profile', 'edit_own_profile'];
$permission_ids = [];

foreach ($permissions as $perm) {
    $check = mysqli_query($con, "SELECT * FROM permissions WHERE permission_name = '$perm'");
    if ($check && mysqli_num_rows($check) > 0) {
        $p = mysqli_fetch_assoc($check);
        echo "✅ Permiso '$perm' existe - ID: {$p['id']}<br>";
        $permission_ids[$perm] = $p['id'];
    } else {
        echo "❌ Permiso '$perm' NO existe<br>";
    }
}

echo "<hr>";

// 3. Verificar asignación de permisos al rol
echo "<h2>3. Permisos Asignados al Rol 'patient'</h2>";
$assigned = mysqli_query($con, "
    SELECT p.permission_name, rp.id 
    FROM role_permissions rp 
    INNER JOIN permissions p ON rp.permission_id = p.id 
    WHERE rp.role_id = $patient_role_id
");

$assigned_perms = [];
if ($assigned && mysqli_num_rows($assigned) > 0) {
    while ($row = mysqli_fetch_assoc($assigned)) {
        echo "✅ {$row['permission_name']}<br>";
        $assigned_perms[] = $row['permission_name'];
    }
} else {
    echo "❌ No hay permisos asignados<br>";
}

echo "<hr>";

// 4. Asignar permisos faltantes
echo "<h2>4. Asignar Permisos Faltantes</h2>";
$missing = array_diff($permissions, $assigned_perms);

if (count($missing) > 0) {
    foreach ($missing as $perm) {
        if (isset($permission_ids[$perm])) {
            $perm_id = $permission_ids[$perm];
            $insert = mysqli_query($con, "INSERT INTO role_permissions (role_id, permission_id) VALUES ($patient_role_id, $perm_id)");
            if ($insert) {
                echo "✅ Permiso '$perm' asignado correctamente<br>";
            } else {
                echo "❌ Error asignando '$perm': " . mysqli_error($con) . "<br>";
            }
        }
    }
} else {
    echo "✅ Todos los permisos ya están asignados<br>";
}

echo "<hr>";

// 5. Verificar usuario actual
if (isset($_SESSION['id'])) {
    echo "<h2>5. Usuario Actual</h2>";
    $user_id = $_SESSION['id'];
    echo "User ID: $user_id<br>";
    echo "Email: {$_SESSION['login']}<br>";
    
    // Verificar roles del usuario
    $user_roles = mysqli_query($con, "
        SELECT r.role_name 
        FROM user_roles ur 
        INNER JOIN roles r ON ur.role_id = r.id 
        WHERE ur.user_id = $user_id AND ur.is_active = 1
    ");
    
    echo "Roles: ";
    if ($user_roles && mysqli_num_rows($user_roles) > 0) {
        while ($row = mysqli_fetch_assoc($user_roles)) {
            echo $row['role_name'] . " ";
        }
    } else {
        echo "❌ Sin roles asignados";
    }
    echo "<br>";
    
    // Probar permisos
    echo "<br><strong>Prueba de Permisos:</strong><br>";
    include('include/rbac-functions.php');
    
    $test_perms = ['create_appointment', 'view_own_appointments'];
    foreach ($test_perms as $perm) {
        $has = hasPermission($perm);
        echo ($has ? "✅" : "❌") . " hasPermission('$perm'): " . ($has ? "true" : "false") . "<br>";
    }
}

echo "<hr>";
echo "<h3>✅ Verificación Completada</h3>";
echo "<p><a href='dashboard1.php'>← Volver al Dashboard</a></p>";
?>
