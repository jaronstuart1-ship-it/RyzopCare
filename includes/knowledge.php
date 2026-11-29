<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/topics.php';

/**
 * Knowledge Hub retrieval.
 * Only approved, active, not-outdated and not-past-review-date articles are ever loaded.
 * Ranking is lexical with concept expansion, phrase matching and conversation context.
 * (Embedding-based semantic search was not added: it would need an external embedding
 * service or extra infrastructure. The corpus is small, so this scoring is adequate.)
 */

/** SQL condition that limits articles to what may be shown to users and the AI. */
function kh_visible_sql(string $alias = ''): string {
    $p = $alias !== '' ? $alias . '.' : '';
    $sql = "{$p}approval_status='approved' AND {$p}is_active=1";
    if (kh_has_column('is_outdated')) $sql .= " AND {$p}is_outdated=0";
    if (kh_has_column('review_due_at')) $sql .= " AND ({$p}review_due_at IS NULL OR {$p}review_due_at >= CURRENT_DATE)";
    return $sql;
}

/** Lets the app keep working if the 2026-11 migration has not been run yet. */
function kh_has_column(string $column): bool {
    static $cols = null;
    if ($cols === null) {
        try {
            $st = db()->prepare("SELECT column_name FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = 'knowledge_articles'");
            $st->execute();
            $cols = $st->fetchAll(PDO::FETCH_COLUMN);
        }
        catch (Throwable $e) { $cols = []; }
    }
    return in_array($column, $cols, true);
}

function retrieve_approved_knowledge(string $question, array $contextMessages = [], array $topics = [], int $limit = 3): array {
    $cols = 'id, slug, title, category, summary, body, source_name, source_url, source_reference, publication_date, reviewed_at';
    if (kh_has_column('keywords')) $cols .= ', keywords';
    if (kh_has_column('source_organisation')) $cols .= ', source_organisation';
    $rows = db()->query("SELECT $cols FROM knowledge_articles WHERE " . kh_visible_sql() . ' LIMIT 1000')->fetchAll();
    return kh_rank_articles($rows, $question, $contextMessages, $topics, $limit);
}

/** Pure ranking function (unit-testable without a database). */
function kh_rank_articles(array $articles, string $question, array $contextMessages = [], array $topics = [], int $limit = 3): array {
    $qTerms = kh_terms($question);
    $topicTerms = rc_topic_terms($topics);
    $ctxTerms = array_values(array_diff(kh_terms(implode(' ', array_slice($contextMessages, -2))), $qTerms));
    $phrases = kh_bigrams($question);
    if (!$qTerms && !$topicTerms) return [];

    $ranked = [];
    foreach ($articles as $a) {
        $f = [
            'title' => mb_strtolower((string)$a['title']),
            'keywords' => mb_strtolower((string)($a['keywords'] ?? '')),
            'summary' => mb_strtolower((string)$a['summary']),
            'category' => mb_strtolower((string)$a['category']),
            'body' => mb_strtolower((string)$a['body']),
        ];
        $all = implode(' ', $f);
        $direct = 0.0; $score = 0.0;
        foreach ($qTerms as $term) {
            $s = 0.0;
            // Words that appear in almost every article ("hiv", "living") barely distinguish them.
            if (in_array($term, kh_generic_words(), true)) { if (kh_contains($all, $term)) $direct += 0.5; continue; }
            if (kh_contains($f['title'], $term)) $s += 4;
            if (kh_contains($f['keywords'], $term)) $s += 3;
            if (kh_contains($f['summary'], $term)) $s += 2;
            if (kh_contains($f['category'], $term)) $s += 2;
            if (kh_contains($f['body'], $term)) $s += 1;
            $direct += $s;
        }
        foreach (array_diff($topicTerms, ['hiv', 'living with hiv']) as $term) {
            if (kh_contains($f['keywords'], $term) || kh_contains($f['title'], $term) || kh_contains($f['category'], $term)) $direct += 1.5;
            elseif (kh_contains($f['body'], $term)) $direct += 0.5;
        }
        foreach ($phrases as $ph) if (str_contains($all, $ph)) $direct += 3;
        $score = $direct;
        foreach ($ctxTerms as $term) if (kh_contains($f['keywords'] . ' ' . $f['title'] . ' ' . $f['summary'], $term)) $score += 0.5;
        // Require a real match with the current message or its topics, not only with context.
        if ($direct >= 4) { $a['match_score'] = round($score, 2); $ranked[] = $a; }
    }
    usort($ranked, fn($x, $y) => $y['match_score'] <=> $x['match_score']);
    if (!$ranked) return [];
    $top = $ranked[0]['match_score'];
    $ranked = array_filter($ranked, fn($a) => $a['match_score'] >= $top * 0.45);
    return array_slice(array_values($ranked), 0, $limit);
}

function kh_stop_words(): array {
    return ['what','when','where','which','would','could','should','about','have','with','that','this','from','your','you','are','the','and','for','how','can','does','did','was','were','will','into','just','been','being','not','but','there','their','they','them','then','than','some','very','really','also','because','like','feel','feeling','think','know','want','need','people','person','someone','something','sometimes','thing','things','still','even','much','many','more','most','i\'m','its','it\'s','my','me','am','is','a','an','to','of','in','on','at','do','so','if','or','be','get','got','make','made','tell','said','say'];
}

/** Lower-cased content words, with a light stem so "rejected"/"rejection" meet "reject". */
function kh_terms(string $text): array {
    $words = preg_split('/[^\p{L}\p{N}\']+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);
    $stop = kh_stop_words(); $out = [];
    foreach ($words as $w) {
        $w = trim($w, "'");
        if (mb_strlen($w) < 3 && !in_array($w, ['hiv', 'art', 'arv', 'pep'], true)) continue;
        if (in_array($w, $stop, true)) continue;
        $out[] = kh_stem($w);
    }
    return array_values(array_unique($out));
}

function kh_stem(string $w): string {
    if (mb_strlen($w) <= 4) return $w;
    foreach (['ations','ation','ingly','ings','ing','ment','ness','ions','ion','ied','ies','ed','es','ly','s'] as $suf) {
        $len = mb_strlen($suf);
        if (mb_strlen($w) - $len >= 4 && mb_substr($w, -$len) === $suf) return mb_substr($w, 0, mb_strlen($w) - $len);
    }
    return $w;
}

/** Word-boundary-ish containment so "art" does not match "partner". */
function kh_contains(string $hay, string $term): bool {
    if ($term === '' || $hay === '') return false;
    return (bool)preg_match('/(?<![\p{L}\p{N}])' . preg_quote($term, '/') . '/u', $hay);
}

function kh_generic_words(): array { return ['hiv', 'aids', 'living', 'live', 'person', 'positive', 'status', 'plhiv']; }

function kh_bigrams(string $text): array {
    $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY);
    $skip = array_merge(kh_stop_words(), kh_generic_words()); $out = [];
    for ($i = 0; $i < count($words) - 1; $i++) {
        if (in_array($words[$i], $skip, true) || in_array($words[$i + 1], $skip, true)) continue;
        if (mb_strlen($words[$i] . $words[$i + 1]) < 7) continue;
        $out[] = $words[$i] . ' ' . $words[$i + 1];
    }
    return array_values(array_unique($out));
}

/** Knowledge context passed to the AI, with source metadata. */
function knowledge_context(array $articles): string {
    $parts = [];
    foreach ($articles as $a) {
        $src = trim(($a['source_organisation'] ?? '') . ' - ' . $a['source_name'], ' -');
        if (!empty($a['publication_date'])) $src .= ' (' . $a['publication_date'] . ')';
        $parts[] = '[SOURCE_ID: ' . $a['id'] . '] ' . $a['title'] . "\nSource: " . $src . "\n" . $a['body'];
    }
    return implode("\n\n---\n\n", $parts);
}
