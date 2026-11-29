<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/knowledge.php';
$user = require_login();

$slug = (string)($_GET['slug'] ?? '');
$article = null;
if ($slug !== '') {
    $st = db()->prepare("SELECT * FROM knowledge_articles WHERE slug = ? AND " . kh_visible_sql());
    $st->execute([$slug]);
    $article = $st->fetch() ?: null;
}

$q   = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));
$articles = [];
$categories = [];
if (!$article) {
    $categories = db()->query("SELECT DISTINCT category FROM knowledge_articles WHERE " . kh_visible_sql() . " ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    $sql = "SELECT slug, category, title, summary FROM knowledge_articles WHERE " . kh_visible_sql();
    $params = [];
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $sql .= ' AND (title LIKE ? OR summary LIKE ? OR body LIKE ?)';
        array_push($params, $like, $like, $like);
    }
    if ($cat !== '') { $sql .= ' AND category = ?'; $params[] = $cat; }
    $st = db()->prepare($sql . ' ORDER BY category, title');
    $st->execute($params);
    $articles = $st->fetchAll();
}

$pageTitle = $article ? $article['title'] : 'Knowledge Hub';
$activeNav = 'knowledge';
include __DIR__ . '/includes/header.php';
?>
<main class="container py-4" style="max-width:900px">
<?php if ($article): ?>
    <a href="knowledge.php" class="small"><i class="bi bi-arrow-left"></i> All articles</a>
    <span class="badge bg-info text-dark ms-2"><?= e($article['category']) ?></span>
    <h1 class="h3 fw-bold mt-2 mb-3"><?= e($article['title']) ?></h1>
    <div class="card shadow-sm"><div class="card-body">
        <?php foreach (preg_split('/\R{2,}/', $article['body']) as $para): ?>
            <p><?= e(trim($para)) ?></p>
        <?php endforeach; ?>
    </div></div>
    <?php if (!empty($article['source_name'])): ?><p class="small text-muted mt-3">Reviewed source: <?= e($article['source_name']) ?><?php if (!empty($article['source_url'])): ?> · <a href="<?= e($article['source_url']) ?>" target="_blank" rel="noopener noreferrer">Open source</a><?php endif; ?><?php if (!empty($article['reviewed_at'])): ?> · Reviewed <?= e($article['reviewed_at']) ?><?php endif; ?></p><?php endif; ?>
    <div class="mt-3"><a href="chat.php" class="btn btn-rc"><i class="bi bi-chat-heart"></i> Talk to Ryzop Care about this</a></div>
<?php else: ?>
    <h1 class="h3 fw-bold mb-1">Knowledge Hub</h1>
    <p class="text-muted">Reliable, plain-language information about HIV. This is general information, not medical advice.</p>
    <form class="row g-2 mb-4" method="get">
        <div class="col-md-6"><input type="search" name="q" class="form-control" placeholder="Search articles..." value="<?= e($q) ?>"></div>
        <div class="col-md-3">
            <select name="cat" class="form-select">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?><option <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-rc w-100">Search</button></div>
    </form>
    <?php if (!$articles): ?>
        <div class="alert alert-light border">No articles matched your search.</div>
    <?php endif; ?>
    <div class="row g-3">
        <?php foreach ($articles as $a): ?>
            <div class="col-md-6">
                <a class="kh-card p-3" href="knowledge.php?slug=<?= e(urlencode($a['slug'])) ?>">
                    <span class="badge bg-info text-dark mb-2"><?= e($a['category']) ?></span>
                    <h2 class="h6 fw-bold"><?= e($a['title']) ?></h2>
                    <p class="small text-muted mb-0"><?= e($a['summary']) ?></p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
    <?php include __DIR__ . '/includes/privacy_notice.php'; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
