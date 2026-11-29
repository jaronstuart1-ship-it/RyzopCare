<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();

// Delete a conversation (POST + CSRF, ownership enforced in the query)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (csrf_valid()) {
        db()->prepare('DELETE FROM conversations WHERE id = ? AND user_id = ?')
            ->execute([(int)($_POST['id'] ?? 0), $user['id']]);
        flash('success', 'Conversation deleted.');
    }
    redirect('conversations.php');
}

$st = db()->prepare('SELECT id, title, risk_level, updated_at FROM conversations WHERE user_id = ? ORDER BY updated_at DESC');
$st->execute([$user['id']]);
$conversations = $st->fetchAll();

$pageTitle = 'My Conversations';
$activeNav = 'conversations';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">My Conversations</h1>
        <a href="chat.php" class="btn btn-rc">Start a Conversation</a>
    </div>
    <?php if (!$conversations): ?>
        <div class="alert alert-light border">You have no conversations yet. When you start one, it will appear here.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($conversations as $c): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                    <a class="text-decoration-none flex-grow-1" href="chat.php?id=<?= (int)$c['id'] ?>">
                        <?= e($c['title']) ?>
                        <small class="text-muted ms-2"><?= e(date('j M Y, H:i', strtotime($c['updated_at']))) ?></small>
                    </a>
                    <form method="post" onsubmit="return confirm('Delete this conversation permanently?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button class="btn btn-outline-danger btn-sm" aria-label="Delete conversation"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
