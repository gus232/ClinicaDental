<?php
session_start();
error_reporting(1);
include('include/config.php');
include('include/checklogin.php');
// Nota: rbac-functions.php ya se incluye automáticamente en config.php
check_login();

// Manejar acciones del doctor sobre las citas
if(isset($_GET['action']) && isset($_GET['id'])) {
    $appointment_id = intval($_GET['id']);
    $action = $_GET['action'];
    $docid = $_SESSION['id'];
    
    // Verificar que la cita pertenece a este doctor
    $verify = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointment_id' AND doctorId IN (SELECT id FROM doctors WHERE user_id = '$docid')");
    if(!$verify || mysqli_num_rows($verify) == 0) {
        // También verificar con user_id directo
        $verify = mysqli_query($con, "SELECT * FROM appointment WHERE id = '$appointment_id' AND doctorId = '$docid'");
    }
    
    if($verify && mysqli_num_rows($verify) > 0) {
        switch($action) {
            case 'confirm':
                mysqli_query($con, "UPDATE appointment SET status='confirmed', doctorStatus='1' WHERE id = '$appointment_id'");
                $_SESSION['msg'] = "\u00a1Cita confirmada exitosamente!";
                break;
            case 'cancel':
                mysqli_query($con, "UPDATE appointment SET status='cancelled_by_doctor', doctorStatus='0' WHERE id = '$appointment_id'");
                $_SESSION['msg'] = "Cita cancelada.";
                break;
            case 'start':
                mysqli_query($con, "UPDATE appointment SET status='in_progress' WHERE id = '$appointment_id'");
                $_SESSION['msg'] = "Consulta iniciada.";
                break;
            case 'complete':
                mysqli_query($con, "UPDATE appointment SET status='completed' WHERE id = '$appointment_id'");
                $_SESSION['msg'] = "Consulta completada.";
                break;
            case 'no_show':
                mysqli_query($con, "UPDATE appointment SET status='no_show' WHERE id = '$appointment_id'");
                $_SESSION['msg'] = "Paciente marcado como no asistido.";
                break;
        }
        // Recargar la página para mostrar cambios
        header('Location: appointment-history.php');
        exit;
    } else {
        $_SESSION['msg'] = "No tienes permiso para modificar esta cita.";
    }
}

// Mantener compatibilidad con sistema antiguo
if(isset($_GET['cancel'])) {
    $appointment_id = intval($_GET['id']);
    mysqli_query($con, "UPDATE appointment SET doctorStatus='0', status='cancelled_by_doctor' WHERE id = '$appointment_id'");
    $_SESSION['msg'] = "Cita cancelada !!";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Doctor | Historial de Citas</title>
    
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
    <style>
        /* Mejoras visuales para historial de citas de doctores */
        .mainTitle {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
        }
        
        #page-title {
            margin-bottom: 30px;
        }
        
        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        /* Ajuste del panel de configuración: cuadrado pegado arriba a la derecha */
        .settings.panel.panel-default {
            position: fixed;
            right: 0;
            top: 120px;
            z-index: 9999;
            background: transparent;
            border: none;
            box-shadow: none;
        }
        .settings button {
            position: relative;
            border-radius: 4px;
            padding: 8px 12px;
        }
        .settings .panel-body {
            display: none;
            position: absolute;
            right: 100%;
            top: 0;
            width: 250px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .settings.active .panel-body { display: block; }
        
        .table thead {
            background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
            color: white;
        }
        
        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #2c3e50;
        }
        
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-cancelled-patient {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-cancelled-doctor {
            background: #f8d7da;
            color: #721c24;
        }
        
        .btn-transparent {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-transparent:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }
        
        .container-fullw {
            padding: 30px;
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
                                    <h1 class="mainTitle">Doctor  | Historial de Citas</h1>
                                                                    </div>
                                <ol class="breadcrumb">
                                    <li>
                                        <span>Doctor </span>
                                    </li>
                                    <li class="active">
                                        <span>Historial de Citas</span>
                                    </li>
                                </ol>
                            </div>
                        </section>
                        <!-- end: PAGE TITLE -->
                        <!-- start: BASIC EXAMPLE -->
                        <div class="container-fluid container-fullw bg-white">
                        

                                    <div class="row">
                                <div class="col-md-12">
                                    
                                    <p style="color:red;"><?php echo htmlentities($_SESSION['msg']);?>
                                <?php echo htmlentities($_SESSION['msg']="");?></p>    
                                    <table class="table table-hover" id="sample-table-1">
                                        <thead>
                                            <tr>
                                                <th class="center">#</th>
                                                <th class="hidden-xs">Nombre del Paciente</th>
                                                <th>Especialización</th>
                                                <th>Consultoría</th>
                                                <th>Fecha / Hora de la Cita</th>
                                                <th>Fecha de Creación de la Cita</th>
                                                <th>Estado Actual</th>
                                                <th>Acción</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
<?php
// Consulta corregida para obtener citas del doctor
$docid = $_SESSION['id'];

// Primero obtener el ID del doctor en la tabla doctors
$doctor_query = "SELECT id FROM doctors WHERE user_id = '$docid' LIMIT 1";
$doctor_result = mysqli_query($con, $doctor_query);

if ($doctor_result && mysqli_num_rows($doctor_result) > 0) {
    $doctor_row = mysqli_fetch_assoc($doctor_result);
    $doctor_table_id = $doctor_row['id'];
    $doctor_ids = "'$docid', '$doctor_table_id'";
} else {
    $doctor_ids = "'$docid'";
}

$sql = mysqli_query($con, "
    SELECT 
        u.full_name as fname,
        appointment.*  
    FROM appointment 
    JOIN users u ON u.id = appointment.userId 
    WHERE appointment.doctorId IN ($doctor_ids)
    ORDER BY appointment.appointmentDate DESC, appointment.appointmentTime DESC
");

if (!$sql) {
    echo "Error en la consulta: " . mysqli_error($con);
    exit;
}
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>

                                            <tr>
                                                <td class="center"><?php echo $cnt;?>.</td>
                                                <td class="hidden-xs"><?php echo $row['fname'];?></td>
                                                <td><?php echo $row['doctorSpecialization'];?></td>
                                                <td><?php echo $row['consultancyFees'];?></td>
                                                <td><?php echo $row['appointmentDate'];?> / <?php echo
                                                 $row['appointmentTime'];?>
                                                </td>
                                                <td><?php echo $row['postingDate'];?></td>
                                                <td>
<?php 
$status = $row['status'] ?? 'pending';

switch($status) {
    case 'pending':
        echo '<span class="status-badge" style="background: #ffeaa7; color: #d63031;"><i class="fa fa-clock-o"></i> Pendiente - Requiere Confirmación</span>';
        break;
    case 'confirmed':
        echo '<span class="status-badge status-active"><i class="fa fa-check-circle"></i> Confirmada</span>';
        break;
    case 'in_progress':
        echo '<span class="status-badge" style="background: #74b9ff; color: #0984e3;"><i class="fa fa-stethoscope"></i> En Consulta</span>';
        break;
    case 'completed':
        echo '<span class="status-badge" style="background: #55efc4; color: #00b894;"><i class="fa fa-check"></i> Completada</span>';
        break;
    case 'cancelled_by_patient':
        echo '<span class="status-badge status-cancelled-patient"><i class="fa fa-times-circle"></i> Cancelada por el Paciente</span>';
        break;
    case 'cancelled_by_doctor':
        echo '<span class="status-badge status-cancelled-doctor"><i class="fa fa-ban"></i> Cancelada por ti</span>';
        break;
    case 'no_show':
        echo '<span class="status-badge" style="background: #636e72; color: white;"><i class="fa fa-user-times"></i> Paciente no Asistió</span>';
        break;
    default:
        // Fallback a lógica antigua
        if(($row['userStatus']==1) && ($row['doctorStatus']==1)) {
            echo '<span class="status-badge status-active"><i class="fa fa-check-circle"></i> Activa</span>';
        }
        if(($row['userStatus']==0) && ($row['doctorStatus']==1)) {
            echo '<span class="status-badge status-cancelled-patient"><i class="fa fa-times-circle"></i> Cancelada por el Paciente</span>';
        }
        if(($row['userStatus']==1) && ($row['doctorStatus']==0)) {
            echo '<span class="status-badge status-cancelled-doctor"><i class="fa fa-ban"></i> Cancelada por ti</span>';
        }
}
?></td>
                                                <td >
                                                <div class="visible-md visible-lg hidden-sm hidden-xs">
<?php 
$status = $row['status'] ?? 'pending';
$appointment_id = $row['id'];

if ($status == 'pending') {
    // Cita pendiente: permitir confirmar o cancelar
    echo '<a href="?id='.$appointment_id.'&action=confirm" class="btn btn-success btn-xs" style="margin-right: 5px;" title="Confirmar Cita"><i class="fa fa-check"></i> Confirmar</a>';
    echo '<a href="?id='.$appointment_id.'&action=cancel" onClick="return confirm(\'\u00bfCancelar esta cita?\')" class="btn btn-danger btn-xs" title="Cancelar"><i class="fa fa-times"></i> Cancelar</a>';
} elseif ($status == 'confirmed') {
    // Cita confirmada: permitir iniciar consulta o cancelar
    echo '<a href="?id='.$appointment_id.'&action=start" class="btn btn-info btn-xs" style="margin-right: 5px;" title="Iniciar Consulta"><i class="fa fa-play"></i> Iniciar</a>';
    echo '<a href="?id='.$appointment_id.'&action=cancel" onClick="return confirm(\'\u00bfCancelar esta cita?\')" class="btn btn-danger btn-xs" title="Cancelar"><i class="fa fa-times"></i> Cancelar</a>';
} elseif ($status == 'in_progress') {
    // En consulta: permitir atender y completar
    // Los archivos están en hms/, no en hms/doctor/, usar ruta relativa
    echo '<a href="view-patient.php?viewid='.$row['userId'].'&appointment='.$appointment_id.'" class="btn btn-primary btn-xs" style="margin-right: 5px;"><i class="fa fa-stethoscope"></i> Atender</a>';
    echo '<a href="?id='.$appointment_id.'&action=complete" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Completar</a>';
} elseif (in_array($status, ['completed', 'cancelled_by_patient', 'cancelled_by_doctor', 'no_show'])) {
    // Cita terminada: solo ver detalles del paciente
    echo '<a href="view-patient.php?viewid='.$row['userId'].'" class="btn btn-default btn-xs"><i class="fa fa-eye"></i> Ver Paciente</a>';
} else {
    echo "No disponible";
}
?>
                                                </div>
                                                </td>
                                            </tr>
                                            
                                            <?php 
$cnt=$cnt+1;
                                             }?>
                                            
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                                </div>
                        
                        <!-- end: BASIC EXAMPLE -->
                        <!-- end: SELECT BOXES -->
                </div>
</div>
</div>
<?php include('include/footer.php');?>
<?php include('include/setting.php');?>
</div>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/modernizr/modernizr.js"></script>
<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="vendor/switchery/switchery.min.js"></script>
<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script src="vendor/autosize/autosize.min.js"></script>
<script src="vendor/selectFx/classie.js"></script>
<script src="vendor/selectFx/selectFx.js"></script>
<script src="vendor/select2/select2.min.js"></script>
<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/form-elements.js"></script>
<script>
    jQuery(document).ready(function() {
        Main.init();
        FormElements.init();
    });
</script>
    </body>
</html>
