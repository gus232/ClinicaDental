<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Diagnóstico de view-patient.php</h2>";

// Test 1: Verificar sesión
echo "<h3>1. Verificar Sesión:</h3>";
if(isset($_SESSION['id'])) {
    echo "<p style='color:green'>✅ Sesión activa. User ID: " . $_SESSION['id'] . "</p>";
} else {
    echo "<p style='color:red'>❌ No hay sesión activa</p>";
}

// Test 2: Verificar parámetros GET
echo "<h3>2. Parámetros GET:</h3>";
if(isset($_GET['viewid'])) {
    echo "<p>viewid: " . intval($_GET['viewid']) . "</p>";
} else {
    echo "<p style='color:red'>❌ No se recibió viewid</p>";
}

if(isset($_GET['appointment'])) {
    echo "<p>appointment: " . intval($_GET['appointment']) . "</p>";
} else {
    echo "<p>No hay appointment ID</p>";
}

// Test 3: Verificar conexión a BD
echo "<h3>3. Conexión a Base de Datos:</h3>";
include('include/config.php');
if($con) {
    echo "<p style='color:green'>✅ Conexión exitosa</p>";
    
    // Test 4: Verificar tabla dental_medical_records
    echo "<h3>4. Verificar Tabla dental_medical_records:</h3>";
    $check_table = mysqli_query($con, "SHOW TABLES LIKE 'dental_medical_records'");
    if(mysqli_num_rows($check_table) > 0) {
        echo "<p style='color:green'>✅ Tabla existe</p>";
        
        // Verificar columnas
        $columns = mysqli_query($con, "SHOW COLUMNS FROM dental_medical_records");
        $col_count = mysqli_num_rows($columns);
        echo "<p>Total columnas: $col_count</p>";
        
        // Mostrar columnas que pueden faltar
        $required_cols = ['blood_sugar', 'patient_id', 'doctor_id', 'chief_complaint'];
        echo "<p><strong>Verificando columnas críticas:</strong></p><ul>";
        foreach($required_cols as $col) {
            mysqli_data_seek($columns, 0);
            $found = false;
            while($row = mysqli_fetch_assoc($columns)) {
                if($row['Field'] == $col) {
                    $found = true;
                    break;
                }
            }
            if($found) {
                echo "<li style='color:green'>✅ $col</li>";
            } else {
                echo "<li style='color:red'>❌ $col (FALTA)</li>";
            }
        }
        echo "</ul>";
        
    } else {
        echo "<p style='color:red'>❌ La tabla NO existe</p>";
    }
} else {
    echo "<p style='color:red'>❌ Error de conexión: " . mysqli_connect_error() . "</p>";
}

// Test 5: Simular INSERT
echo "<h3>5. Probar Prepared Statement:</h3>";
if($con && isset($_SESSION['id'])) {
    $test_patient_id = isset($_GET['viewid']) ? intval($_GET['viewid']) : 1;
    $test_doctor_id = $_SESSION['id'];
    
    $stmt = $con->prepare("INSERT INTO dental_medical_records (
        patient_id, doctor_id, appointment_id,
        blood_pressure, heart_rate, temperature, weight, height, blood_sugar,
        chief_complaint, diagnosis, treatment_performed, teeth_treated, dental_procedure,
        cavities_found, missing_teeth, dental_conditions,
        prescription, medications_prescribed, dosage_instructions, recommendations,
        lab_tests_ordered, xrays_taken,
        next_appointment_date, next_appointment_notes, follow_up_required,
        consultation_fee, treatment_cost, total_cost, payment_status,
        notes
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if($stmt) {
        echo "<p style='color:green'>✅ Prepared statement creado correctamente</p>";
        echo "<p>Número de parámetros esperados: 31</p>";
        $stmt->close();
    } else {
        echo "<p style='color:red'>❌ Error al preparar: " . $con->error . "</p>";
    }
}

echo "<hr>";
echo "<p><a href='view-patient.php?viewid=61&appointment=4'>⬅️ Volver a view-patient.php</a></p>";
?>
