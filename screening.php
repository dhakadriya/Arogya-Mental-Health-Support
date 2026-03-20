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
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Fetch messages
    $partner_id = (int) $_GET['partner_id'];

    // Security check: Ensure user is allowed to chat with this partner (omitted for brevity, but recommended)

    $stmt = $conn->prepare("SELECT sender_id, message, created_at FROM chat_messages 
                            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
                            ORDER BY created_at ASC");
    $stmt->bind_param("iiii", $user_id, $partner_id, $partner_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $result, 'current_user' => $user_id]);
    $stmt->close();

} elseif ($method === 'POST') {
    // Send message
    $data = json_decode(file_get_contents('php://input'), true);
    $receiver_id = (int) $data['receiver_id'];
    $message = sanitize($conn, $data['message']);

    if (empty($message)) {
        http_response_code(400);
        echo json_encode(['error' => 'Message cannot be empty']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO chat_messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $receiver_id, $message);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Message sent']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    $stmt->close();

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>