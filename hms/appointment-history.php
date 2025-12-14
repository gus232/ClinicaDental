<?php
session_start();
error_reporting(0); // Cambiar a E_ALL para debug
ini_set('display_errors', 0); // Cambiar a 1 para debug
include('include/config.php');
include('include/checklogin.php');
// rbac-functions.php ya está incluido en config.php
check_login();

if(isset($_GET['cancel'])) {
    // Actualizar estado a cancelled_by_patient
    $appointment_id = intval($_GET['id']);
    $update = mysqli_query($con, "UPDATE appointment SET userStatus='0', status='cancelled_by_patient' WHERE id = '$appointment_id' AND userId = '".$_SESSION['id']."'");
    if($update) {
        $_SESSION['msg']="¡Tu cita ha sido cancelada exitosamente!";
    } else {
        $_SESSION['msg']="Error al cancelar la cita.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Usuario | Historial de Citas</title>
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
        /* Mejoras visuales para historial de citas */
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
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .status-cancelled-user {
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
                <section id="page-title">
                    <div class="row">
                        <div class="col-sm-8">
                            <h1 class="mainTitle">Usuario | Historial de Citas</h1>
                        </div>
                        <ol class="breadcrumb">
                            <li>
                                <span>Usuario</span>
                            </li>
                            <li class="active">
                                <span>Historial de Citas</span>
                            </li>
                        </ol>
                    </div>
                </section>
                <div class="container-fluid container-fullw bg-white">
                    <div class="row">
                        <div class="col-md-12">
                            <p style="color:red;"><?php echo htmlentities($_SESSION['msg']);?>
                                <?php echo htmlentities($_SESSION['msg']="");?></p>
                            <table class="table table-hover" id="sample-table-1">
                                <thead>
                                <tr>
                                    <th class="center">#</th>
                                    <th class="hidden-xs">Nombre del Doctor</th>
                                    <th>Especialización</th>
                                    <th>Honorarios de Consulta</th>
                                    <th>Fecha / Hora de la Cita</th>
                                    <th>Fecha de Creación de la Cita</th>
                                    <th>Estado Actual</th>
                                    <th>Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                // Consulta actualizada para la nueva estructura de la BD
                                $sql = mysqli_query($con, "
                                    SELECT 
                                        u.full_name AS docname,
                                        appointment.*
                                    FROM appointment 
                                    JOIN doctors ON doctors.id = appointment.doctorId
                                    JOIN users u ON doctors.user_id = u.id
                                    WHERE appointment.userId = '".$_SESSION['id']."'
                                    ORDER BY appointment.appointmentDate DESC, appointment.appointmentTime DESC
                                ");
                                $cnt=1;
                                while($row=mysqli_fetch_array($sql))
                                {
                                    ?>
                                    <tr>
                                        <td class="center"><?php echo $cnt;?>.</td>
                                        <td class="hidden-xs"><?php echo $row['docname'];?></td>
                                        <td><?php echo $row['doctorSpecialization'];?></td>
                                        <td><?php echo $row['consultancyFees'];?></td>
                                        <td><?php echo $row['appointmentDate'];?> / <?php echo $row['appointmentTime'];?></td>
                                        <td><?php echo $row['postingDate'];?></td>
                                        <td>
                                            <?php
                                            // Usar el nuevo sistema de estados
                                            $status = $row['status'] ?? 'pending';
                                            
                                            switch($status) {
                                                case 'pending':
                                                    echo '<span class="status-badge" style="background: #ffeaa7; color: #d63031;"><i class="fa fa-clock-o"></i> Pendiente de Confirmación</span>';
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
                                                    echo '<span class="status-badge status-cancelled-user"><i class="fa fa-times-circle"></i> Cancelada por Ti</span>';
                                                    break;
                                                case 'cancelled_by_doctor':
                                                    echo '<span class="status-badge status-cancelled-doctor"><i class="fa fa-ban"></i> Cancelada por el Doctor</span>';
                                                    break;
                                                case 'no_show':
                                                    echo '<span class="status-badge" style="background: #636e72; color: white;"><i class="fa fa-user-times"></i> No Asistió</span>';
                                                    break;
                                                default:
                                                    // Fallback a lógica antigua
                                                    if(($row['userStatus']==1) && ($row['doctorStatus']==1)) {
                                                        echo '<span class="status-badge status-active"><i class="fa fa-check-circle"></i> Activa</span>';
                                                    }
                                                    if(($row['userStatus']==0) && ($row['doctorStatus']==1)) {
                                                        echo '<span class="status-badge status-cancelled-user"><i class="fa fa-times-circle"></i> Cancelada por Ti</span>';
                                                    }
                                                    if(($row['userStatus']==1) && ($row['doctorStatus']==0)) {
                                                        echo '<span class="status-badge status-cancelled-doctor"><i class="fa fa-ban"></i> Cancelada por el Doctor</span>';
                                                    }
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="visible-md visible-lg hidden-sm hidden-xs">
                                                <?php
                                                $status = $row['status'] ?? 'pending';
                                                // Solo permitir cancelar si está pending o confirmed
                                                if(in_array($status, ['pending', 'confirmed'])) {
                                                    ?>
                                                    <a href="appointment-history.php?id=<?php echo $row['id']?>&cancel=update" onClick="return confirm('¿Estás seguro de que deseas cancelar esta cita?')" class="btn btn-transparent btn-xs tooltips" title="Cancelar Cita" tooltip-placement="top" tooltip="Eliminar">Cancelar</a>
                                                    <?php
                                                } else {
                                                    echo '<span style="color: #999;">No se puede cancelar</span>';
                                                }
                                                ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                    $cnt=$cnt+1;
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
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
