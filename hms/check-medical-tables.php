<?php
include('include/config.php');

echo "=== TABLAS RELACIONADAS CON HISTORIAL MÉDICO ===\n";
$result = mysqli_query($con, "SHOW TABLES LIKE '%medical%'");
if($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_array($result)) {
        echo $row[0] . "\n";
    }
} else {
    echo "No se encontraron tablas con 'medical'\n";
}

echo "\n=== TABLAS RELACIONADAS CON HISTORY ===\n";
$result = mysqli_query($con, "SHOW TABLES LIKE '%history%'");
if($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_array($result)) {
        echo $row[0] . "\n";
    }
} else {
    echo "No se encontraron tablas con 'history'\n";
}

echo "\n=== TODAS LAS TABLAS ===\n";
$result = mysqli_query($con, "SHOW TABLES");
while($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}

echo "\n=== ESTRUCTURA DE tblmedicalhistory ===\n";
$result = mysqli_query($con, "DESCRIBE tblmedicalhistory");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
}
?>
