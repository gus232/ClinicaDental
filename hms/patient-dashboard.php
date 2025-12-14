<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
include('include/rbac-functions.php');
check_login();

// Verificar que sea paciente
if($_SESSION['user_type'] !== 'patient') {
    header('Location: access-denied.php');
    exit;
}

$userId = $_SESSION['id'];
$userEmail = $_SESSION['login'];

// Obtener información del usuario
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$userInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Dashboard - Paciente</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
    
    <style>
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .dashboard-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            transform: translateY(-5px);
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            color: white;
            min-height: 130px;
        }
        
        .stat-card.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.green { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.orange { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.red { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        
        .stat-number {
            font-size: 42px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .appointment-item {
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .appointment-item:hover {
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }
        
        .badge-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-pending { background: #ffc107; color: #000; }
        .badge-accepted { background: #28a745; color: #fff; }
        .badge-rejected { background: #dc3545; color: #fff; }
        .badge-cancelled { background: #6c757d; color: #fff; }
        
        .btn-new-appointment {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            border: none;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-new-appointment:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .loading-spinner {
            text-align: center;
            padding: 40px;
            color: #667eea;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 3% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 12px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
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
                    <!-- BIENVENIDA -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">Hola, <?php echo htmlspecialchars($userInfo['fullName']); ?>!</h1>
                                <span class="mainDescription">Bienvenido a tu panel de paciente</span>
                            </div>
                            <div class="col-sm-4 text-right">
                                <button class="btn-new-appointment" onclick="openNewAppointmentModal()">
                                    <i class="fa fa-plus"></i> Nueva Cita
                                </button>
                            </div>
                        </div>
                    </section>
                    
                    <!-- ESTADÍSTICAS -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row" id="statsContainer">
                            <div class="col-md-3">
                                <div class="stat-card blue">
                                    <i class="fa fa-calendar fa-3x"></i>
                                    <div class="stat-number" id="totalAppointments">0</div>
                                    <div class="stat-label">Total Citas</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card orange">
                                    <i class="fa fa-clock-o fa-3x"></i>
                                    <div class="stat-number" id="pendingAppointments">0</div>
                                    <div class="stat-label">Pendientes</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card green">
                                    <i class="fa fa-check fa-3x"></i>
                                    <div class="stat-number" id="acceptedAppointments">0</div>
                                    <div class="stat-label">Aceptadas</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card red">
                                    <i class="fa fa-times fa-3x"></i>
                                    <div class="stat-number" id="rejectedAppointments">0</div>
                                    <div class="stat-label">Rechazadas</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- HISTORIAL DE CITAS -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="dashboard-card">
                            <h3 style="margin-bottom: 25px; color: #333;">
                                <i class="fa fa-history"></i> Mis Citas
                            </h3>
                            <div id="appointmentsContainer" class="loading-spinner">
                                <i class="fa fa-spinner fa-spin fa-3x"></i>
                                <p>Cargando citas...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include('include/footer.php');?>
    </div>
    
    <!-- MODAL: NUEVA CITA -->
    <div id="newAppointmentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 style="margin: 0;">
                    <i class="fa fa-calendar-plus-o"></i> Agendar Nueva Cita
                </h2>
                <button onclick="closeNewAppointmentModal()" style="background: none; border: none; color: white; font-size: 30px; position: absolute; right: 20px; top: 15px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <form id="newAppointmentForm">
                    <div class="form-group">
                        <label><strong>Especialización:</strong></label>
                        <select id="specializationSelect" class="form-control" required>
                            <option value="">-- Seleccione --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><strong>Doctor:</strong></label>
                        <select id="doctorSelect" class="form-control" required disabled>
                            <option value="">-- Primero seleccione especialización --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><strong>Honorarios:</strong></label>
                        <input type="text" id="feesInput" class="form-control" readonly>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Fecha:</strong></label>
                                <input type="date" id="dateInput" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><strong>Hora:</strong></label>
                                <input type="time" id="timeInput" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div style="text-align: right; margin-top: 30px;">
                        <button type="button" onclick="closeNewAppointmentModal()" class="btn btn-default" style="margin-right: 10px;">Cancelar</button>
                        <button type="submit" class="btn btn-primary" style="background: #667eea; border: none; padding: 10px 30px;">
                            <i class="fa fa-check"></i> Confirmar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- SCRIPTS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>
    <script>
        // Auto-refresh cada 30 segundos
        let autoRefreshInterval;
        
        $(document).ready(function() {
            loadStats();
            loadAppointments();
            loadSpecializations();
            
            // Auto-refresh cada 30 segundos
            autoRefreshInterval = setInterval(function() {
                loadStats();
                loadAppointments();
            }, 30000);
        });
        
        function loadStats() {
            $.ajax({
                url: 'api/appointments.php?action=getStats',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        $('#totalAppointments').text(response.stats.total || 0);
                        $('#pendingAppointments').text(response.stats.pending || 0);
                        $('#acceptedAppointments').text(response.stats.accepted || 0);
                        $('#rejectedAppointments').text(response.stats.rejected || 0);
                    }
                }
            });
        }
        
        function loadAppointments() {
            $.ajax({
                url: 'api/appointments.php?action=getAppointments',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        displayAppointments(response.appointments);
                    }
                },
                error: function() {
                    $('#appointmentsContainer').html('<div class="alert alert-danger">Error al cargar citas</div>');
                }
            });
        }
        
        function displayAppointments(appointments) {
            let html = '';
            
            if(appointments.length === 0) {
                html = '<div class="alert alert-info"><i class="fa fa-info-circle"></i> No tienes citas agendadas. ¡Agenda tu primera cita ahora!</div>';
            } else {
                appointments.forEach(function(apt) {
                    let statusClass = '';
                    let statusText = apt.statusText || 'Pendiente';
                    
                    switch(apt.doctorStatus) {
                        case '1': statusClass = 'badge-pending'; break;
                        case '2': statusClass = 'badge-accepted'; break;
                        case '3': statusClass = 'badge-rejected'; break;
                        case '4': statusClass = 'badge-cancelled'; break;
                        default: statusClass = 'badge-pending';
                    }
                    
                    html += `
                        <div class="appointment-item">
                            <div class="row">
                                <div class="col-md-7">
                                    <h4 style="margin: 0 0 10px 0; color: #333;">
                                        <i class="fa fa-user-md"></i> Dr. ${apt.doctorName || 'N/A'}
                                    </h4>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Especialidad:</strong> ${apt.specilization || 'N/A'}
                                    </p>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Honorarios:</strong> $${apt.consultancyFees || apt.docFees || '0'}
                                    </p>
                                </div>
                                <div class="col-md-5 text-right">
                                    <span class="badge-status ${statusClass}">${statusText}</span>
                                    <p style="margin: 10px 0 5px 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-calendar"></i> ${apt.appointmentDate}
                                    </p>
                                    <p style="margin: 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-clock-o"></i> ${apt.appointmentTime}
                                    </p>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            $('#appointmentsContainer').html(html);
        }
        
        function loadSpecializations() {
            $.ajax({
                url: 'api/appointments.php?action=getSpecializations',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        let html = '<option value="">-- Seleccione --</option>';
                        response.specializations.forEach(function(spec) {
                            html += `<option value="${spec.id}">${spec.specilization}</option>`;
                        });
                        $('#specializationSelect').html(html);
                    }
                }
            });
        }
        
        $('#specializationSelect').change(function() {
            let specId = $(this).val();
            if(specId) {
                $.ajax({
                    url: 'api/appointments.php?action=getDoctors&specializationId=' + specId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            let html = '<option value="">-- Seleccione doctor --</option>';
                            response.doctors.forEach(function(doc) {
                                html += `<option value="${doc.id}" data-fees="${doc.docFees}">${doc.doctorName}</option>`;
                            });
                            $('#doctorSelect').html(html).prop('disabled', false);
                        }
                    }
                });
            } else {
                $('#doctorSelect').html('<option value="">-- Primero seleccione especialización --</option>').prop('disabled', true);
                $('#feesInput').val('');
            }
        });
        
        $('#doctorSelect').change(function() {
            let fees = $(this).find(':selected').data('fees');
            $('#feesInput').val(fees ? '$' + fees : '');
        });
        
        $('#newAppointmentForm').submit(function(e) {
            e.preventDefault();
            
            let data = {
                action: 'createAppointment',
                specialization: $('#specializationSelect').val(),
                doctorId: $('#doctorSelect').val(),
                fees: $('#doctorSelect').find(':selected').data('fees'),
                date: $('#dateInput').val(),
                time: $('#timeInput').val()
            };
            
            $.ajax({
                url: 'api/appointments.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        alert('✅ ' + response.message);
                        closeNewAppointmentModal();
                        $('#newAppointmentForm')[0].reset();
                        loadStats();
                        loadAppointments();
                    } else {
                        alert('❌ ' + response.message);
                    }
                },
                error: function() {
                    alert('❌ Error al crear la cita');
                }
            });
        });
        
        function openNewAppointmentModal() {
            $('#newAppointmentModal').fadeIn();
        }
        
        function closeNewAppointmentModal() {
            $('#newAppointmentModal').fadeOut();
        }
        
        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            if (event.target.id === 'newAppointmentModal') {
                closeNewAppointmentModal();
            }
        }
    </script>
</body>
</html>
