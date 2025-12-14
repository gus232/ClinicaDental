<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('include/config.php');

echo "<h2>Estructura de dental_medical_records</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>#</th><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Tipo bind_param</th></tr>";

$result = mysqli_query($con, 'DESCRIBE dental_medical_records');
$count = 1;
while($row = mysqli_fetch_assoc($result)) {
    // Determinar el tipo para bind_param
    $type = $row['Type'];
    $bind_type = 's'; // default string
    
    if(strpos($type, 'int') !== false) {
        $bind_type = 'i';
    } elseif(strpos($type, 'decimal') !== false || strpos($type, 'float') !== false || strpos($type, 'double') !== false) {
        $bind_type = 'd';
    }
    
    echo "<tr>";
    echo "<td>$count</td>";
    echo "<td><strong>" . $row['Field'] . "</strong></td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td style='color:blue; font-weight:bold'>$bind_type</td>";
    echo "</tr>";
    $count++;
}
echo "</table>";

// Contar total
$total = $count - 1;
echo "<p><strong>Total de columnas: $total</strong></p>";
echo "<p>La columna 'id' y timestamps se auto-generan, así que INSERT necesita: <strong>" . ($total - 3) . " parámetros</strong> (sin id, created_at, updated_at)</p>";
?>
