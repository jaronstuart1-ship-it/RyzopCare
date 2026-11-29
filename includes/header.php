<?php
// Usage: set $pageTitle, $bodyClass, $activeNav before including. Set $showNav = false for auth pages.
$pageTitle = $pageTitle ?? 'Ryzop Care';
$showNav   = $showNav ?? true;
$active    = $activeNav ?? '';
$flash     = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Ryzop Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<?php if ($showNav): ?>
<nav class="navbar navbar-expand-lg rc-nav">
    <div class="container">
        <a class="navbar-brand rc-brand" href="dashboard.php"><i class="bi bi-heart-pulse-fill"></i> Ryzop Care</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php
                $items = ['dashboard' => ['dashboard.php', 'Dashboard'], 'conversations' => ['conversations.php', 'My Conversations'],
                          'knowledge' => ['knowledge.php', 'Knowledge Hub'],
                          'profile' => ['profile.php', 'Profile'], 'support' => ['support.php', 'Help/Support']];
                if (!empty($_SESSION['user_id'])) { try { $navRole = db()->prepare('SELECT role FROM users WHERE id=?'); $navRole->execute([$_SESSION['user_id']]); if (in_array($navRole->fetchColumn(), ['admin','counsellor'], true)) $items['review'] = ['knowledge-review.php', 'Review Knowledge']; } catch (Throwable $ignore) {} }
                foreach ($items as $key => [$href, $label]): ?>
                    <li class="nav-item"><a class="nav-link <?= ($active === $key || ($key === 'review' && $active === 'knowledge')) ? 'active' : '' ?>" href="<?= $href ?>"><?= $label ?></a></li>
                <?php endforeach; ?>
            </ul>
            <form method="post" action="logout.php" class="d-flex">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>
</nav>
<?php endif; ?>
<?php if ($flash && $showNav): ?>
    <div class="container mt-3"><div class="alert alert-<?= e($flash[0]) ?> mb-0"><?= e($flash[1]) ?></div></div>
<?php endif; ?>
