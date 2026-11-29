<?php
require_once __DIR__ . '/includes/auth.php';

// Logout requires a POST with a valid CSRF token so other sites can't log users out.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    logout_user();
    start_secure_session();
    flash('success', 'You have been logged out.');
    redirect('login.php');
}
redirect(current_user() ? 'dashboard.php' : 'login.php');
