<?php
require_once __DIR__ . '/includes/auth.php';
redirect_if_logged_in();

$error = null;
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    $password   = (string)($_POST['password'] ?? '');
    $remember   = !empty($_POST['remember']);

    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($identifier === '' || $password === '') {
        $error = 'Please enter your username or email and your password.';
    } elseif (too_many_attempts(strtolower($identifier))) {
        $error = 'Too many failed attempts. Please wait ' . config()['app']['lockout_minutes'] . ' minutes and try again.';
    } else {
        $st = db()->prepare('SELECT * FROM users WHERE lower(username) = lower(?) OR lower(email) = lower(?) LIMIT 1');
        $st->execute([$identifier, $identifier]);
        $user = $st->fetch();

        // Always run a hash check so response time doesn't reveal whether the account exists
        $hash = $user['password_hash'] ?? password_hash('dummy-password', PASSWORD_DEFAULT);
        if (password_verify($password, $hash) && $user) {
            clear_attempts(strtolower($identifier));
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            login_user($user);
            if ($remember) set_remember_cookie((int)$user['id']);
            redirect('dashboard.php');
        }
        record_failed_attempt(strtolower($identifier));
        $error = 'Invalid username/email or password.';
    }
}

$pageTitle = 'Log in';
$showNav = false;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid">
  <div class="row auth-wrap">
    <?php include __DIR__ . '/includes/auth_side.php'; ?>
    <div class="col-lg-7 auth-form-col d-flex align-items-center justify-content-center p-4">
      <div class="auth-card">
        <h1 class="h3 fw-bold mb-1">Welcome back</h1>
        <p class="text-muted mb-4">Log in to continue to your private support space.</p>

        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
        <?php if (!empty($flash)): ?><div class="alert alert-<?= e($flash[0]) ?>"><?= e($flash[1]) ?></div><?php endif; ?>

        <form method="post" action="login.php" class="needs-validation" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="identifier" class="form-label">Username or email</label>
            <input type="text" class="form-control" id="identifier" name="identifier" value="<?= e($identifier) ?>"
                   autocomplete="username" required autofocus>
            <div class="invalid-feedback">Please enter your username or email.</div>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
              <button class="btn btn-outline-secondary password-toggle" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
              <div class="invalid-feedback">Please enter your password.</div>
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
              <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <a href="forgot-password.php" class="small">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-rc w-100 py-2">Log in</button>
        </form>
        <p class="text-center mt-4 mb-0">New to Ryzop Care? <a href="signup.php">Create an account</a></p>
      </div>
    </div>
  </div>
</div>
<?php $extraScripts = ['assets/js/auth.js']; include __DIR__ . '/includes/footer.php'; ?>
