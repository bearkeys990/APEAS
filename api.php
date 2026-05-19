<?php
require 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// ---------- GET ----------
if ($method === 'GET') {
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
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($action === 'get_faculties') {
        $stmt = $pdo->query("SELECT id, name FROM faculties ORDER BY name");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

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

    // ENHANCED: get_results now includes programme requirements for detailed eligibility checking
    if ($action === 'get_results') {
        $stmt = $pdo->prepare("
            SELECT ur.*, 
                   p.overall_pts AS prog_overall_pts,
                   p.programme_pts AS prog_programme_pts,
                   p.min_english,
                   p.min_maths
            FROM user_results ur
            JOIN programmes p ON ur.programme_id = p.id
            WHERE ur.user_id = ?
            ORDER BY ur.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Parse subjects_json for each result
        foreach ($results as &$row) {
            $row['subjects'] = json_decode($row['subjects_json'], true);
        }
        echo json_encode($results);
        exit;
    }

    if ($action === 'delete_result') {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid result ID']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM user_results WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        echo json_encode(['success' => true]);
        exit;
    }
}

// ---------- POST ----------
if ($method === 'POST' && $action === 'save_result') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON']);
        exit;
    }

    $required = ['programme_id', 'programme_name', 'syllabus', 'total_points', 'eligible', 'subjects'];
    foreach ($required as $field) {
        if (!isset($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing field: $field"]);
            exit;
        }
    }

    $subjects_json = json_encode($input['subjects']);
    $stmt = $pdo->prepare("INSERT INTO user_results 
                           (user_id, programme_id, programme_name, syllabus, total_points, eligible, subjects_json) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $user_id,
        $input['programme_id'],
        $input['programme_name'],
        $input['syllabus'],
        $input['total_points'],
        $input['eligible'] ? 1 : 0,
        $subjects_json
    ]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

// If no valid action
http_response_code(400);
echo json_encode(['error' => 'Invalid action or method']);
?>