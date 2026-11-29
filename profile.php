<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();

$pageTitle = 'Profile';
$activeNav = 'profile';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-4" style="max-width:700px">
    <h1 class="h3 fw-bold mb-3">My Profile</h1>
    <div class="card shadow-sm"><div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-4">Username</dt><dd class="col-sm-8"><?= e($user['username']) ?></dd>
            <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($user['email']) ?></dd>
            <dt class="col-sm-4">Member since</dt><dd class="col-sm-8"><?= e(date('j F Y', strtotime($user['created_at']))) ?></dd>
            <dt class="col-sm-4">Last login</dt><dd class="col-sm-8"><?= $user['last_login_at'] ? e(date('j F Y, H:i', strtotime($user['last_login_at']))) : '&mdash;' ?></dd>
        </dl>
    </div></div>
    <p class="text-muted small mt-3">Profile editing and password change will be added later.</p>
    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
