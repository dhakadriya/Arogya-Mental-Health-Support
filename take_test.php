<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'psychologist') {
    redirect('/auth/login.php');
}

$psychologist_id = $_SESSION['user_id']; // User ID of psychologist

// Get list of patients
$stmt = $conn->prepare("SELECT DISTINCT u.id, u.full_name 
                        FROM appointments a 
                        JOIN psychologists p ON a.psychologist_id = p.id 
                        JOIN users u ON a.user_id = u.id 
                        WHERE p.user_id = ?");
$stmt->bind_param("i", $psychologist_id);
$stmt->execute();
$patients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$selected_patient_id = $_GET['patient_id'] ?? ($patients[0]['id'] ?? 0);

include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group shadow-sm mb-3">
                <a href="/psychologist/dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="/psychologist/chat.php" class="list-group-item list-group-item-action active">Chat</a>
            </div>

            <h6 class="text-muted">Patients</h6>
            <div class="list-group">
                <?php foreach ($patients as $p): ?>
                    <a href="?patient_id=<?php echo $p['id']; ?>"
                        class="list-group-item list-group-item-action <?php echo $selected_patient_id == $p['id'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($p['full_name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-9">
            <?php if ($selected_patient_id): ?>
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Chat</h4>
                    </div>
                    <div class="card-body" style="height: 400px; overflow-y: auto;" id="chat-box">
                        <!-- Messages -->
                    </div>
                    <div class="card-footer">
                        <div class="input-group">
                            <input type="text" class="form-control" id="message-input" placeholder="Type a message...">
                            <button class="btn btn-success" id="send-btn">Send</button>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="partner-id" value="<?php echo $selected_patient_id; ?>">
            <?php else: ?>
                <div class="alert alert-info">Select a patient to start chatting.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($selected_patient_id): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatBox = document.getElementById('chat-box');
            const messageInput = document.getElementById('message-input');
            const sendBtn = document.getElementById('send-btn');
            const partnerId = document.getElementById('partner-id').value;

            function fetchMessages() {
                fetch(`/api/chat_handler.php?action=fetch&partner_id=${partnerId}`)
                    .then(response => response.json())
                    .then(data => {
                        chatBox.innerHTML = '';
                        data.messages.forEach(msg => {
                            const div = document.createElement('div');
                            div.classList.add('d-flex', 'mb-3');
                            if (msg.sender_id == data.current_user) {
                                div.classList.add('justify-content-end');
                                div.innerHTML = `<div class="bg-success text-white p-2 rounded">${msg.message}</div>`;
                            } else {
                                div.classList.add('justify-content-start');
                                div.innerHTML = `<div class="bg-light p-2 rounded border">${msg.message}</div>`;
                            }
                            chatBox.appendChild(div);
                        });
                    });
            }

            sendBtn.addEventListener('click', function () {
                const message = messageInput.value.trim();
                if (!message) return;

                const formData = new FormData();
                formData.append('action', 'send');
                formData.append('receiver_id', partnerId);
                formData.append('message', message);

                fetch('/api/chat_handler.php', {
                    method: 'POST',
                    body: formData
                }).then(() => {
                    messageInput.value = '';
                    fetchMessages();
                });
            });

            setInterval(fetchMessages, 3000);
            fetchMessages();
        });
    </script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>