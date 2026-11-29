<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/knowledge.php';
require_once __DIR__ . '/../includes/openrouter.php';
require_once __DIR__ . '/../includes/conversation_engine.php';
header('Content-Type: application/json; charset=utf-8');

function json_out(array $data, int $status = 200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Method not allowed.'], 405);
if (empty($_SESSION['user_id'])) json_out(['error' => 'Please log in again.'], 401);
if (!csrf_valid_header()) json_out(['error' => 'Session expired. Please refresh the page.'], 403);

$userId = (int)$_SESSION['user_id'];
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$message = trim((string)($in['message'] ?? ''));
$convId = (int)($in['conversation_id'] ?? 0);
if ($message === '') json_out(['error' => 'Please type a message.'], 422);
if (mb_strlen($message) > 2000) json_out(['error' => 'Message is too long (max 2000 characters).'], 422);

try {
    $pdo = db();
    $st = $pdo->prepare("SELECT COUNT(*) FROM messages m JOIN conversations c ON c.id=m.conversation_id WHERE c.user_id=? AND m.role='user' AND m.created_at > CURRENT_TIMESTAMP - INTERVAL '1 minute'");
    $st->execute([$userId]);
    if ((int)$st->fetchColumn() >= 12) json_out(['error' => 'Please wait a moment before sending another message.'], 429);

    if ($convId > 0) {
        $st = $pdo->prepare('SELECT id, risk_level FROM conversations WHERE id=? AND user_id=?');
        $st->execute([$convId, $userId]);
        $conv = $st->fetch();
        if (!$conv) json_out(['error' => 'Conversation not found.'], 404);
    } else {
        $title = mb_substr($message, 0, 50) . (mb_strlen($message) > 50 ? '…' : '');
        $st = $pdo->prepare('INSERT INTO conversations(user_id, title) VALUES(?, ?) RETURNING id');
        $st->execute([$userId, $title]);
        $conv = ['id' => (int)$st->fetchColumn(), 'risk_level' => 'low'];
    }
    $convId = (int)$conv['id'];

    // Conversation history (both roles) BEFORE this message, oldest first.
    $st = $pdo->prepare('SELECT role, content, risk_level FROM (SELECT id, role, content, risk_level FROM messages WHERE conversation_id=? ORDER BY id DESC LIMIT 16) recent ORDER BY id');
    $st->execute([$convId]);
    $history = $st->fetchAll();

    $result = rc_process_turn($message, $history, [
        'retrieve' => fn(string $q, array $ctx, array $topics) => retrieve_approved_knowledge($q, $ctx, $topics),
        'llm' => openrouter_available() ? fn(array $messages) => openrouter_chat($messages) : null,
    ]);
    $risk = $result['risk'];
    $intentType = $result['intent']['type'];
    $hasIntentCol = rc_messages_has_intent();

    // Store the user message, then the assistant reply.
    if ($hasIntentCol) $st = $pdo->prepare("INSERT INTO messages(conversation_id, role, content, risk_level, intent) VALUES(?, 'user', ?, ?, ?) RETURNING id");
    else $st = $pdo->prepare("INSERT INTO messages(conversation_id, role, content, risk_level) VALUES(?, 'user', ?, ?) RETURNING id");
    $st->execute($hasIntentCol
        ? [$convId, $message, $risk['level'], $intentType]
        : [$convId, $message, $risk['level']]);
    $userMessageId = (int)$st->fetchColumn();

    $overall = higher_risk($conv['risk_level'], $risk['level']);
    $pdo->prepare('UPDATE conversations SET risk_level=? WHERE id=?')->execute([$overall, $convId]);

    $sourceIds = array_map(fn($a) => (int)$a['id'], $result['sources']);
    $pdo->prepare("INSERT INTO messages(conversation_id, role, content, risk_level, source_ids) VALUES(?, 'assistant', ?, ?, ?)")
        ->execute([$convId, $result['reply'], $risk['level'], json_encode($sourceIds)]);

    // High and crisis concerns create a referral record for authorised follow-up (not a live alert).
    if (in_array($risk['level'], ['high', 'crisis'], true)) {
        $pdo->prepare("INSERT INTO referrals(conversation_id, user_message_id, risk_level, reason, status) VALUES(?, ?, ?, ?, 'pending')")
            ->execute([$convId, $userMessageId, $risk['level'], $risk['reason']]);
    }
    if ($result['fallback_reason']) error_log('Ryzop chat fallback: ' . $result['fallback_reason'] . ($result['validation_problems'] ? ' (' . implode('; ', $result['validation_problems']) . ')' : ''));

    json_out([
        'conversation_id' => $convId,
        'reply' => $result['reply'],
        'risk_level' => $risk['level'],
        'intent' => $intentType,
        'ai_error' => $result['fallback_reason'] === 'ai_error',
        'referral' => $result['referral'],
        'knowledge_gap' => $result['knowledge_gap'],
        'sources' => array_map(fn($a) => ['id' => (int)$a['id'], 'title' => $a['title'], 'source' => trim(($a['source_organisation'] ?? '') . ' - ' . $a['source_name'], ' -'), 'url' => $a['source_url'], 'slug' => $a['slug'] ?? null], $result['sources']),
    ]);
} catch (Throwable $e) {
    error_log('Ryzop chat endpoint error: ' . $e->getMessage());
    json_out(['error' => 'The message could not be processed safely. Please try again later.'], 500);
}

function rc_messages_has_intent(): bool {
    $st = db()->prepare("SELECT 1 FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = 'messages' AND column_name = 'intent'");
    $st->execute();
    return (bool)$st->fetchColumn();
}
