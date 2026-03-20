<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['reply' => 'Please login to chat.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = strtolower(trim($_POST['message']));
    $user_id = $_SESSION['user_id'];

    // Save User Message
    $stmt = $conn->prepare("INSERT INTO chatbot_chats (user_id, message, sender) VALUES (?, ?, 'user')");
    $stmt->bind_param("is", $user_id, $message);
    $stmt->execute();
    $stmt->close();

    // Logic for response
    $reply = "I'm here to listen. Tell me more.";

    // Keywords
    if (strpos($message, 'hello') !== false || strpos($message, 'hi') !== false) {
        $reply = "Hello! How can I help you today?";
    } elseif (strpos($message, 'sad') !== false || strpos($message, 'depressed') !== false || strpos($message, 'unhappy') !== false) {
        $reply = "I'm sorry to hear you're feeling this way. It's okay to not be okay. Have you considered taking our PHQ-9 screening test to understand your feelings better?";
    } elseif (strpos($message, 'anxious') !== false || strpos($message, 'worried') !== false || strpos($message, 'nervous') !== false) {
        $reply = "Anxiety can be overwhelming. Deep breathing exercises can help. Would you like to try our GAD-7 anxiety screening?";
    } elseif (strpos($message, 'suicide') !== false || strpos($message, 'kill myself') !== false || strpos($message, 'die') !== false) {
        $reply = "I'm very concerned about what you're saying. Please reach out to a professional immediately or call a crisis helpline. Your life matters.";
    } elseif (strpos($message, 'appointment') !== false || strpos($message, 'doctor') !== false) {
        $reply = "You can book an appointment with our qualified psychologists from your dashboard.";
    } elseif (strpos($message, 'thank') !== false) {
        $reply = "You're welcome! I'm always here if you need to talk.";
    }

    // Save Bot Response
    $stmt = $conn->prepare("INSERT INTO chatbot_chats (user_id, message, sender) VALUES (?, ?, 'bot')");
    $stmt->bind_param("is", $user_id, $reply);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['reply' => $reply]);
}
?>