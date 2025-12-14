<?php
include('include/config.php');

echo "=== TABLAS DE PACIENTES ===\n";
$result = mysqli_query($con, "SHOW TABLES LIKE '%patient%'");
while($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}

echo "\n=== ESTRUCTURA DE patients ===\n";
$result = mysqli_query($con, "DESCRIBE patients");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Tabla 'patients' no existe\n";
}

echo "\n=== ESTRUCTURA DE tblpatient (si existe) ===\n";
$result = mysqli_query($con, "DESCRIBE tblpatient");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Tabla 'tblpatient' no existe\n";
}
?>
