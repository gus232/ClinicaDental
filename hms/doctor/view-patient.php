<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('include/config.php');

// Verificación simple de login (sin redirecciones que causen problemas)
if(!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    die('Error: Sesión no válida. Por favor <a href="index.php">inicie sesión</a>.');
}

// Variable para mensaje de éxito/error
$message = '';
$message_type = '';

if(isset($_POST['submit']))
{
    $patient_id = intval($_GET['viewid']); // user_id del paciente
    $doctor_id = $_SESSION['id']; // user_id del doctor
    $appointment_id = isset($_GET['appointment']) ? intval($_GET['appointment']) : NULL;
    
    // Datos vitales
    $blood_pressure = mysqli_real_escape_string($con, $_POST['blood_pressure'] ?? '');
    $heart_rate = !empty($_POST['heart_rate']) ? intval($_POST['heart_rate']) : NULL;
    $temperature = !empty($_POST['temperature']) ? floatval($_POST['temperature']) : NULL;
    $weight = !empty($_POST['weight']) ? floatval($_POST['weight']) : NULL;
    $height = !empty($_POST['height']) ? floatval($_POST['height']) : NULL;
    
    // Información dental
    $chief_complaint = mysqli_real_escape_string($con, $_POST['chief_complaint'] ?? '');
    $diagnosis = mysqli_real_escape_string($con, $_POST['diagnosis'] ?? '');
    $treatment_performed = mysqli_real_escape_string($con, $_POST['treatment_performed'] ?? '');
    $teeth_treated = mysqli_real_escape_string($con, $_POST['teeth_treated'] ?? '');
    $dental_procedure = mysqli_real_escape_string($con, $_POST['dental_procedure'] ?? '');
    
    // Hallazgos
    $cavities_found = !empty($_POST['cavities_found']) ? intval($_POST['cavities_found']) : NULL;
    $missing_teeth = mysqli_real_escape_string($con, $_POST['missing_teeth'] ?? '');
    $dental_conditions = mysqli_real_escape_string($con, $_POST['dental_conditions'] ?? '');
    
    // Prescripciones
    $prescription = mysqli_real_escape_string($con, $_POST['prescription'] ?? '');
    $medications_prescribed = mysqli_real_escape_string($con, $_POST['medications_prescribed'] ?? '');
    $dosage_instructions = mysqli_real_escape_string($con, $_POST['dosage_instructions'] ?? '');
    $recommendations = mysqli_real_escape_string($con, $_POST['recommendations'] ?? '');
    
    // Análisis
    $lab_tests_ordered = mysqli_real_escape_string($con, $_POST['lab_tests_ordered'] ?? '');
    $xrays_taken = mysqli_real_escape_string($con, $_POST['xrays_taken'] ?? '');
    
    // Seguimiento
    $next_appointment_date = !empty($_POST['next_appointment_date']) ? mysqli_real_escape_string($con, $_POST['next_appointment_date']) : NULL;
    $next_appointment_notes = mysqli_real_escape_string($con, $_POST['next_appointment_notes'] ?? '');
    $follow_up_required = isset($_POST['follow_up_required']) ? 1 : 0;
    
    // Costos
    $consultation_fee = !empty($_POST['consultation_fee']) ? floatval($_POST['consultation_fee']) : NULL;
    $treatment_cost = !empty($_POST['treatment_cost']) ? floatval($_POST['treatment_cost']) : NULL;
    $total_cost = ($consultation_fee ?? 0) + ($treatment_cost ?? 0);
    $payment_status = mysqli_real_escape_string($con, $_POST['payment_status'] ?? 'pending');
    
    $notes = mysqli_real_escape_string($con, $_POST['notes'] ?? '');
    
    // Insertar en dental_medical_records (30 parámetros sin blood_sugar)
    $stmt = $con->prepare("INSERT INTO dental_medical_records (
        patient_id, doctor_id, appointment_id,
        blood_pressure, heart_rate, temperature, weight, height,
        chief_complaint, diagnosis, treatment_performed, teeth_treated, dental_procedure,
        cavities_found, missing_teeth, dental_conditions,
        prescription, medications_prescribed, dosage_instructions, recommendations,
        lab_tests_ordered, xrays_taken,
        next_appointment_date, next_appointment_notes, follow_up_required,
        consultation_fee, treatment_cost, total_cost, payment_status,
        notes
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        // Bind parameters: 30 parámetros total (sin blood_sugar)
        // i=integer, d=double, s=string
        $stmt->bind_param('iiisidddsssssisssssssssiidddss',
            $patient_id,          // 1-i
            $doctor_id,           // 2-i
            $appointment_id,      // 3-i (puede ser NULL)
            $blood_pressure,      // 4-s
            $heart_rate,          // 5-i (puede ser NULL)
            $temperature,         // 6-d (puede ser NULL)
            $weight,              // 7-d (puede ser NULL)
            $height,              // 8-d (puede ser NULL)
            $chief_complaint,     // 9-s
            $diagnosis,           // 10-s
            $treatment_performed, // 11-s
            $teeth_treated,       // 12-s
            $dental_procedure,    // 13-s
            $cavities_found,      // 14-i (puede ser NULL)
            $missing_teeth,       // 15-s
            $dental_conditions,   // 16-s
            $prescription,        // 17-s
            $medications_prescribed, // 18-s
            $dosage_instructions,    // 19-s
            $recommendations,        // 20-s
            $lab_tests_ordered,      // 21-s
            $xrays_taken,           // 22-s
            $next_appointment_date,  // 23-s (puede ser NULL)
            $next_appointment_notes, // 24-s
            $follow_up_required,     // 25-i
            $consultation_fee,       // 26-d (puede ser NULL)
            $treatment_cost,         // 27-d (puede ser NULL)
            $total_cost,             // 28-d
            $payment_status,         // 29-s
            $notes                   // 30-s
        );
        
        if ($stmt->execute()) {
            // Si hay appointment_id, actualizar el estado a completed
            if($appointment_id) {
                mysqli_query($con, "UPDATE appointment SET status='completed' WHERE id='$appointment_id'");
            }
            
            // Establecer mensaje de éxito (SIN redireccionar)
            $message = "✅ Historial médico agregado exitosamente. El registro se muestra abajo.";
            $message_type = "success";
            $stmt->close();
        } else {
            $message = "❌ Error al guardar: " . $stmt->error;
            $message_type = "error";
            $stmt->close();
        }
    } else {
        $message = "❌ Error al preparar la consulta: " . $con->error;
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor | Gestionar Pacientes</title>
    
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
</head>
<body>
    <div id="app">      
        <?php include('include/sidebar.php');?>
        <div class="app-content">
            <?php include('include/header.php');?>
            <div class="main-content" >
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Doctor | Gestionar Pacientes</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li>
                                    <span>Doctor</span>
                                </li>
                                <li class="active">
                                    <span>Gestionar Pacientes</span>
                                </li>
                            </ol>
                        </div>
                    </section>
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <?php 
                                // Mostrar mensaje de éxito o error después de guardar
                                if (!empty($message)) {
                                    $alert_class = $message_type == 'success' ? 'alert-success' : 'alert-danger';
                                    $icon = $message_type == 'success' ? '✅' : '❌';
                                    echo '<div class="alert ' . $alert_class . ' alert-dismissible" role="alert" style="font-size:16px; padding:15px;">';
                                    echo '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
                                    echo '<strong>' . $icon . ' ' . $message . '</strong>';
                                    echo '</div>';
                                    
                                    // Scroll automático al historial si es éxito
                                    if ($message_type == 'success') {
                                        echo '<script>
                                            window.addEventListener("load", function() {
                                                setTimeout(function() {
                                                    var historialSection = document.querySelector("h4");
                                                    if (historialSection && historialSection.textContent.includes("Historial")) {
                                                        historialSection.scrollIntoView({behavior: "smooth", block: "start"});
                                                    }
                                                }, 500);
                                            });
                                        </script>';
                                    }
                                }
                                ?>
                                <h5 class="over-title margin-bottom-15">Gestionar <span class="text-bold">Pacientes</span></h5>
                                <?php
                                $vid = intval($_GET['viewid']);
                                // Buscar usuario y su información de paciente (si existe)
                                $ret = mysqli_query($con, "
                                    SELECT 
                                        u.id as user_id,
                                        u.full_name,
                                        u.email,
                                        u.created_at,
                                        u.updated_at,
                                        p.*
                                    FROM users u
                                    LEFT JOIN patients p ON p.user_id = u.id
                                    WHERE u.id = '$vid'
                                ");
                                
                                if(!$ret || mysqli_num_rows($ret) == 0) {
                                    echo "<div class='alert alert-warning'>Paciente no encontrado. ID buscado: $vid</div>";
                                } else {
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($ret)) {
                                ?>
                                <table border="1" class="table table-bordered">
                                    <tr align="center">
                                        <td colspan="4" style="font-size:20px;color:blue">
                                            Detalles del Paciente
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope>Nombre del Paciente</th>
                                        <td><?php echo htmlentities($row['full_name']);?></td>
                                        <th scope>Email del Paciente</th>
                                        <td><?php echo htmlentities($row['email']);?></td>
                                    </tr>
                                    <tr>
                                        <th scope>Número de Teléfono del Paciente</th>
                                        <td><?php echo htmlentities($row['phone'] ?? 'No registrado');?></td>
                                        <th>Dirección del Paciente</th>
                                        <td><?php echo htmlentities($row['address'] ?? 'No registrada');?></td>
                                    </tr>
                                    <tr>
                                        <th>Género del Paciente</th>
                                        <td><?php echo htmlentities($row['gender'] ?? 'No especificado');?></td>
                                        <th>Fecha de Nacimiento</th>
                                        <td><?php echo htmlentities($row['date_of_birth'] ?? 'No registrada');?></td>
                                    </tr>
                                    <tr>
                                        <th>Tipo de Sangre</th>
                                        <td><?php echo htmlentities($row['blood_type'] ?? 'No registrado');?></td>
                                        <th>Alergias</th>
                                        <td><?php echo htmlentities($row['allergies'] ?? 'Ninguna registrada');?></td>
                                    </tr>
                                    <tr>
                                        <th>Condiciones Crónicas</th>
                                        <td><?php echo htmlentities($row['chronic_conditions'] ?? 'Ninguna');?></td>
                                        <th>Fecha de Registro</th>
                                        <td><?php echo htmlentities($row['created_at']);?></td>
                                    </tr>
                                    <?php 
                                        }
                                    }
                                    ?>
                                </table>
                                <?php
                                // Obtener el historial médico completo del paciente
                                $vid = intval($_GET['viewid']);
                                $ret = mysqli_query($con, "
                                    SELECT dmr.*, u.full_name as doctor_name
                                    FROM dental_medical_records dmr
                                    LEFT JOIN users u ON dmr.doctor_id = u.id
                                    WHERE dmr.patient_id = '$vid'
                                    ORDER BY dmr.created_at DESC
                                ");
                                $cnt = 1;
                                ?>
                                
                                <h4 style="text-align: center; margin: 20px 0; color: #2196F3;">📋 Historial Médico Dental Completo</h4>
                                
                                <?php if(mysqli_num_rows($ret) > 0): ?>
                                    <?php while ($row=mysqli_fetch_array($ret)): ?>
                                        <div class="panel panel-info" style="margin-bottom: 20px; border: 2px solid #2196F3;">
                                            <div class="panel-heading" style="background-color: #2196F3; color: white;">
                                                <h4 style="margin: 0;">
                                                    🗓️ Consulta #<?php echo $cnt;?> - <?php echo date('d/m/Y', strtotime($row['created_at']));?>
                                                    <span style="float: right; font-size: 14px;">
                                                        👨‍⚕️ Dr. <?php echo htmlentities($row['doctor_name']);?>
                                                    </span>
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                <div class="row">
                                                    <!-- Columna Izquierda -->
                                                    <div class="col-md-6">
                                                        <?php if($row['chief_complaint']): ?>
                                                        <div class="form-group">
                                                            <label><strong>🩺 Motivo de Consulta:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['chief_complaint']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['diagnosis']): ?>
                                                        <div class="form-group">
                                                            <label><strong>📋 Diagnóstico:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['diagnosis']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['treatment_performed']): ?>
                                                        <div class="form-group">
                                                            <label><strong>⚕️ Tratamiento Realizado:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['treatment_performed']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['teeth_treated']): ?>
                                                        <div class="form-group">
                                                            <label><strong>🦷 Dientes Tratados:</strong></label>
                                                            <p><?php echo htmlentities($row['teeth_treated']);?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['dental_procedure']): ?>
                                                        <div class="form-group">
                                                            <label><strong>🔧 Procedimiento:</strong></label>
                                                            <p><?php echo htmlentities($row['dental_procedure']);?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['cavities_found'] !== null): ?>
                                                        <div class="form-group">
                                                            <label><strong>🦷 Caries Encontradas:</strong></label>
                                                            <p><?php echo $row['cavities_found'];?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['prescription']): ?>
                                                        <div class="form-group">
                                                            <label><strong>💊 Prescripción:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['prescription']));?></p>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Columna Derecha -->
                                                    <div class="col-md-6">
                                                        <div class="panel panel-default">
                                                            <div class="panel-heading" style="background-color: #f5f5f5;">
                                                                <strong>📊 Signos Vitales</strong>
                                                            </div>
                                                            <div class="panel-body" style="padding: 10px;">
                                                                <?php if($row['blood_pressure']): ?>
                                                                <p><strong>Presión Arterial:</strong> <?php echo htmlentities($row['blood_pressure']);?></p>
                                                                <?php endif; ?>
                                                                <?php if($row['heart_rate']): ?>
                                                                <p><strong>Frecuencia Cardíaca:</strong> <?php echo htmlentities($row['heart_rate']);?> bpm</p>
                                                                <?php endif; ?>
                                                                <?php if($row['temperature']): ?>
                                                                <p><strong>Temperatura:</strong> <?php echo htmlentities($row['temperature']);?> °C</p>
                                                                <?php endif; ?>
                                                                <?php if($row['weight']): ?>
                                                                <p><strong>Peso:</strong> <?php echo htmlentities($row['weight']);?> kg</p>
                                                                <?php endif; ?>
                                                                <?php if($row['height']): ?>
                                                                <p><strong>Altura:</strong> <?php echo htmlentities($row['height']);?> cm</p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <?php if($row['medications_prescribed']): ?>
                                                        <div class="form-group">
                                                            <label><strong>💊 Medicamentos Recetados:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['medications_prescribed']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['dosage_instructions']): ?>
                                                        <div class="form-group">
                                                            <label><strong>📝 Instrucciones:</strong></label>
                                                            <p><?php echo nl2br(htmlentities($row['dosage_instructions']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['next_appointment_date']): ?>
                                                        <div class="form-group">
                                                            <label><strong>📅 Próxima Cita:</strong></label>
                                                            <p><?php echo date('d/m/Y', strtotime($row['next_appointment_date']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($row['consultation_fee'] || $row['treatment_cost']): ?>
                                                        <div class="panel panel-success" style="margin-top: 10px;">
                                                            <div class="panel-heading" style="background-color: #4CAF50; color: white;">
                                                                <strong>💰 Costos</strong>
                                                            </div>
                                                            <div class="panel-body" style="padding: 10px;">
                                                                <?php if($row['consultation_fee']): ?>
                                                                <p><strong>Consulta:</strong> $<?php echo number_format($row['consultation_fee'], 2);?></p>
                                                                <?php endif; ?>
                                                                <?php if($row['treatment_cost']): ?>
                                                                <p><strong>Tratamiento:</strong> $<?php echo number_format($row['treatment_cost'], 2);?></p>
                                                                <?php endif; ?>
                                                                <?php if($row['total_cost']): ?>
                                                                <p><strong>Total:</strong> $<?php echo number_format($row['total_cost'], 2);?></p>
                                                                <?php endif; ?>
                                                                <?php if($row['payment_status']): ?>
                                                                <p><strong>Estado:</strong> 
                                                                    <span class="label label-<?php 
                                                                        echo $row['payment_status']=='paid'?'success':($row['payment_status']=='partial'?'warning':'danger'); 
                                                                    ?>">
                                                                        <?php echo ucfirst($row['payment_status']);?>
                                                                    </span>
                                                                </p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <?php if($row['notes']): ?>
                                                <div class="form-group" style="border-top: 1px solid #ddd; padding-top: 10px; margin-top: 10px;">
                                                    <label><strong>📝 Notas Adicionales:</strong></label>
                                                    <p><?php echo nl2br(htmlentities($row['notes']));?></p>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php $cnt++; endwhile; ?>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        <h4>ℹ️ No hay historial médico registrado</h4>
                                        <p>Este paciente no tiene consultas previas registradas en el sistema.</p>
                                    </div>
                                <?php endif; ?>

                                <p align="center">                            
                                    <button class="btn btn-primary waves-effect waves-light w-lg" data-toggle="modal" data-target="#myModal">Agregar Historial Médico</button>
                                </p>  

                                <?php  ?>
                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Agregar Historial Médico Dental Completo</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form method="post" name="submit">
                                                <div class="modal-body" style="max-height: 600px; overflow-y: auto;">
                                                    
                                                    <!-- Sección: Signos Vitales -->
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" style="background-color: #4CAF50; color: white;">
                                                            <h4 class="panel-title">📋 Signos Vitales</h4>
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Presión Arterial</label>
                                                                        <input type="text" name="blood_pressure" class="form-control" placeholder="120/80 mmHg">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Frecuencia Cardíaca</label>
                                                                        <input type="number" name="heart_rate" class="form-control" placeholder="75 bpm">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Temperatura (°C)</label>
                                                                        <input type="number" step="0.1" name="temperature" class="form-control" placeholder="36.5">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Peso (kg)</label>
                                                                        <input type="number" step="0.1" name="weight" class="form-control" placeholder="70.5">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Altura (cm)</label>
                                                                        <input type="number" step="0.1" name="height" class="form-control" placeholder="175">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Sección: Información Dental -->
                                                    <div class="panel panel-info">
                                                        <div class="panel-heading" style="background-color: #2196F3; color: white;">
                                                            <h4 class="panel-title">🦷 Información Dental</h4>
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="form-group">
                                                                <label>Motivo de Consulta <span class="text-danger">*</span></label>
                                                                <textarea name="chief_complaint" rows="2" class="form-control" placeholder="¿Por qué acudió a consulta?" required></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Diagnóstico</label>
                                                                <textarea name="diagnosis" rows="2" class="form-control" placeholder="Diagnóstico médico/dental"></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tratamiento Realizado</label>
                                                                <textarea name="treatment_performed" rows="2" class="form-control" placeholder="Descripción del tratamiento"></textarea>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Dientes Tratados</label>
                                                                        <input type="text" name="teeth_treated" class="form-control" placeholder="Ej: 11, 12, 21">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Procedimiento Dental</label>
                                                                        <input type="text" name="dental_procedure" class="form-control" placeholder="Ej: Extracción, Limpieza, Obturación">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Caries Encontradas</label>
                                                                        <input type="number" name="cavities_found" class="form-control" placeholder="0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Dientes Faltantes</label>
                                                                        <input type="text" name="missing_teeth" class="form-control" placeholder="Ej: 16, 26">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Condiciones Dentales</label>
                                                                        <input type="text" name="dental_conditions" class="form-control" placeholder="Gingivitis, periodontitis, etc.">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Sección: Prescripción y Medicamentos -->
                                                    <div class="panel panel-warning">
                                                        <div class="panel-heading" style="background-color: #FF9800; color: white;">
                                                            <h4 class="panel-title">💊 Prescripción y Medicamentos</h4>
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="form-group">
                                                                <label>Prescripción Médica</label>
                                                                <textarea name="prescription" rows="3" class="form-control" placeholder="Receta médica general"></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Medicamentos Recetados</label>
                                                                <textarea name="medications_prescribed" rows="2" class="form-control" placeholder="Nombre de medicamentos"></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Instrucciones de Dosificación</label>
                                                                <textarea name="dosage_instructions" rows="2" class="form-control" placeholder="Cómo tomar los medicamentos"></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Recomendaciones</label>
                                                                <textarea name="recommendations" rows="2" class="form-control" placeholder="Consejos y cuidados"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Sección: Análisis y Seguimiento -->
                                                    <div class="panel panel-success">
                                                        <div class="panel-heading" style="background-color: #009688; color: white;">
                                                            <h4 class="panel-title">🔬 Análisis y Seguimiento</h4>
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Análisis de Laboratorio Solicitados</label>
                                                                        <textarea name="lab_tests_ordered" rows="2" class="form-control" placeholder="Exámenes solicitados"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Radiografías Tomadas</label>
                                                                        <textarea name="xrays_taken" rows="2" class="form-control" placeholder="Tipo de radiografías"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Próxima Cita</label>
                                                                        <input type="date" name="next_appointment_date" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label>Notas de Próxima Cita</label>
                                                                        <input type="text" name="next_appointment_notes" class="form-control" placeholder="Propósito de la próxima visita">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="checkbox">
                                                                    <label>
                                                                        <input type="checkbox" name="follow_up_required" value="1"> Requiere seguimiento obligatorio
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Sección: Costos -->
                                                    <div class="panel panel-danger">
                                                        <div class="panel-heading" style="background-color: #E91E63; color: white;">
                                                            <h4 class="panel-title">💰 Información de Costos</h4>
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Costo de Consulta</label>
                                                                        <input type="number" step="0.01" name="consultation_fee" class="form-control" placeholder="0.00">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Costo de Tratamiento</label>
                                                                        <input type="number" step="0.01" name="treatment_cost" class="form-control" placeholder="0.00">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label>Estado de Pago</label>
                                                                        <select name="payment_status" class="form-control">
                                                                            <option value="pending">Pendiente</option>
                                                                            <option value="partial">Parcial</option>
                                                                            <option value="paid">Pagado</option>
                                                                            <option value="cancelled">Cancelado</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Notas Generales -->
                                                    <div class="form-group">
                                                        <label>Notas Adicionales</label>
                                                        <textarea name="notes" rows="3" class="form-control" placeholder="Cualquier información adicional relevante"></textarea>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                                    <button type="submit" name="submit" class="btn btn-primary">💾 Guardar Historial</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- start: FOOTER -->
            <?php include('include/footer.php');?>
            <!-- end: FOOTER -->
        
            <!-- start: SETTINGS -->
            <?php include('include/setting.php');?>
            
            <!-- end: SETTINGS -->
        </div>
        <!-- start: MAIN JAVASCRIPTS -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
        <script src="vendor/modernizr/modernizr.js"></script>
        <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
        <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
        <script src="vendor/switchery/switchery.min.js"></script>
        <!-- end: MAIN JAVASCRIPTS -->
        <!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
        <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
        <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <script src="vendor/autosize/autosize.min.js"></script>
        <script src="vendor/selectFx/classie.js"></script>
        <script src="vendor/selectFx/selectFx.js"></script>
        <script src="vendor/select2/select2.min.js"></script>
        <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
        <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
        <!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
        <!-- start: CLIP-TWO JAVASCRIPTS -->
        <script src="assets/js/main.js"></script>
        <!-- start: JavaScript Event Handlers for this page -->
        <script src="assets/js/form-elements.js"></script>
        <script>
            jQuery(document).ready(function() {
                Main.init();
                FormElements.init();
            });
        </script>
        <!-- end: JavaScript Event Handlers for this page -->
        <!-- end: CLIP-TWO JAVASCRIPTS -->
    </body>
</html>
