<?php
session_start();
require_once 'config/config.php';
include 'partials/header.php';
?>

<div class="container py-5">
    <div class="row align-items-center reveal">
        <div class="col-md-6">
            <h1 class="mb-4">About Arogya</h1>
            <p class="lead">Arogya is a comprehensive mental health support platform designed to bridge the gap between
                you and professional care.</p>
            <p>Our mission is to make mental health resources accessible, affordable, and stigma-free. We believe that
                everyone deserves to feel good and live a fulfilling life.</p>
            <p>Whether you are dealing with stress, anxiety, depression, or just need someone to talk to, Arogya is here
                for you. We provide self-assessment tools, mood tracking, and direct access to qualified psychologists.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <div class="calm-emoji" role="img" aria-label="Calm smiley face">😌</div>
        </div>
    </div>
</div>

<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5 reveal">Our Values</h2>
        <div class="row reveal">
            <div class="col-md-4 text-center">
                <i class="fas fa-heart fa-2x text-primary mb-3"></i>
                <h4>Empathy</h4>
                <p>We approach every interaction with kindness and understanding.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-shield-alt fa-2x text-primary mb-3"></i>
                <h4>Privacy</h4>
                <p>Your data and conversations are secure and confidential.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-users fa-2x text-primary mb-3"></i>
                <h4>Community</h4>
                <p>We are building a supportive community for mental wellness.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>