<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');

check_login();

// Obtener el user_id de la sesión
$patient_id = $_SESSION['id'];

// Obtener información del paciente
$patient_query = mysqli_query($con, "
    SELECT u.full_name, u.email, p.phone, p.gender, p.date_of_birth, p.blood_type, p.allergies, p.chronic_conditions
    FROM users u
    LEFT JOIN patients p ON u.id = p.user_id
    WHERE u.id = '$patient_id'
");
$patient_info = mysqli_fetch_array($patient_query);

// Filtros
$filter_date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$filter_date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$filter_doctor = isset($_GET['doctor']) ? $_GET['doctor'] : '';

// Construir query con filtros
$where_clauses = ["dmr.patient_id = '$patient_id'"];

if ($filter_date_from) {
    $where_clauses[] = "DATE(dmr.created_at) >= '$filter_date_from'";
}
if ($filter_date_to) {
    $where_clauses[] = "DATE(dmr.created_at) <= '$filter_date_to'";
}
if ($filter_doctor) {
    $where_clauses[] = "dmr.doctor_id = '$filter_doctor'";
}

$where_sql = implode(' AND ', $where_clauses);

// Obtener historial médico
$history_query = mysqli_query($con, "
    SELECT dmr.*, u.full_name as doctor_name, d.specialization_id
    FROM dental_medical_records dmr
    LEFT JOIN users u ON dmr.doctor_id = u.id
    LEFT JOIN doctors d ON u.id = d.user_id
    WHERE $where_sql
    ORDER BY dmr.created_at DESC
");

// Obtener lista de doctores que han atendido al paciente
$doctors_query = mysqli_query($con, "
    SELECT DISTINCT u.id, u.full_name
    FROM dental_medical_records dmr
    JOIN users u ON dmr.doctor_id = u.id
    WHERE dmr.patient_id = '$patient_id'
    ORDER BY u.full_name
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Mi Historial Médico</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta content="" name="description" />
    <meta content="" name="author" />
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
    <style>
        .filter-panel {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .record-card {
            border: 2px solid #2196F3;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .record-header {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            padding: 15px;
            border-radius: 3px 3px 0 0;
        }
        .record-body {
            padding: 20px;
        }
        .info-section {
            margin-bottom: 15px;
            padding: 10px;
            background: #f9f9f9;
            border-left: 4px solid #2196F3;
        }
        .vital-signs {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
        }
        .cost-info {
            background: #c8e6c9;
            padding: 10px;
            border-radius: 5px;
        }
        .print-btn {
            float: right;
        }
        @media print {
            .no-print { display: none; }
            .record-card { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div id="app">        
        <?php include('include/sidebar.php');?>
        <div class="app-content">
            <?php include('include/header.php');?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <!-- start: PAGE TITLE -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">🏥 Mi Historial Médico Completo</h1>
                                <span class="mainDescription">Registro completo de todas mis consultas médicas</span>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Paciente</span></li>
                                <li class="active"><span>Mi Historial Médico</span></li>
                            </ol>
                        </div>
                    </section>
                    <!-- end: PAGE TITLE -->

                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                
                                <!-- Información del Paciente -->
                                <div class="panel panel-white">
                                    <div class="panel-heading" style="background: #4CAF50; color: white;">
                                        <h4 class="panel-title">👤 Información Personal</h4>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p><strong>Nombre:</strong><br><?php echo htmlentities($patient_info['full_name']);?></p>
                                            </div>
                                            <div class="col-md-3">
                                                <p><strong>Email:</strong><br><?php echo htmlentities($patient_info['email']);?></p>
                                            </div>
                                            <div class="col-md-2">
                                                <p><strong>Teléfono:</strong><br><?php echo htmlentities($patient_info['phone'] ?? 'N/A');?></p>
                                            </div>
                                            <div class="col-md-2">
                                                <p><strong>Tipo de Sangre:</strong><br><?php echo htmlentities($patient_info['blood_type'] ?? 'N/A');?></p>
                                            </div>
                                            <div class="col-md-2">
                                                <p><strong>Género:</strong><br><?php echo htmlentities($patient_info['gender'] ?? 'N/A');?></p>
                                            </div>
                                        </div>
                                        <?php if($patient_info['allergies']): ?>
                                        <div class="row" style="margin-top: 10px;">
                                            <div class="col-md-12">
                                                <div class="alert alert-warning">
                                                    <strong>⚠️ Alergias:</strong> <?php echo htmlentities($patient_info['allergies']);?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($patient_info['chronic_conditions']): ?>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="alert alert-info">
                                                    <strong>📋 Condiciones Crónicas:</strong> <?php echo htmlentities($patient_info['chronic_conditions']);?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Filtros -->
                                <div class="filter-panel no-print">
                                    <h4>🔍 Filtrar Historial</h4>
                                    <form method="GET" action="">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Desde:</label>
                                                    <input type="date" name="date_from" class="form-control" value="<?php echo $filter_date_from;?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Hasta:</label>
                                                    <input type="date" name="date_to" class="form-control" value="<?php echo $filter_date_to;?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Doctor:</label>
                                                    <select name="doctor" class="form-control">
                                                        <option value="">Todos los doctores</option>
                                                        <?php while($doc = mysqli_fetch_array($doctors_query)): ?>
                                                            <option value="<?php echo $doc['id'];?>" <?php echo $filter_doctor==$doc['id']?'selected':'';?>>
                                                                <?php echo htmlentities($doc['full_name']);?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button type="submit" class="btn btn-primary btn-block">Filtrar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="my-medical-history.php" class="btn btn-default">Limpiar Filtros</a>
                                        <button type="button" onclick="window.print()" class="btn btn-success pull-right">
                                            <i class="fa fa-print"></i> Imprimir Historial
                                        </button>
                                    </form>
                                </div>

                                <!-- Historial Médico -->
                                <h3 style="margin-top: 30px; color: #2196F3;">📋 Registro de Consultas</h3>
                                
                                <?php if(mysqli_num_rows($history_query) > 0): ?>
                                    <?php $cnt = 1; ?>
                                    <?php while($record = mysqli_fetch_array($history_query)): ?>
                                        <div class="record-card">
                                            <div class="record-header">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <h4 style="margin: 0;">
                                                            🗓️ Consulta #<?php echo $cnt;?> - <?php echo date('d/m/Y H:i', strtotime($record['created_at']));?>
                                                        </h4>
                                                    </div>
                                                    <div class="col-md-4 text-right">
                                                        <h5 style="margin: 0;">
                                                            👨‍⚕️ Dr. <?php echo htmlentities($record['doctor_name']);?>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="record-body">
                                                <div class="row">
                                                    <!-- Columna Izquierda -->
                                                    <div class="col-md-6">
                                                        <?php if($record['chief_complaint']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>🩺 Motivo de Consulta</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['chief_complaint']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['diagnosis']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>📋 Diagnóstico</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['diagnosis']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['treatment_performed']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>⚕️ Tratamiento Realizado</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['treatment_performed']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['teeth_treated']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>🦷 Dientes Tratados</strong></h5>
                                                            <p><?php echo htmlentities($record['teeth_treated']);?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['dental_procedure']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>🔧 Procedimiento Dental</strong></h5>
                                                            <p><?php echo htmlentities($record['dental_procedure']);?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['cavities_found'] > 0 || $record['missing_teeth']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>🦷 Estado Dental</strong></h5>
                                                            <?php if($record['cavities_found']): ?>
                                                            <p><strong>Caries encontradas:</strong> <?php echo $record['cavities_found'];?></p>
                                                            <?php endif; ?>
                                                            <?php if($record['missing_teeth']): ?>
                                                            <p><strong>Dientes faltantes:</strong> <?php echo htmlentities($record['missing_teeth']);?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Columna Derecha -->
                                                    <div class="col-md-6">
                                                        <!-- Signos Vitales -->
                                                        <?php if($record['blood_pressure'] || $record['heart_rate'] || $record['temperature'] || $record['weight']): ?>
                                                        <div class="vital-signs" style="margin-bottom: 15px;">
                                                            <h5><strong>📊 Signos Vitales</strong></h5>
                                                            <?php if($record['blood_pressure']): ?>
                                                            <p><strong>Presión Arterial:</strong> <?php echo htmlentities($record['blood_pressure']);?></p>
                                                            <?php endif; ?>
                                                            <?php if($record['heart_rate']): ?>
                                                            <p><strong>Frecuencia Cardíaca:</strong> <?php echo $record['heart_rate'];?> bpm</p>
                                                            <?php endif; ?>
                                                            <?php if($record['temperature']): ?>
                                                            <p><strong>Temperatura:</strong> <?php echo $record['temperature'];?> °C</p>
                                                            <?php endif; ?>
                                                            <?php if($record['weight']): ?>
                                                            <p><strong>Peso:</strong> <?php echo $record['weight'];?> kg</p>
                                                            <?php endif; ?>
                                                            <?php if($record['height']): ?>
                                                            <p><strong>Altura:</strong> <?php echo $record['height'];?> cm</p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['prescription']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>💊 Prescripción Médica</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['prescription']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['medications_prescribed']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>💊 Medicamentos Recetados</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['medications_prescribed']));?></p>
                                                            <?php if($record['dosage_instructions']): ?>
                                                            <p><strong>Instrucciones:</strong><br><?php echo nl2br(htmlentities($record['dosage_instructions']));?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['recommendations']): ?>
                                                        <div class="info-section">
                                                            <h5><strong>📝 Recomendaciones</strong></h5>
                                                            <p><?php echo nl2br(htmlentities($record['recommendations']));?></p>
                                                        </div>
                                                        <?php endif; ?>

                                                        <?php if($record['next_appointment_date']): ?>
                                                        <div class="alert alert-info">
                                                            <h5><strong>📅 Próxima Cita</strong></h5>
                                                            <p><?php echo date('d/m/Y', strtotime($record['next_appointment_date']));?></p>
                                                            <?php if($record['next_appointment_notes']): ?>
                                                            <p><small><?php echo htmlentities($record['next_appointment_notes']);?></small></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>

                                                        <!-- Información de Costos -->
                                                        <?php if($record['consultation_fee'] || $record['treatment_cost']): ?>
                                                        <div class="cost-info">
                                                            <h5><strong>💰 Información de Pago</strong></h5>
                                                            <?php if($record['consultation_fee']): ?>
                                                            <p><strong>Consulta:</strong> $<?php echo number_format($record['consultation_fee'], 2);?></p>
                                                            <?php endif; ?>
                                                            <?php if($record['treatment_cost']): ?>
                                                            <p><strong>Tratamiento:</strong> $<?php echo number_format($record['treatment_cost'], 2);?></p>
                                                            <?php endif; ?>
                                                            <?php if($record['total_cost']): ?>
                                                            <p><strong>Total:</strong> $<?php echo number_format($record['total_cost'], 2);?></p>
                                                            <?php endif; ?>
                                                            <?php if($record['payment_status']): ?>
                                                            <p><strong>Estado:</strong> 
                                                                <span class="label label-<?php 
                                                                    echo $record['payment_status']=='paid'?'success':($record['payment_status']=='partial'?'warning':'danger'); 
                                                                ?>">
                                                                    <?php 
                                                                        $status_es = ['paid'=>'Pagado', 'partial'=>'Parcial', 'pending'=>'Pendiente', 'cancelled'=>'Cancelado'];
                                                                        echo $status_es[$record['payment_status']] ?? ucfirst($record['payment_status']);
                                                                    ?>
                                                                </span>
                                                            </p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <?php if($record['notes']): ?>
                                                <div class="row" style="margin-top: 15px; border-top: 1px solid #ddd; padding-top: 15px;">
                                                    <div class="col-md-12">
                                                        <h5><strong>📝 Notas Adicionales</strong></h5>
                                                        <p><?php echo nl2br(htmlentities($record['notes']));?></p>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php $cnt++; endwhile; ?>
                                <?php else: ?>
                                    <div class="alert alert-info text-center">
                                        <h4>ℹ️ No hay registros médicos</h4>
                                        <p>No se encontraron consultas médicas con los filtros seleccionados.</p>
                                        <?php if($filter_date_from || $filter_date_to || $filter_doctor): ?>
                                        <a href="my-medical-history.php" class="btn btn-primary">Ver Todo el Historial</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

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
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.css"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <!-- end: MAIN JAVASCRIPTS -->
    <!-- start: CLIP-TWO JAVASCRIPTS -->
    <script src="assets/js/main.js"></script>
    <!-- start: JavaScript Event Handlers for this page -->
    <script>
        jQuery(document).ready(function() {
            Main.init();
        });
    </script>
    <!-- end: JavaScript Event Handlers for this page -->
    <!-- end: CLIP-TWO JAVASCRIPTS -->
</body>
</html>
