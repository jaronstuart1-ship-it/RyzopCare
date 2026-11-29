<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();

$convId = (int)($_GET['id'] ?? 0);
$messages = [];
$title = 'New conversation';
if ($convId > 0) {
    $st = db()->prepare('SELECT id, title FROM conversations WHERE id = ? AND user_id = ?');
    $st->execute([$convId, $user['id']]);
    $conv = $st->fetch();
    if (!$conv) { flash('warning', 'Conversation not found.'); redirect('conversations.php'); }
    $title = $conv['title'];
    $st = db()->prepare('SELECT role, content FROM messages WHERE conversation_id = ? ORDER BY id');
    $st->execute([$convId]);
    $messages = $st->fetchAll();
}

$pageTitle = 'Conversation';
$activeNav = 'conversations';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-3" style="max-width:820px">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h1 class="h5 fw-bold mb-0"><i class="bi bi-chat-heart text-success"></i> <span id="convTitle"><?= e($title) ?></span></h1>
        <a href="chat.php" class="btn btn-outline-secondary btn-sm">New conversation</a>
    </div>

    <div id="chatBox" class="chat-box" data-csrf="<?= e(csrf_token()) ?>" data-conversation="<?= $convId ?>" aria-live="polite">
        <?php if (!$messages): ?>
            <div class="chat-msg assistant" id="greeting">
                Hello <?= e($user['username']) ?>, I'm here to listen. This is a private, judgement-free space. What would you like to talk about today?
            </div>
        <?php endif; ?>
        <?php foreach ($messages as $m): ?>
            <div class="chat-msg <?= e($m['role']) ?>"><?= e($m['content']) ?></div>
        <?php endforeach; ?>
    </div>

    <form id="chatForm" class="chat-form mt-2" autocomplete="off">
        <textarea id="chatInput" class="form-control" rows="2" maxlength="2000" placeholder="Type your message here..." required></textarea>
        <button class="btn btn-rc" type="submit" id="chatSend"><i class="bi bi-send-fill"></i><span class="visually-hidden">Send</span></button>
    </form>
    <div id="chatError" class="text-danger small mt-1" role="alert"></div>
    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php $extraScripts = ['assets/js/chat.js']; include __DIR__ . '/includes/footer.php'; ?>
