<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <section class="welcome-box shadow-sm p-4 mb-4">
        <h1 class="h3 fw-bold mb-2">Welcome back, <?= e($user['username']) ?>.</h1>
        <p class="mb-0 text-muted">Ryzop Care is a private space for HIV-related counselling support. Take your time, ask anything, and know that you are not alone.</p>
    </section>

    <section class="support-card shadow p-4 p-md-5 mb-4 text-center">
        <h2 class="h2 fw-bold">How can we support you today?</h2>
        <p class="lead mx-auto mb-4" style="max-width:640px">Whatever is on your mind &mdash; questions, worries or just the need to talk &mdash; you can share it here without judgement.</p>
        <a href="chat.php" class="btn btn-light btn-lg px-5"><i class="bi bi-chat-heart-fill me-2"></i>Start a Conversation</a>
    </section>

    <h2 class="h5 fw-semibold mb-3">Quick access</h2>
    <div class="row g-3">
        <div class="col-md-6 col-lg-3">
            <a class="quick-card p-4" href="knowledge.php">
                <div class="icon mb-2"><i class="bi bi-book"></i></div>
                <h3 class="h6 fw-bold">Knowledge Hub</h3>
                <p class="small text-muted mb-0">Plain-language HIV information.</p>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a class="quick-card p-4" href="conversations.php">
                <div class="icon mb-2"><i class="bi bi-clock-history"></i></div>
                <h3 class="h6 fw-bold">Previous Conversations</h3>
                <p class="small text-muted mb-0">Revisit your earlier conversations.</p>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a class="quick-card p-4" href="profile.php">
                <div class="icon mb-2"><i class="bi bi-person-circle"></i></div>
                <h3 class="h6 fw-bold">My Profile</h3>
                <p class="small text-muted mb-0">View your account details.</p>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a class="quick-card p-4" href="support.php">
                <div class="icon mb-2"><i class="bi bi-info-circle"></i></div>
                <h3 class="h6 fw-bold">Counselling Support Information</h3>
                <p class="small text-muted mb-0">Learn how Ryzop Care can help and where to find more support.</p>
            </a>
        </div>
    </div>

    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
