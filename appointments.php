<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('/auth/login.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Delete from psychologists table, user table cascade delete will handle the rest if set up, 
    // but here we are deleting the psychologist entry. 
    // Actually, to remove a psychologist completely, we should delete the user entry.
    // But let's first get the user_id
    $stmt = $conn->prepare("SELECT user_id FROM psychologists WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $uid = $res->fetch_assoc()['user_id'];
        $conn->query("DELETE FROM users WHERE id=$uid");
    }
    redirect('/admin/psychologists.php');
}

// Fetch Psychologists
$sql = "SELECT p.id, u.full_name, u.email, p.specialization, p.availability 
        FROM psychologists p 
        JOIN users u ON p.user_id = u.id";
$result = $conn->query($sql);

include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group shadow-sm">
                <a href="/admin/dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="/admin/users.php" class="list-group-item list-group-item-action">Manage Users</a>
                <a href="/admin/psychologists.php" class="list-group-item list-group-item-action active">Manage
                    Psychologists</a>
                <a href="/auth/logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4">Manage Psychologists</h2>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Specialization</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                        <td>
                                            <a href="/admin/psychologists.php?delete=<?php echo $row['id']; ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure? This will delete the user account as well.')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>