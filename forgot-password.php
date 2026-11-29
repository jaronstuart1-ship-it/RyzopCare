<?php
require_once __DIR__ . '/includes/auth.php';
redirect_if_logged_in();

// Placeholder: password reset emails will be implemented later.
// The response is intentionally identical whether or not the email exists.
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $sent = true;
}

$pageTitle = 'Forgot password';
$showNav = false;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid">
  <div class="row auth-wrap">
    <?php include __DIR__ . '/includes/auth_side.php'; ?>
    <div class="col-lg-7 auth-form-col d-flex align-items-center justify-content-center p-4">
      <div class="auth-card">
        <h1 class="h3 fw-bold mb-1">Forgot your password?</h1>
        <p class="text-muted mb-4">Enter your email and we'll send reset instructions.</p>
        <?php if ($sent): ?>
          <div class="alert alert-info">If an account exists for that email, reset instructions will be sent. (Email delivery is not yet enabled in this build.)</div>
        <?php endif; ?>
        <form method="post" action="forgot-password.php">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <button type="submit" class="btn btn-rc w-100 py-2">Send reset link</button>
        </form>
        <p class="text-center mt-4 mb-0"><a href="login.php">Back to login</a></p>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
