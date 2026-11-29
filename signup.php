<?php
require_once __DIR__ . '/includes/auth.php';
redirect_if_logged_in();

$errors = [];
$username = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $email    = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $confirm  = (string)($_POST['confirm_password'] ?? '');

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3-30 characters: letters, numbers, dot, dash or underscore.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors[] = 'Password must be at least 8 characters and include a letter and a number.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if (!$errors) {
            $st = db()->prepare('SELECT username, email FROM users WHERE lower(username) = lower(?) OR lower(email) = lower(?)');
            $st->execute([$username, $email]);
            foreach ($st->fetchAll() as $row) {
                if (strcasecmp($row['username'], $username) === 0) $errors[] = 'That username is already taken.';
                if ($row['email'] === $email) $errors[] = 'An account with that email already exists.';
            }
        }
        if (!$errors) {
            try {
                db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?,?,?)')
                    ->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
                flash('success', 'Account created. Please log in.');
                redirect('login.php');
            } catch (PDOException $ex) {
                $errors[] = 'That username or email is already registered.'; // race condition on unique keys
            }
        }
    }
}

$pageTitle = 'Create account';
$showNav = false;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid">
  <div class="row auth-wrap">
    <?php include __DIR__ . '/includes/auth_side.php'; ?>
    <div class="col-lg-7 auth-form-col d-flex align-items-center justify-content-center p-4">
      <div class="auth-card">
        <h1 class="h3 fw-bold mb-1">Create your account</h1>
        <p class="text-muted mb-4">Join Ryzop Care. You don't need to use your real name.</p>

        <?php if ($errors): ?>
          <div class="alert alert-danger" role="alert"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <form method="post" action="signup.php" class="needs-validation" novalidate>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= e($username) ?>"
                   pattern="[A-Za-z0-9_.\-]{3,30}" autocomplete="username" required>
            <div class="invalid-feedback">3-30 characters: letters, numbers, . - or _</div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
            <div class="invalid-feedback">Please enter a valid email address.</div>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="password" name="password" minlength="8"
                     pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" autocomplete="new-password" required>
              <button class="btn btn-outline-secondary password-toggle" type="button" data-toggle-password="#password" aria-label="Show password"><i class="bi bi-eye"></i></button>
              <div class="invalid-feedback">At least 8 characters, with a letter and a number.</div>
            </div>
          </div>
          <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
            <div class="invalid-feedback">Passwords must match.</div>
          </div>
          <button type="submit" class="btn btn-rc w-100 py-2">Create account</button>
        </form>
        <p class="text-center mt-4 mb-0">Already have an account? <a href="login.php">Log in</a></p>
      </div>
    </div>
  </div>
</div>
<?php $extraScripts = ['assets/js/auth.js']; include __DIR__ . '/includes/footer.php'; ?>
