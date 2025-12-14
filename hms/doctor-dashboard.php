<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
include('include/rbac-functions.php');
check_login();

// Verificar que sea doctor
if($_SESSION['user_type'] !== 'doctor') {
    header('Location: access-denied.php');
    exit;
}

$userId = $_SESSION['id'];
$userEmail = $_SESSION['login'];

// Obtener información del doctor
$query = "SELECT d.*, u.fullName FROM doctors d 
          LEFT JOIN doctorslog dl ON d.id = dl.doctorId
          LEFT JOIN users u ON dl.username = u.email
          WHERE dl.username = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('s', $userEmail);
$stmt->execute();
$doctorInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

$doctorId = $doctorInfo['id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Dashboard - Doctor</title>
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
        
        .appointment-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            border-left: 5px solid #667eea;
            transition: all 0.3s;
        }
        
        .appointment-card:hover {
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
            transform: translateX(5px);
        }
        
        .appointment-card.pending { border-left-color: #ffc107; }
        .appointment-card.accepted { border-left-color: #28a745; }
        .appointment-card.rejected { border-left-color: #dc3545; }
        
        .badge-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-pending { background: #ffc107; color: #000; }
        .badge-accepted { background: #28a745; color: #fff; }
        .badge-rejected { background: #dc3545; color: #fff; }
        
        .action-buttons button {
            margin: 0 5px;
            padding: 8px 20px;
            border-radius: 20px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-accept {
            background: #28a745;
            color: white;
        }
        
        .btn-accept:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-reject {
            background: #dc3545;
            color: white;
        }
        
        .btn-reject:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .search-box {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
        .search-box input {
            padding: 12px 20px;
            border-radius: 25px;
            border: 2px solid #e0e0e0;
            width: 100%;
            font-size: 16px;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
        }
        
        .patient-result {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .patient-result:hover {
            background: #f0f0f0;
            transform: translateX(5px);
        }
        
        .tabs {
            display: flex;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 15px 30px;
            cursor: pointer;
            background: #f8f9fa;
            margin-right: 5px;
            border-radius: 8px 8px 0 0;
            transition: all 0.3s;
        }
        
        .tab.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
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
            margin: 2% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .modal-body {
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
                    <!-- BIENVENIDA -->
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-12">
                                <h1 class="mainTitle">
                                    <i class="fa fa-user-md"></i> Dr. <?php echo htmlspecialchars($doctorInfo['doctorName'] ?? $doctorInfo['fullName'] ?? 'Doctor'); ?>
                                </h1>
                                <span class="mainDescription">Panel de Gestión Médica</span>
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
                    
                    <!-- TABS -->
                    <div class="container-fluid container-fullw bg-white">
                        <div class="dashboard-card">
                            <div class="tabs">
                                <div class="tab active" onclick="switchTab('pending')">
                                    <i class="fa fa-clock-o"></i> Citas Pendientes
                                </div>
                                <div class="tab" onclick="switchTab('all')">
                                    <i class="fa fa-list"></i> Todas las Citas
                                </div>
                                <div class="tab" onclick="switchTab('search')">
                                    <i class="fa fa-search"></i> Buscar Pacientes
                                </div>
                            </div>
                            
                            <!-- TAB: CITAS PENDIENTES -->
                            <div id="pendingTab" class="tab-content active">
                                <h3 style="margin-bottom: 20px; color: #333;">
                                    <i class="fa fa-hourglass-half"></i> Citas Esperando Aprobación
                                </h3>
                                <div id="pendingAppointmentsContainer" class="loading-spinner">
                                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                                    <p>Cargando citas pendientes...</p>
                                </div>
                            </div>
                            
                            <!-- TAB: TODAS LAS CITAS -->
                            <div id="allTab" class="tab-content">
                                <h3 style="margin-bottom: 20px; color: #333;">
                                    <i class="fa fa-calendar-check-o"></i> Historial Completo de Citas
                                </h3>
                                <div id="allAppointmentsContainer" class="loading-spinner">
                                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                                    <p>Cargando historial...</p>
                                </div>
                            </div>
                            
                            <!-- TAB: BUSCAR PACIENTES -->
                            <div id="searchTab" class="tab-content">
                                <h3 style="margin-bottom: 20px; color: #333;">
                                    <i class="fa fa-user-circle"></i> Buscar Paciente
                                </h3>
                                <div class="search-box">
                                    <input type="text" id="patientSearchInput" placeholder="Buscar por nombre o email..." onkeyup="searchPatients()">
                                </div>
                                <div id="searchResultsContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include('include/footer.php');?>
    </div>
    
    <!-- MODAL: HISTORIAL DEL PACIENTE -->
    <div id="patientHistoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 style="margin: 0;">
                    <i class="fa fa-file-medical"></i> Historial del Paciente
                </h2>
                <button onclick="closePatientHistoryModal()" style="background: none; border: none; color: white; font-size: 30px; position: absolute; right: 20px; top: 15px; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body" id="patientHistoryContent">
                <div class="loading-spinner">
                    <i class="fa fa-spinner fa-spin fa-3x"></i>
                    <p>Cargando historial...</p>
                </div>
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
    <script>
        let autoRefreshInterval;
        let allAppointmentsData = [];
        
        $(document).ready(function() {
            loadStats();
            loadAppointments();
            
            // Auto-refresh cada 30 segundos
            autoRefreshInterval = setInterval(function() {
                loadStats();
                loadAppointments();
            }, 30000);
        });
        
        function switchTab(tabName) {
            // Cambiar tabs activos
            $('.tab').removeClass('active');
            $('.tab-content').removeClass('active');
            
            if(tabName === 'pending') {
                $('.tab:first').addClass('active');
                $('#pendingTab').addClass('active');
            } else if(tabName === 'all') {
                $('.tab:nth-child(2)').addClass('active');
                $('#allTab').addClass('active');
                displayAllAppointments();
            } else if(tabName === 'search') {
                $('.tab:nth-child(3)').addClass('active');
                $('#searchTab').addClass('active');
            }
        }
        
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
                        allAppointmentsData = response.appointments;
                        displayPendingAppointments(response.appointments);
                    }
                },
                error: function() {
                    $('#pendingAppointmentsContainer').html('<div class="alert alert-danger">Error al cargar citas</div>');
                }
            });
        }
        
        function displayPendingAppointments(appointments) {
            let pending = appointments.filter(apt => apt.doctorStatus == '1');
            let html = '';
            
            if(pending.length === 0) {
                html = '<div class="alert alert-info"><i class="fa fa-check-circle"></i> No hay citas pendientes de aprobación</div>';
            } else {
                pending.forEach(function(apt) {
                    html += `
                        <div class="appointment-card pending">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 style="margin: 0 0 10px 0; color: #333;">
                                        <i class="fa fa-user"></i> ${apt.patientName || 'Paciente'}
                                    </h4>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Email:</strong> ${apt.patientEmail || 'N/A'}
                                    </p>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Honorarios:</strong> $${apt.consultancyFees || '0'}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p style="margin: 5px 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-calendar"></i> ${apt.appointmentDate}
                                    </p>
                                    <p style="margin: 5px 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-clock-o"></i> ${apt.appointmentTime}
                                    </p>
                                </div>
                                <div class="col-md-3 text-right action-buttons">
                                    <button class="btn-accept" onclick="updateAppointmentStatus(${apt.id}, 2)">
                                        <i class="fa fa-check"></i> Aceptar
                                    </button>
                                    <button class="btn-reject" onclick="updateAppointmentStatus(${apt.id}, 3)">
                                        <i class="fa fa-times"></i> Rechazar
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            $('#pendingAppointmentsContainer').html(html);
        }
        
        function displayAllAppointments() {
            let html = '';
            
            if(allAppointmentsData.length === 0) {
                html = '<div class="alert alert-info"><i class="fa fa-info-circle"></i> No hay citas registradas</div>';
            } else {
                allAppointmentsData.forEach(function(apt) {
                    let statusClass = '';
                    let statusText = '';
                    
                    switch(apt.doctorStatus) {
                        case '1': 
                            statusClass = 'pending'; 
                            statusText = '<span class="badge-pending">Pendiente</span>'; 
                            break;
                        case '2': 
                            statusClass = 'accepted'; 
                            statusText = '<span class="badge-accepted">Aceptada</span>'; 
                            break;
                        case '3': 
                            statusClass = 'rejected'; 
                            statusText = '<span class="badge-rejected">Rechazada</span>'; 
                            break;
                        default:
                            statusClass = 'pending';
                            statusText = '<span class="badge-pending">Pendiente</span>';
                    }
                    
                    html += `
                        <div class="appointment-card ${statusClass}">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 style="margin: 0 0 10px 0; color: #333;">
                                        <i class="fa fa-user"></i> ${apt.patientName || 'Paciente'}
                                    </h4>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Email:</strong> ${apt.patientEmail || 'N/A'}
                                    </p>
                                    <p style="margin: 5px 0; color: #666;">
                                        <strong>Honorarios:</strong> $${apt.consultancyFees || '0'}
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <p style="margin: 5px 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-calendar"></i> ${apt.appointmentDate}
                                    </p>
                                    <p style="margin: 5px 0; font-size: 16px; color: #333;">
                                        <i class="fa fa-clock-o"></i> ${apt.appointmentTime}
                                    </p>
                                </div>
                                <div class="col-md-3 text-right">
                                    ${statusText}
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            $('#allAppointmentsContainer').html(html);
        }
        
        function updateAppointmentStatus(appointmentId, status) {
            let statusText = status === 2 ? 'aceptar' : 'rechazar';
            if(!confirm(`¿Está seguro que desea ${statusText} esta cita?`)) {
                return;
            }
            
            $.ajax({
                url: 'api/appointments.php',
                type: 'POST',
                data: {
                    action: 'updateStatus',
                    appointmentId: appointmentId,
                    status: status
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        alert('✅ ' + response.message);
                        loadStats();
                        loadAppointments();
                    } else {
                        alert('❌ ' + response.message);
                    }
                },
                error: function() {
                    alert('❌ Error al actualizar el estado');
                }
            });
        }
        
        let searchTimeout;
        function searchPatients() {
            clearTimeout(searchTimeout);
            let searchTerm = $('#patientSearchInput').val().trim();
            
            if(searchTerm.length < 2) {
                $('#searchResultsContainer').html('');
                return;
            }
            
            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: 'api/appointments.php?action=searchPatients&search=' + encodeURIComponent(searchTerm),
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            displaySearchResults(response.patients);
                        }
                    }
                });
            }, 500);
        }
        
        function displaySearchResults(patients) {
            let html = '';
            
            if(patients.length === 0) {
                html = '<div class="alert alert-warning">No se encontraron pacientes</div>';
            } else {
                patients.forEach(function(patient) {
                    html += `
                        <div class="patient-result" onclick="viewPatientHistory(${patient.id})">
                            <h4 style="margin: 0 0 5px 0; color: #333;">
                                <i class="fa fa-user-circle"></i> ${patient.fullName}
                            </h4>
                            <p style="margin: 0; color: #666;">
                                <i class="fa fa-envelope"></i> ${patient.email}
                                ${patient.gender ? ' | <i class="fa fa-venus-mars"></i> ' + patient.gender : ''}
                                ${patient.bloodGroup ? ' | <i class="fa fa-tint"></i> ' + patient.bloodGroup : ''}
                            </p>
                        </div>
                    `;
                });
            }
            
            $('#searchResultsContainer').html(html);
        }
        
        function viewPatientHistory(patientId) {
            $('#patientHistoryModal').fadeIn();
            $('#patientHistoryContent').html('<div class="loading-spinner"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Cargando historial...</p></div>');
            
            $.ajax({
                url: 'api/appointments.php?action=getPatientHistory&patientId=' + patientId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        displayPatientHistory(response.data);
                    } else {
                        $('#patientHistoryContent').html('<div class="alert alert-danger">Error al cargar historial</div>');
                    }
                }
            });
        }
        
        function displayPatientHistory(data) {
            let patient = data.patient;
            let appointments = data.appointments;
            
            let html = `
                <div style="margin-bottom: 30px;">
                    <h3 style="color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
                        <i class="fa fa-user"></i> ${patient.fullName}
                    </h3>
                    <div class="row" style="margin-top: 20px;">
                        <div class="col-md-6">
                            <p><strong>Email:</strong> ${patient.email}</p>
                            <p><strong>Género:</strong> ${patient.gender || 'N/A'}</p>
                            <p><strong>Dirección:</strong> ${patient.address || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Ciudad:</strong> ${patient.city || 'N/A'}</p>
                            <p><strong>Grupo Sanguíneo:</strong> ${patient.bloodGroup || 'N/A'}</p>
                            <p><strong>Alergias:</strong> ${patient.allergies || 'Ninguna'}</p>
                        </div>
                    </div>
                    ${patient.medicalHistory ? `<div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px;"><strong>Historial Médico:</strong><br>${patient.medicalHistory}</div>` : ''}
                </div>
                
                <h4 style="color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; margin-top: 30px;">
                    <i class="fa fa-calendar-check-o"></i> Historial de Citas (${appointments.length})
                </h4>
            `;
            
            if(appointments.length === 0) {
                html += '<p style="color: #999; text-align: center; padding: 20px;">No hay citas registradas</p>';
            } else {
                appointments.forEach(function(apt) {
                    let statusClass = apt.doctorStatus == '2' ? 'badge-accepted' : (apt.doctorStatus == '3' ? 'badge-rejected' : 'badge-pending');
                    let statusText = apt.doctorStatus == '2' ? 'Aceptada' : (apt.doctorStatus == '3' ? 'Rechazada' : 'Pendiente');
                    
                    html += `
                        <div style="background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 8px; border-left: 4px solid #667eea;">
                            <div class="row">
                                <div class="col-md-8">
                                    <p style="margin: 0;"><strong>Doctor:</strong> ${apt.doctorName}</p>
                                    <p style="margin: 0;"><strong>Especialidad:</strong> ${apt.specilization}</p>
                                    <p style="margin: 0;"><strong>Fecha:</strong> ${apt.appointmentDate} ${apt.appointmentTime}</p>
                                </div>
                                <div class="col-md-4 text-right">
                                    <span class="badge-status ${statusClass}">${statusText}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            $('#patientHistoryContent').html(html);
        }
        
        function closePatientHistoryModal() {
            $('#patientHistoryModal').fadeOut();
        }
        
        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            if (event.target.id === 'patientHistoryModal') {
                closePatientHistoryModal();
            }
        }
    </script>
</body>
</html>
