<?php
/**
 * Script para agregar columna de estado a la tabla appointment
 * Estados: pending, confirmed, in_progress, completed, cancelled_by_patient, cancelled_by_doctor
 */
include('include/config.php');

echo "<h1>Actualización de Tabla de Citas</h1>";
echo "<hr>";

// 1. Verificar si ya existe la columna status
echo "<h2>1. Verificar columna 'status'</h2>";
$check = mysqli_query($con, "SHOW COLUMNS FROM appointment LIKE 'status'");
if (mysqli_num_rows($check) > 0) {
    echo "✅ La columna 'status' ya existe<br>";
} else {
    echo "❌ La columna 'status' NO existe. Agregándola...<br>";
    
    // Agregar columna status
    $alter = "ALTER TABLE appointment ADD COLUMN status ENUM(
        'pending',
        'confirmed', 
        'in_progress',
        'completed',
        'cancelled_by_patient',
        'cancelled_by_doctor',
        'no_show'
    ) DEFAULT 'pending' AFTER doctorStatus";
    
    if (mysqli_query($con, $alter)) {
        echo "✅ Columna 'status' agregada exitosamente<br>";
    } else {
        echo "❌ Error al agregar columna: " . mysqli_error($con) . "<br>";
        exit;
    }
}

echo "<hr>";

// 2. Migrar datos existentes
echo "<h2>2. Migrar datos existentes</h2>";
$update = "UPDATE appointment SET 
    status = CASE
        WHEN userStatus = 0 THEN 'cancelled_by_patient'
        WHEN doctorStatus = 0 THEN 'cancelled_by_doctor'
        WHEN userStatus = 1 AND doctorStatus = 1 THEN 'pending'
        ELSE 'pending'
    END
    WHERE status IS NULL OR status = 'pending'";

if (mysqli_query($con, $update)) {
    echo "✅ Datos migrados correctamente<br>";
    $affected = mysqli_affected_rows($con);
    echo "Registros actualizados: $affected<br>";
} else {
    echo "❌ Error migrando datos: " . mysqli_error($con) . "<br>";
}

echo "<hr>";

// 3. Agregar índices para mejorar rendimiento
echo "<h2>3. Agregar índices</h2>";
$indexes = [
    "ALTER TABLE appointment ADD INDEX idx_status (status)",
    "ALTER TABLE appointment ADD INDEX idx_appointment_date (appointmentDate)",
    "ALTER TABLE appointment ADD INDEX idx_doctor_id (doctorId)",
    "ALTER TABLE appointment ADD INDEX idx_user_id (userId)"
];

foreach ($indexes as $index) {
    // Verificar si el índice ya existe
    $index_name = '';
    if (strpos($index, 'idx_status') !== false) $index_name = 'idx_status';
    else if (strpos($index, 'idx_appointment_date') !== false) $index_name = 'idx_appointment_date';
    else if (strpos($index, 'idx_doctor_id') !== false) $index_name = 'idx_doctor_id';
    else if (strpos($index, 'idx_user_id') !== false) $index_name = 'idx_user_id';
    
    if ($index_name) {
        $check_index = mysqli_query($con, "SHOW INDEX FROM appointment WHERE Key_name = '$index_name'");
        if (mysqli_num_rows($check_index) == 0) {
            if (mysqli_query($con, $index)) {
                echo "✅ Índice '$index_name' agregado<br>";
            } else {
                echo "⚠️ Índice '$index_name': " . mysqli_error($con) . "<br>";
            }
        } else {
            echo "✅ Índice '$index_name' ya existe<br>";
        }
    }
}

echo "<hr>";

// 4. Mostrar resumen
echo "<h2>4. Resumen de Estados Actuales</h2>";
$summary = mysqli_query($con, "
    SELECT 
        status,
        COUNT(*) as total,
        COUNT(CASE WHEN appointmentDate >= CURDATE() THEN 1 END) as futuras,
        COUNT(CASE WHEN appointmentDate < CURDATE() THEN 1 END) as pasadas
    FROM appointment
    GROUP BY status
");

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Estado</th><th>Total</th><th>Futuras</th><th>Pasadas</th></tr>";
while ($row = mysqli_fetch_assoc($summary)) {
    echo "<tr>";
    echo "<td>{$row['status']}</td>";
    echo "<td>{$row['total']}</td>";
    echo "<td>{$row['futuras']}</td>";
    echo "<td>{$row['pasadas']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>✅ Actualización Completada</h3>";
echo "<p><a href='dashboard1.php'>← Volver al Dashboard</a></p>";
?>
