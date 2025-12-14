<?php
include('include/config.php');

echo "=== TABLAS DE DOCTORES ===\n";
$result = mysqli_query($con, "SHOW TABLES LIKE '%doctor%'");
while($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}

echo "\n=== ESTRUCTURA DE doctors ===\n";
$result = mysqli_query($con, "DESCRIBE doctors");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Tabla 'doctors' no existe\n";
}

echo "\n=== CANTIDAD DE DOCTORES ===\n";
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM doctors");
if($result) {
    $row = mysqli_fetch_assoc($result);
    echo "Total doctores: " . $row['total'] . "\n";
}

echo "\n=== DOCTORES REGISTRADOS ===\n";
// Primero verificar qué columnas tiene la tabla doctors
$result = mysqli_query($con, "SELECT d.*, u.full_name FROM doctors d INNER JOIN users u ON d.user_id = u.id WHERE d.status = 'active' LIMIT 10");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "ID: {$row['id']} - {$row['full_name']} - Especialización ID: {$row['specialization_id']} - Tarifa: {$row['consultation_fee']}\n";
    }
} else {
    echo "Error: " . mysqli_error($con) . "\n";
}

echo "\n=== ESPECIALIZACIONES ===\n";
$result = mysqli_query($con, "SHOW TABLES LIKE 'specializations'");
if(mysqli_num_rows($result) > 0) {
    $result2 = mysqli_query($con, "SELECT * FROM specializations WHERE status = 'active'");
    while($row = mysqli_fetch_assoc($result2)) {
        echo "ID: {$row['id']} - {$row['name']}\n";
    }
} else {
    echo "Tabla 'specializations' no existe\n";
    // Intentar con la tabla antigua
    $result = mysqli_query($con, "SHOW TABLES LIKE 'doctorspecilization'");
    if(mysqli_num_rows($result) > 0) {
        echo "Usando tabla antigua 'doctorspecilization'\n";
        $result2 = mysqli_query($con, "SELECT * FROM doctorspecilization");
        while($row = mysqli_fetch_assoc($result2)) {
            echo "ID: {$row['id']} - {$row['specilization']}\n";
        }
    }
}
?>
