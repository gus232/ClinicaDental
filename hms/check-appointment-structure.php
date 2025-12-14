<?php
include('include/config.php');

echo "=== ESTRUCTURA DE LA TABLA APPOINTMENT ===\n";
$result = mysqli_query($con, 'DESCRIBE appointment');
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}

echo "\n=== VALORES ACTUALES DE ESTADOS ===\n";
$result = mysqli_query($con, "SELECT DISTINCT userStatus, doctorStatus FROM appointment");
while($row = mysqli_fetch_assoc($result)) {
    echo "userStatus: {$row['userStatus']}, doctorStatus: {$row['doctorStatus']}\n";
}
?>
