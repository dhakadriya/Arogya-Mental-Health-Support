<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'user') {
    redirect('/auth/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch latest mood
$stmt = $conn->prepare("SELECT mood_score, created_at FROM mood_tracker WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$mood_res = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch next appointment
$stmt = $conn->prepare("SELECT a.appointment_date, p.specialization, u.full_name 
                        FROM appointments a 
                        JOIN psychologists p ON a.psychologist_id = p.id 
                        JOIN users u ON p.user_id = u.id 
                        WHERE a.user_id = ? AND a.appointment_date > NOW() AND a.status = 'confirmed' 
                        ORDER BY a.appointment_date ASC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$appt_res = $stmt->get_result()->fetch_assoc();
$stmt->close();

include '../partials/header.php';
?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body p-2">
                    <div class="list-group list-group-flush">
                        <a href="<?php echo BASE_URL; ?>/dashboard/user_dashboard.php"
                            class="list-group-item list-group-item-action active">
                            <i class="fas fa-home me-2"></i> Dashboard
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/profile.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-user me-2"></i> My Profile
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/mood_tracker.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-smile me-2"></i> Mood Tracker
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/screening.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-clipboard-list me-2"></i> Screening Tests
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/results.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-line me-2"></i> Test Results
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/appointments.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-calendar-alt me-2"></i> Appointments
                        </a>
                        <a href="<?php echo BASE_URL; ?>/user/chat.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-comments me-2"></i> Chat with Psychologist
                        </a>
                        <a href="<?php echo BASE_URL; ?>/chatbot/index.php"
                            class="list-group-item list-group-item-action">
                            <i class="fas fa-robot me-2"></i> AI Chatbot
                        </a>
                        <a href="<?php echo BASE_URL; ?>/auth/logout.php"
                            class="list-group-item list-group-item-action text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <span class="text-muted"><?php echo date('l, F j, Y'); ?></span>
            </div>

            <?php if (isset($_SESSION['login_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['login_success'];
                    unset($_SESSION['login_success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4 mb-4">
                <!-- Mood Card -->
                <div class="col-md-6 reveal">
                    <div class="card h-100 border-0 shadow-sm"
                        style="background: linear-gradient(135deg, #e0bbe4 0%, #f3e5f5 100%);">
                        <div class="card-body p-4">
                            <h5 class="card-title text-dark mb-3"><i class="fas fa-heart text-danger me-2"></i> Current
                                Mood</h5>
                            <?php if ($mood_res): ?>
                                <h2 class="display-4 fw-bold mb-0"><?php echo $mood_res['mood_score']; ?>/5</h2>
                                <p class="text-muted small">Last logged:
                                    <?php echo date('M d, h:i A', strtotime($mood_res['created_at'])); ?>
                                </p>
                            <?php else: ?>
                                <p class="text-muted">You haven't logged your mood today.</p>
                                <a href="<?php echo BASE_URL; ?>/user/mood_tracker.php"
                                    class="btn btn-sm btn-light text-primary rounded-pill px-3">Log Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Appointment Card -->
                <div class="col-md-6 reveal">
                    <div class="card h-100 border-0 shadow-sm"
                        style="background: linear-gradient(135deg, #81b29a 0%, #a8d5e2 100%);">
                        <div class="card-body p-4 text-white">
                            <h5 class="card-title mb-3"><i class="fas fa-calendar-check me-2"></i> Next Appointment</h5>
                            <?php if ($appt_res): ?>
                                <h4 class="mb-1"><?php echo date('M d, h:i A', strtotime($appt_res['appointment_date'])); ?>
                                </h4>
                                <p class="mb-0 opacity-75">Dr. <?php echo htmlspecialchars($appt_res['full_name']); ?></p>
                            <?php else: ?>
                                <p class="opacity-75">No upcoming appointments.</p>
                                <a href="<?php echo BASE_URL; ?>/user/appointments.php"
                                    class="btn btn-sm btn-light text-success rounded-pill px-3">Book Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <h4 class="mb-3 fw-bold text-dark reveal">Quick Actions</h4>
            <div class="row g-3 reveal">
                <div class="col-md-4">
                    <a href="<?php echo BASE_URL; ?>/user/take_test.php?test=phq9"
                        class="card text-decoration-none h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-clipboard-check fa-2x text-primary mb-3"></i>
                            <h6 class="text-dark">Take PHQ-9 Test</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo BASE_URL; ?>/chatbot/index.php" class="card text-decoration-none h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-robot fa-2x text-warning mb-3"
                                style="color: var(--accent-color) !important;"></i>
                            <h6 class="text-dark">Talk to AI Chatbot</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo BASE_URL; ?>/user/appointments.php" class="card text-decoration-none h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-user-md fa-2x text-secondary mb-3"
                                style="color: var(--secondary-color) !important;"></i>
                            <h6 class="text-dark">Find a Psychologist</h6>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>