<?php
session_start();
require_once 'config/config.php';
include 'partials/header.php';
?>

<!-- Hero Section -->
<header class="hero-section text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 mb-4 fw-bold text-dark">Your Journey to <span class="text-primary">Mental
                        Wellness</span> Starts Here</h1>
                <p class="lead text-muted mb-5">Arogya provides a safe space for self-assessment, professional
                    counseling, and emotional support. You are not alone.</p>

                <div class="d-flex justify-content-center gap-3">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo BASE_URL; ?>/auth/register.php"
                            class="btn btn-primary btn-lg px-5 shadow-sm">Join Now</a>
                        <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn-outline-primary btn-lg px-5">Learn
                            More</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/dashboard/user_dashboard.php"
                            class="btn btn-primary btn-lg px-5 shadow-sm">Go to Dashboard</a>
                    <?php endif; ?>
                </div>
</header>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="fw-bold">How We Help</h2>
            <p class="text-muted">Comprehensive tools for your mental health journey</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-clipboard-check fa-3x text-primary"></i>
                        </div>
                        <h4 class="card-title mb-3">Self-Screening</h4>
                        <p class="card-text text-muted">Take clinically validated tests (PHQ-9, GAD-7) to understand
                            your mental state better.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-3x text-secondary"
                                style="color: var(--secondary-color) !important;"></i>
                        </div>
                        <h4 class="card-title mb-3">Expert Counseling</h4>
                        <p class="card-text text-muted">Connect with licensed psychologists for professional therapy
                            sessions.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-robot fa-3x text-warning"
                                style="color: var(--accent-color) !important;"></i>
                        </div>
                        <h4 class="card-title mb-3">AI Support</h4>
                        <p class="card-text text-muted">Chat with our AI companion anytime for immediate emotional
                            support and guidance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light rounded-5 m-3 reveal">
    <div class="container text-center">
        <h2 class="mb-4">Ready to take the first step?</h2>
        <p class="lead text-muted mb-4">Join our community and prioritize your mental health today.</p>
        <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-primary btn-lg px-5">Get Started Free</a>
    </div>
</section>

<?php include 'partials/footer.php'; ?>