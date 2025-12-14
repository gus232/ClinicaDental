<?php
/**
 * Script para crear tabla completa de historial médico dental
 */
include('include/config.php');

echo "<h1>Actualización: Sistema de Historial Médico Dental Completo</h1>";
echo "<hr>";

// 1. Crear nueva tabla de historial médico dental
echo "<h2>1. Crear tabla dental_medical_records</h2>";

$create_table = "CREATE TABLE IF NOT EXISTS `dental_medical_records` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `patient_id` INT(11) NOT NULL COMMENT 'ID del paciente (users.id)',
    `doctor_id` INT(11) NOT NULL COMMENT 'ID del doctor (users.id)',
    `appointment_id` INT(11) DEFAULT NULL COMMENT 'ID de la cita relacionada',
    
    -- Datos vitales básicos
    `blood_pressure` VARCHAR(50) DEFAULT NULL COMMENT 'Presión arterial',
    `heart_rate` INT DEFAULT NULL COMMENT 'Frecuencia cardíaca',
    `temperature` DECIMAL(4,2) DEFAULT NULL COMMENT 'Temperatura corporal',
    `weight` DECIMAL(5,2) DEFAULT NULL COMMENT 'Peso en kg',
    `height` DECIMAL(5,2) DEFAULT NULL COMMENT 'Altura en cm',
    
    -- Información dental específica
    `chief_complaint` TEXT DEFAULT NULL COMMENT 'Motivo de consulta',
    `diagnosis` TEXT NOT NULL COMMENT 'Diagnóstico',
    `treatment_performed` TEXT DEFAULT NULL COMMENT 'Tratamiento realizado',
    `teeth_treated` VARCHAR(255) DEFAULT NULL COMMENT 'Dientes tratados (ej: 11,12,21)',
    `dental_procedure` VARCHAR(255) DEFAULT NULL COMMENT 'Tipo de procedimiento',
    
    -- Odontograma y hallazgos
    `cavities_found` TEXT DEFAULT NULL COMMENT 'Caries encontradas',
    `missing_teeth` VARCHAR(255) DEFAULT NULL COMMENT 'Dientes faltantes',
    `dental_conditions` TEXT DEFAULT NULL COMMENT 'Condiciones dentales',
    
    -- Prescripciones y recomendaciones
    `prescription` TEXT DEFAULT NULL COMMENT 'Receta médica',
    `medications_prescribed` TEXT DEFAULT NULL COMMENT 'Medicamentos recetados',
    `dosage_instructions` TEXT DEFAULT NULL COMMENT 'Instrucciones de dosificación',
    `recommendations` TEXT DEFAULT NULL COMMENT 'Recomendaciones al paciente',
    
    -- Análisis y estudios
    `lab_tests_ordered` TEXT DEFAULT NULL COMMENT 'Análisis solicitados',
    `xrays_taken` TEXT DEFAULT NULL COMMENT 'Rayos X tomados',
    `attachments` TEXT DEFAULT NULL COMMENT 'Archivos adjuntos (JSON)',
    
    -- Seguimiento
    `next_appointment_date` DATE DEFAULT NULL COMMENT 'Fecha próxima cita',
    `next_appointment_notes` TEXT DEFAULT NULL COMMENT 'Notas para próxima cita',
    `follow_up_required` TINYINT(1) DEFAULT 0 COMMENT 'Requiere seguimiento',
    
    -- Costos
    `consultation_fee` DECIMAL(10,2) DEFAULT NULL COMMENT 'Honorario de consulta',
    `treatment_cost` DECIMAL(10,2) DEFAULT NULL COMMENT 'Costo del tratamiento',
    `total_cost` DECIMAL(10,2) DEFAULT NULL COMMENT 'Costo total',
    `payment_status` ENUM('pending','partial','paid') DEFAULT 'pending',
    
    -- Metadatos
    `notes` TEXT DEFAULT NULL COMMENT 'Notas adicionales',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    PRIMARY KEY (`id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id` (`doctor_id`),
    KEY `idx_appointment_id` (`appointment_id`),
    KEY `idx_created_at` (`created_at`),
    FOREIGN KEY (`patient_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`doctor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`appointment_id`) REFERENCES `appointment`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Historiales médicos dentales completos'";

if(mysqli_query($con, $create_table)) {
    echo "✅ Tabla 'dental_medical_records' creada exitosamente<br>";
} else {
    if(strpos(mysqli_error($con), 'already exists') !== false) {
        echo "✅ Tabla 'dental_medical_records' ya existe<br>";
    } else {
        echo "❌ Error: " . mysqli_error($con) . "<br>";
    }
}

echo "<hr>";

// 2. Migrar datos antiguos de tblmedicalhistory
echo "<h2>2. Migrar datos de tblmedicalhistory a dental_medical_records</h2>";

// Verificar si hay datos para migrar
$check = mysqli_query($con, "SELECT COUNT(*) as total FROM tblmedicalhistory");
$row = mysqli_fetch_assoc($check);
$total_old = $row['total'];

if($total_old > 0) {
    echo "Encontrados $total_old registros antiguos para migrar...<br>";
    
    // Obtener un doctor válido para asignar
    $doctor_query = mysqli_query($con, "SELECT user_id FROM doctors LIMIT 1");
    if($doctor_query && mysqli_num_rows($doctor_query) > 0) {
        $doctor_row = mysqli_fetch_assoc($doctor_query);
        $default_doctor_id = $doctor_row['user_id'];
    } else {
        // Si no hay doctores, buscar cualquier usuario admin
        $admin_query = mysqli_query($con, "SELECT id FROM users LIMIT 1");
        $admin_row = mysqli_fetch_assoc($admin_query);
        $default_doctor_id = $admin_row['id'];
    }
    
    echo "Usando doctor_id: $default_doctor_id para registros migrados<br>";
    
    // Migrar datos
    $migrate = "INSERT INTO dental_medical_records 
        (patient_id, doctor_id, blood_pressure, weight, temperature, diagnosis, prescription, created_at)
    SELECT 
        PatientID as patient_id,
        $default_doctor_id as doctor_id,
        BloodPressure as blood_pressure,
        NULLIF(Weight, '') as weight,
        NULLIF(Temperature, '') as temperature,
        CONCAT('Registro migrado - Azúcar: ', COALESCE(BloodSugar, 'N/A')) as diagnosis,
        MedicalPres as prescription,
        CreationDate as created_at
    FROM tblmedicalhistory
    WHERE NOT EXISTS (
        SELECT 1 FROM dental_medical_records dr 
        WHERE dr.patient_id = tblmedicalhistory.PatientID 
        AND dr.created_at = tblmedicalhistory.CreationDate
    )";
    
    if(mysqli_query($con, $migrate)) {
        $migrated = mysqli_affected_rows($con);
        echo "✅ $migrated registros migrados exitosamente<br>";
    } else {
        echo "⚠️ Error en migración: " . mysqli_error($con) . "<br>";
    }
} else {
    echo "ℹ️ No hay registros antiguos para migrar<br>";
}

echo "<hr>";

// 3. Crear vista para facilitar consultas
echo "<h2>3. Crear vista patient_medical_history_view</h2>";

$create_view = "CREATE OR REPLACE VIEW patient_medical_history_view AS
SELECT 
    dmr.*,
    p_user.full_name as patient_name,
    p_user.email as patient_email,
    d_user.full_name as doctor_name,
    app.appointmentDate as appointment_date,
    app.appointmentTime as appointment_time
FROM dental_medical_records dmr
INNER JOIN users p_user ON dmr.patient_id = p_user.id
INNER JOIN users d_user ON dmr.doctor_id = d_user.id
LEFT JOIN appointment app ON dmr.appointment_id = app.id
ORDER BY dmr.created_at DESC";

if(mysqli_query($con, $create_view)) {
    echo "✅ Vista 'patient_medical_history_view' creada<br>";
} else {
    echo "⚠️ Error creando vista: " . mysqli_error($con) . "<br>";
}

echo "<hr>";

// 4. Resumen
echo "<h2>4. Resumen del Sistema</h2>";

$summary = mysqli_query($con, "SELECT COUNT(*) as total FROM dental_medical_records");
$row = mysqli_fetch_assoc($summary);
echo "<p>Total de registros médicos: <strong>{$row['total']}</strong></p>";

$by_patient = mysqli_query($con, "SELECT COUNT(DISTINCT patient_id) as total FROM dental_medical_records");
$row = mysqli_fetch_assoc($by_patient);
echo "<p>Pacientes con historial: <strong>{$row['total']}</strong></p>";

echo "<hr>";
echo "<h3>✅ Sistema de Historial Médico Dental Actualizado</h3>";
echo "<p><a href='dashboard.php'>← Volver al Dashboard</a></p>";
?>
