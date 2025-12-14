<?php
session_start();
header('Content-Type: application/json');
require_once('../include/config.php');
require_once('../include/rbac-functions.php');

// Verificar sesión
if(!isset($_SESSION['id']) || !isset($_SESSION['login'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

$userId = $_SESSION['id'];
$userType = $_SESSION['user_type'] ?? 'patient';
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ============= FUNCIONES AUXILIARES =============
function getUserAppointments($con, $userId, $role) {
    if ($role === 'patient') {
        $query = "SELECT a.*, 
                         d.doctorName, d.docFees, 
                         ds.specilization,
                         a.userStatus, a.doctorStatus,
                         CASE 
                            WHEN a.doctorStatus = 1 THEN 'Pendiente'
                            WHEN a.doctorStatus = 2 THEN 'Aceptada'
                            WHEN a.doctorStatus = 3 THEN 'Rechazada'
                            WHEN a.doctorStatus = 4 THEN 'Cancelada'
                         END as statusText,
                         pm.medicalHistory, pm.allergies
                  FROM appointment a
                  LEFT JOIN doctors d ON a.doctorId = d.id
                  LEFT JOIN doctorspecilization ds ON d.specilization = ds.id
                  LEFT JOIN patientmedicalhistory pm ON a.userId = pm.userId
                  WHERE a.userId = ?
                  ORDER BY a.appointmentDate DESC, a.appointmentTime DESC
                  LIMIT 50";
        $stmt = $con->prepare($query);
        $stmt->bind_param('i', $userId);
    } else if ($role === 'doctor') {
        $query = "SELECT a.*, 
                         u.fullName as patientName, u.email as patientEmail,
                         tl.doctorId,
                         a.userStatus, a.doctorStatus,
                         CASE 
                            WHEN a.doctorStatus = 1 THEN 'Pendiente'
                            WHEN a.doctorStatus = 2 THEN 'Aceptada'
                            WHEN a.doctorStatus = 3 THEN 'Rechazada'
                            WHEN a.doctorStatus = 4 THEN 'Cancelada'
                         END as statusText
                  FROM appointment a
                  LEFT JOIN users u ON a.userId = u.id
                  LEFT JOIN doctorslog tl ON u.email = tl.username
                  WHERE tl.doctorId = ?
                  ORDER BY a.appointmentDate DESC, a.appointmentTime DESC
                  LIMIT 100";
        $stmt = $con->prepare($query);
        $stmt->bind_param('i', $userId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = [];
    while($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();
    return $appointments;
}

function createAppointment($con, $data) {
    $query = "INSERT INTO appointment (doctorSpecialization, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, postingDate, userStatus, doctorStatus) 
              VALUES (?, ?, ?, ?, ?, ?, NOW(), 1, 1)";
    $stmt = $con->prepare($query);
    $stmt->bind_param('iiisss', 
        $data['specialization'],
        $data['doctorId'],
        $data['userId'],
        $data['fees'],
        $data['date'],
        $data['time']
    );
    
    if($stmt->execute()) {
        $appointmentId = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'appointmentId' => $appointmentId, 'message' => 'Cita creada exitosamente'];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Error al crear cita: ' . $error];
    }
}

function updateAppointmentStatus($con, $appointmentId, $status, $role) {
    if ($role === 'doctor') {
        $query = "UPDATE appointment SET doctorStatus = ? WHERE id = ?";
    } else {
        $query = "UPDATE appointment SET userStatus = ? WHERE id = ?";
    }
    
    $stmt = $con->prepare($query);
    $stmt->bind_param('ii', $status, $appointmentId);
    
    if($stmt->execute()) {
        $stmt->close();
        $statusText = ['1' => 'Pendiente', '2' => 'Aceptada', '3' => 'Rechazada', '4' => 'Cancelada'];
        return ['success' => true, 'message' => 'Estado actualizado a: ' . ($statusText[$status] ?? 'Desconocido')];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Error: ' . $error];
    }
}

function getAvailableDoctors($con, $specializationId = null) {
    if ($specializationId) {
        $query = "SELECT d.id, d.doctorName, d.docFees, ds.specilization 
                  FROM doctors d
                  LEFT JOIN doctorspecilization ds ON d.specilization = ds.id
                  WHERE d.specilization = ?
                  ORDER BY d.doctorName";
        $stmt = $con->prepare($query);
        $stmt->bind_param('i', $specializationId);
    } else {
        $query = "SELECT d.id, d.doctorName, d.docFees, ds.specilization 
                  FROM doctors d
                  LEFT JOIN doctorspecilization ds ON d.specilization = ds.id
                  ORDER BY ds.specilization, d.doctorName";
        $stmt = $con->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $doctors = [];
    while($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
    $stmt->close();
    return $doctors;
}

function getSpecializations($con) {
    $query = "SELECT id, specilization FROM doctorspecilization ORDER BY specilization";
    $result = mysqli_query($con, $query);
    $specs = [];
    while($row = mysqli_fetch_assoc($result)) {
        $specs[] = $row;
    }
    return $specs;
}

function searchPatients($con, $searchTerm) {
    $searchTerm = '%' . $searchTerm . '%';
    $query = "SELECT u.id, u.fullName, u.email, u.address, u.city, u.gender, u.creationDate,
                     pm.medicalHistory, pm.allergies, pm.bloodGroup
              FROM users u
              LEFT JOIN patientmedicalhistory pm ON u.id = pm.userId
              WHERE (u.fullName LIKE ? OR u.email LIKE ?) AND u.user_type = 'patient'
              LIMIT 20";
    $stmt = $con->prepare($query);
    $stmt->bind_param('ss', $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $patients = [];
    while($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
    $stmt->close();
    return $patients;
}

function getPatientHistory($con, $patientId) {
    // Obtener datos del paciente
    $query = "SELECT u.*, pm.medicalHistory, pm.allergies, pm.bloodGroup, pm.updationDate
              FROM users u
              LEFT JOIN patientmedicalhistory pm ON u.id = pm.userId
              WHERE u.id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $stmt->close();
    
    // Obtener historial de citas
    $query = "SELECT a.*, d.doctorName, ds.specilization
              FROM appointment a
              LEFT JOIN doctors d ON a.doctorId = d.id
              LEFT JOIN doctorspecilization ds ON d.specilization = ds.id
              WHERE a.userId = ?
              ORDER BY a.appointmentDate DESC";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $patientId);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = [];
    while($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
    $stmt->close();
    
    return [
        'patient' => $patient,
        'appointments' => $appointments
    ];
}

// ============= RUTAS DE LA API =============

switch($action) {
    case 'getAppointments':
        $appointments = getUserAppointments($con, $userId, $userType);
        echo json_encode(['success' => true, 'appointments' => $appointments]);
        break;
        
    case 'createAppointment':
        $data = [
            'specialization' => intval($_POST['specialization'] ?? 0),
            'doctorId' => intval($_POST['doctorId'] ?? 0),
            'userId' => $userId,
            'fees' => $_POST['fees'] ?? '',
            'date' => $_POST['date'] ?? '',
            'time' => $_POST['time'] ?? ''
        ];
        
        // Validación
        if(empty($data['date']) || empty($data['time']) || $data['doctorId'] == 0) {
            echo json_encode(['success' => false, 'message' => 'Todos los campos son requeridos']);
            break;
        }
        
        $result = createAppointment($con, $data);
        echo json_encode($result);
        break;
        
    case 'updateStatus':
        $appointmentId = intval($_POST['appointmentId'] ?? 0);
        $status = intval($_POST['status'] ?? 1);
        
        if($appointmentId == 0) {
            echo json_encode(['success' => false, 'message' => 'ID de cita inválido']);
            break;
        }
        
        $result = updateAppointmentStatus($con, $appointmentId, $status, $userType);
        echo json_encode($result);
        break;
        
    case 'getDoctors':
        $specializationId = isset($_GET['specializationId']) ? intval($_GET['specializationId']) : null;
        $doctors = getAvailableDoctors($con, $specializationId);
        echo json_encode(['success' => true, 'doctors' => $doctors]);
        break;
        
    case 'getSpecializations':
        $specs = getSpecializations($con);
        echo json_encode(['success' => true, 'specializations' => $specs]);
        break;
        
    case 'searchPatients':
        $searchTerm = $_GET['search'] ?? '';
        if(strlen($searchTerm) < 2) {
            echo json_encode(['success' => false, 'message' => 'Ingrese al menos 2 caracteres']);
            break;
        }
        $patients = searchPatients($con, $searchTerm);
        echo json_encode(['success' => true, 'patients' => $patients]);
        break;
        
    case 'getPatientHistory':
        $patientId = intval($_GET['patientId'] ?? 0);
        if($patientId == 0) {
            echo json_encode(['success' => false, 'message' => 'ID de paciente inválido']);
            break;
        }
        $history = getPatientHistory($con, $patientId);
        echo json_encode(['success' => true, 'data' => $history]);
        break;
        
    case 'getStats':
        // Estadísticas para el dashboard
        if($userType === 'patient') {
            $query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN doctorStatus = 1 THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN doctorStatus = 2 THEN 1 ELSE 0 END) as accepted,
                        SUM(CASE WHEN doctorStatus = 3 THEN 1 ELSE 0 END) as rejected
                      FROM appointment WHERE userId = ?";
            $stmt = $con->prepare($query);
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $stats = $result->fetch_assoc();
            $stmt->close();
        } else if($userType === 'doctor') {
            // Obtener doctorId desde doctorslog
            $query = "SELECT doctorId FROM doctorslog WHERE username = ?";
            $stmt = $con->prepare($query);
            $email = $_SESSION['login'];
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $doctorData = $result->fetch_assoc();
            $doctorId = $doctorData['doctorId'] ?? 0;
            $stmt->close();
            
            if($doctorId > 0) {
                $query = "SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN a.doctorStatus = 1 THEN 1 ELSE 0 END) as pending,
                            SUM(CASE WHEN a.doctorStatus = 2 THEN 1 ELSE 0 END) as accepted,
                            SUM(CASE WHEN a.doctorStatus = 3 THEN 1 ELSE 0 END) as rejected
                          FROM appointment a
                          WHERE a.doctorId = ?";
                $stmt = $con->prepare($query);
                $stmt->bind_param('i', $doctorId);
                $stmt->execute();
                $result = $stmt->get_result();
                $stats = $result->fetch_assoc();
                $stmt->close();
            } else {
                $stats = ['total' => 0, 'pending' => 0, 'accepted' => 0, 'rejected' => 0];
            }
        }
        
        echo json_encode(['success' => true, 'stats' => $stats]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}
?>
