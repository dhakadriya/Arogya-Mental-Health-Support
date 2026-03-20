<?php
session_start();
require_once '../config/db.php';
include '../partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-robot me-2"></i> Arogya AI Assistant</h5>
                    <span class="badge bg-dark">Beta</span>
                </div>
                <div class="card-body" style="height: 450px; display: flex; flex-direction: column;">
                    <div id="ai-chat-box" class="flex-grow-1 overflow-auto mb-3 p-3 border rounded bg-white">
                        <div class="d-flex justify-content-start mb-2">
                            <div class="bg-light border p-2 rounded" style="max-width: 80%;">
                                <strong>AI:</strong> Hello! I am your mental health support assistant. How can I help
                                you today?
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="text" id="ai-user-input" class="form-control"
                            placeholder="Type your message here..." onkeypress="handleEnter(event)">
                        <button class="btn btn-warning" onclick="sendMessage()"><i class="fas fa-paper-plane"></i>
                            Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function handleEnter(e) {
        if (e.key === 'Enter') sendMessage();
    }

    function sendMessage() {
        const input = document.getElementById('ai-user-input');
        const box = document.getElementById('ai-chat-box');
        const msg = input.value.trim();

        if (!msg) return;

        // User Message
        const userDiv = document.createElement('div');
        userDiv.className = 'd-flex justify-content-end mb-2';
        userDiv.innerHTML = `<div class="bg-primary text-white p-2 rounded" style="max-width: 80%;"><strong>You:</strong> ${msg}</div>`;
        box.appendChild(userDiv);

        input.value = '';
        box.scrollTop = box.scrollHeight;

        // Simulate AI Typing
        const typingDiv = document.createElement('div');
        typingDiv.className = 'd-flex justify-content-start mb-2';
        typingDiv.id = 'typing-indicator';
        typingDiv.innerHTML = `<div class="text-muted small ms-2">Typing...</div>`;
        box.appendChild(typingDiv);
        box.scrollTop = box.scrollHeight;

        // Mock AJAX Response (Delay 1s)
        setTimeout(() => {
            document.getElementById('typing-indicator').remove();

            // Simple keyword matching for demo
            let reply = "I hear you. Can you tell me more about that?";
            const m = msg.toLowerCase();
            if (m.includes('sad') || m.includes('depress')) reply = "I'm sorry you're feeling this way. Remember, it's okay not to be okay. Ensure you talk to a specialist.";
            if (m.includes('anx') || m.includes('worry')) reply = "Anxiety can be tough. Try some deep breathing exercises. Inhale for 4 seconds, hold for 7, exhale for 8.";
            if (m.includes('happy') || m.includes('good')) reply = "That's wonderful to hear! Hold onto that feeling.";
            if (m.includes('help')) reply = "I can suggest some relaxation techniques, or you can book an appointment with our psychologists.";

            const botDiv = document.createElement('div');
            botDiv.className = 'd-flex justify-content-start mb-2';
            botDiv.innerHTML = `<div class="bg-light border p-2 rounded" style="max-width: 80%;"><strong>AI:</strong> ${reply}</div>`;
            box.appendChild(botDiv);
            box.scrollTop = box.scrollHeight;

        }, 1000);
    }
</script>

<?php include '../partials/footer.php'; ?>