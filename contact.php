<?php
require_once '../config/db.php';
require_once '../includes/functions.php'; // For CSRF
require_once '../includes/Auth.php';

$auth = new Auth($conn);

if ($auth->isLoggedIn()) {
    redirect('/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token']);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {
        $result = $auth->register($name, $email, $password, $role);
        if ($result === true) {
            // Auto Login
            if ($auth->login($email, $password) === true) {
                // Redirect based on role
                $new_role = $auth->getRole();
                if ($new_role === 'admin') {
                    redirect('/admin/dashboard.php');
                } elseif ($new_role === 'psychologist') {
                    redirect('/psychologist/dashboard.php');
                } else {
                    // Default to user dashboard
                    redirect('/dashboard/user_dashboard.php');
                }
            } else {
                // Fallback if auto-login fails
                $_SESSION['register_success'] = "Registration successful! Please login.";
                redirect('/auth/login.php');
            }
        } else {
            $errors[] = $result;
        }
    }
}

include '../partials/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card reveal">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Register</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">I am a:</label>
                            <select class="form-select" id="role" name="role">
                                <option value="user">User (seeking help)</option>
                                <option value="psychologist">Psychologist</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    Already have an account? <a href="<?php echo BASE_URL; ?>/auth/login.php">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>