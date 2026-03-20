<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../includes/Auth.php';
require_once '../includes/functions.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Fetch appointments
    if ($role === 'psychologist') {
        // Get psychologist ID
        $stmt = $conn->prepare("SELECT id FROM psychologists WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $psych_id = $stmt->get_result()->fetch_assoc()['id'];
        $stmt->close();

        $stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.status, u.full_name as patient_name 
                                FROM appointments a 
                                JOIN users u ON a.user_id = u.id 
                                WHERE a.psychologist_id = ? ORDER BY a.appointment_date ASC");
        $stmt->bind_param("i", $psych_id);
    } else {
        $stmt = $conn->prepare("SELECT a.id, a.appointment_date, a.status, u.full_name as doctor_name 
                                FROM appointments a 
                                JOIN psychologists p ON a.psychologist_id = p.id 
                                JOIN users u ON p.user_id = u.id 
                                WHERE a.user_id = ? ORDER BY a.appointment_date ASC");
        $stmt->bind_param("i", $user_id);
    }

    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $result]);
    $stmt->close();

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? 'book';

    if ($action === 'book' && $role === 'user') {
        $psych_id = (int) $data['psychologist_id'];
        $date = $data['date']; // Format: YYYY-MM-DD HH:MM:SS

        $stmt = $conn->prepare("INSERT INTO appointments (user_id, psychologist_id, appointment_date, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("iis", $user_id, $psych_id, $date);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Appointment booked successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        $stmt->close();

    } elseif ($action === 'update_status') {
        // For cancelling or confirming
        $appt_id = (int) $data['appointment_id'];
        $status = $data['status'];

        // Verify ownership/permission logic should be here
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $appt_id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Status updated']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
    }

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>