<?php
// Script para contar y verificar bind_param

$columns = [
    'patient_id',          // 1-i
    'doctor_id',           // 2-i
    'appointment_id',      // 3-i
    'blood_pressure',      // 4-s
    'heart_rate',          // 5-i
    'temperature',         // 6-d
    'weight',              // 7-d
    'height',              // 8-d
    'chief_complaint',     // 9-s
    'diagnosis',           // 10-s
    'treatment_performed', // 11-s
    'teeth_treated',       // 12-s
    'dental_procedure',    // 13-s
    'cavities_found',      // 14-i
    'missing_teeth',       // 15-s
    'dental_conditions',   // 16-s
    'prescription',        // 17-s
    'medications_prescribed', // 18-s
    'dosage_instructions',    // 19-s
    'recommendations',        // 20-s
    'lab_tests_ordered',      // 21-s
    'xrays_taken',           // 22-s
    'next_appointment_date',  // 23-s
    'next_appointment_notes', // 24-s
    'follow_up_required',     // 25-i
    'consultation_fee',       // 26-d
    'treatment_cost',         // 27-d
    'total_cost',             // 28-d
    'payment_status',         // 29-s
    'notes'                   // 30-s
];

$types = [
    'i', 'i', 'i', 's', 'i', 'd', 'd', 'd', 
    's', 's', 's', 's', 's', 'i', 's', 's',
    's', 's', 's', 's', 's', 's', 's', 's',
    'i', 'd', 'd', 'd', 's', 's'
];

echo "<h2>Verificación de Parámetros</h2>";
echo "<p><strong>Total columnas:</strong> " . count($columns) . "</p>";
echo "<p><strong>Total tipos:</strong> " . count($types) . "</p>";
echo "<p><strong>String de tipos:</strong> <code>" . implode('', $types) . "</code></p>";
echo "<p><strong>Longitud del string:</strong> " . strlen(implode('', $types)) . "</p>";

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>#</th><th>Columna</th><th>Tipo</th></tr>";
for($i = 0; $i < count($columns); $i++) {
    echo "<tr>";
    echo "<td>" . ($i+1) . "</td>";
    echo "<td>" . $columns[$i] . "</td>";
    echo "<td><strong>" . $types[$i] . "</strong></td>";
    echo "</tr>";
}
echo "</table>";

if(count($columns) == count($types)) {
    echo "<p style='color:green; font-size:20px;'><strong>✅ CORRECTO: Número de columnas coincide con tipos</strong></p>";
} else {
    echo "<p style='color:red; font-size:20px;'><strong>❌ ERROR: No coinciden</strong></p>";
}
?>
