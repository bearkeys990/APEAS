<?php
require 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'get_programmes') {
    $faculty_id = isset($_GET['faculty_id']) ? (int)$_GET['faculty_id'] : 0;

    if ($faculty_id > 0) {
        $stmt = $pdo->prepare("SELECT p.*, f.code as fac_code, f.name as fac_name 
                               FROM programmes p 
                               JOIN faculties f ON p.faculty_id = f.id 
                               WHERE p.faculty_id = ?
                               ORDER BY f.name, p.name");
        $stmt->execute([$faculty_id]);
    } else {
        $stmt = $pdo->query("SELECT p.*, f.code as fac_code, f.name as fac_name 
                             FROM programmes p 
                             JOIN faculties f ON p.faculty_id = f.id 
                             ORDER BY f.name, p.name");
    }
    $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($programmes);
    exit;
}

if ($action === 'get_faculties') {
    $stmt = $pdo->query("SELECT id, name FROM faculties ORDER BY name");
    $faculties = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($faculties);
    exit;
}

// NEW: get a single programme by ID
if ($action === 'get_programme') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid programme ID']);
        exit;
    }
    $stmt = $pdo->prepare("SELECT p.*, f.id as fac_id, f.code as fac_code, f.name as fac_name 
                            FROM programmes p 
                            JOIN faculties f ON p.faculty_id = f.id 
                            WHERE p.id = ?");
    $stmt->execute([$id]);
    $programme = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$programme) {
        http_response_code(404);
        echo json_encode(['error' => 'Programme not found']);
        exit;
    }
    echo json_encode($programme);
    exit;
}

// If no valid action
http_response_code(400);
echo json_encode(['error' => 'Invalid action']);
?>