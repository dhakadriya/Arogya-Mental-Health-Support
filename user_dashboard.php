<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/Auth.php';

$auth = new Auth($conn);
$error = '';

if (!isset($_SESSION['reset_email'])) {
    redirect('/auth/forgot_password.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = $_POST['otp'];
    $result = $auth->verifyOtp($otp);

    if ($result === true) {
        redirect('/auth/reset_password.php');
    } else {
        $error = $result;
    }
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Verify OTP</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['reset_otp'])): ?>
                        <div class="alert alert-info">
                            <strong>Mock OTP:</strong> <?php echo $_SESSION['reset_otp']; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="otp" class="form-label">Enter OTP</label>
                            <input type="text" class="form-control" id="otp" name="otp" required>
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100">Verify</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>