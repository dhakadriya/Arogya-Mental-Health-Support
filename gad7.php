<?php
require_once 'config/config.php';
require_once 'includes/security.php';
include 'partials/header.php';

class Auth
{
    private $db;

    public function __construct($db_conn)
    {
        $this->db = $db_conn;
        // Security is now handled globally via includes/security.php
    }

    // Sanitize Input
    private function sanitize($input)
    {
        return htmlspecialchars(strip_tags(trim($input)));
    }

    // Registration
    public function register($name, $email, $password, $role)
    {
        $name = $this->sanitize($name);
        $email = $this->sanitize($email);
        $role = $this->sanitize($role);

        // Check if email exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return "Email already registered.";
        }
        $stmt->close();

        // Hash Password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert User
        $stmt = $this->db->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;

            // If psychologist, add to psychologists table
            if ($role === 'psychologist') {
                $stmt_psych = $this->db->prepare("INSERT INTO psychologists (user_id) VALUES (?)");
                $stmt_psych->bind_param("i", $user_id);
                $stmt_psych->execute();
                $stmt_psych->close();
            }
            $stmt->close();
            return true;
        } else {
            return "Error: " . $this->db->error;
        }
    }

    // Login
    public function login($email, $password)
    {
        $email = $this->sanitize($email);

        $stmt = $this->db->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Session Security: Regenerate ID to prevent fixation
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();

                return true;
            }
        }
        return "Invalid email or password.";
    }

    // Logout
    public function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    // Check Login Status
    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    // Get Current User Role
    public function getRole()
    {
        return $_SESSION['role'] ?? null;
    }

    // Require Role (Middleware)
    public function requireRole($role)
    {
        if (!$this->isLoggedIn() || $this->getRole() !== $role) {
            // Use BASE_URL if defined, otherwise fall back to relative path
            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/auth/login.php");
            exit();
        }
    }

    // Generate OTP (Mock)
    public function generateOtp($email)
    {
        $email = $this->sanitize($email);
        // Check if user exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            return "Email not found.";
        }

        $otp = rand(100000, 999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp_expiry'] = time() + 300; // 5 minutes

        // In production, send email here.
        return $otp;
    }

    // Verify OTP
    public function verifyOtp($otp)
    {
        if (
            isset($_SESSION['reset_otp']) &&
            $_SESSION['reset_otp'] == $otp &&
            time() < $_SESSION['otp_expiry']
        ) {

            $_SESSION['otp_verified'] = true;
            return true;
        }
        return "Invalid or expired OTP.";
    }

    // Reset Password
    public function resetPassword($password)
    {
        if (!isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
            return "Unauthorized access.";
        }

        $email = $_SESSION['reset_email'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            // Clear session vars related to reset
            unset($_SESSION['reset_otp']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['otp_expiry']);
            unset($_SESSION['otp_verified']);
            return true;
        }
        return "Error updating password.";
    }
}
?>