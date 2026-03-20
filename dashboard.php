<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('/auth/login.php');
}

// Fetch Stats
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$psych_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='psychologist'")->fetch_assoc()['count'];
$appt_count = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];

include '../partials/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group shadow-sm">
                <a href="<?php echo BASE_URL; ?>/dashboard/admin_dashboard.php" class="list-group-item list-group-item-action active">Dashboard</a>
                <a href="<?php echo BASE_URL; ?>/admin/users.php" class="list-group-item list-group-item-action">Manage Users</a>
                <a href="<?php echo BASE_URL; ?>/admin/psychologists.php" class="list-group-item list-group-item-action">Manage
                    Psychologists</a>
                <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4">Admin Dashboard</h2>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <h2 class="display-4"><?php echo $user_count; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Psychologists</h5>
                            <h2 class="display-4"><?php echo $psych_count; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <h5 class="card-title">Appointments</h5>
                            <h2 class="display-4"><?php echo $appt_count; ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">System Overview</h5>
                </div>
                <div class="card-body">
                    <p>Welcome to the Arogya Admin Panel. Use the sidebar to manage users and content.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>