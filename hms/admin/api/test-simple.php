<?php
session_start();
header('Content-Type: application/json');

// Test simple sin includes
echo json_encode([
    'test' => 'API funcionando',
    'session_exists' => isset($_SESSION['id']),
    'session_id' => $_SESSION['id'] ?? null,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>
