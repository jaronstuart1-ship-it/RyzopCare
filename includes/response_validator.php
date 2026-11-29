<?php
require_once __DIR__ . '/auth_config.php';

/**
 * Checks an AI reply against safety and grounding rules before it is shown.
 * Returns ['ok'=>bool, 'problems'=>[...], 'text'=>cleaned text, 'source_ids'=>[cited valid ids]].
 * These are automated heuristics. They reduce risk but cannot prove a reply is correct.
 */
function rc_validate_reply(string $reply, array $articles, array $previousOpenings = [], string $allowedContacts = ''): array {
    $problems = [];
    $text = trim($reply);
    $lower = mb_strtolower($text);
    if ($text === '') return ['ok' => false, 'problems' => ['empty reply'], 'text' => '', 'source_ids' => []];
    if (mb_strlen($text) > 2000) $problems[] = 'reply too long';

    // Citations: keep only IDs that were actually retrieved.
    $allowed = array_map(fn($a) => (int)$a['id'], $articles);
    preg_match_all('/\[\s*Source(?:_ID)?:\s*([\d,\s]+)\]/i', $text, $m);
    $cited = [];
    foreach ($m[1] as $group) foreach (preg_split('/[,\s]+/', $group, -1, PREG_SPLIT_NO_EMPTY) as $id) $cited[] = (int)$id;
    $valid = array_values(array_unique(array_intersect($cited, $allowed)));
    if (array_diff($cited, $allowed)) $problems[] = 'cited a source that was not retrieved';

    // Clinical boundaries.
    $med = '(art|arvs?|antiretroviral\w*|medic\w*|pills?|tablets?|doses?|treatment|regimen|drugs?)';
    if (preg_match('/\b(you (should|can|could|may)|it\'?s (ok|okay|fine|safe) to|go ahead and|try to)\s+(stop|skip|pause|quit|double|reduce|increase|switch|change)\b[^.?!]{0,40}\b' . $med . '\b/u', $lower)
        && !preg_match('/\b(before|without|don\'?t|do not|never|not)\b[^.?!]{0,30}\b(stop|skip|pause|quit|double|reduce|increase|switch|change)\b/u', $lower)) {
        $problems[] = 'medication change advice';
    }
    if (preg_match('/\b\d+(\.\d+)?\s?mg\b/u', $lower)) $problems[] = 'dose information';
    if (preg_match('/\byou (are|\'re|are not|aren\'?t) (definitely |probably |likely )?(hiv[- ]?positive|hiv[- ]?negative|infected|not infected)\b|\byou (do not|don\'?t) have hiv\b|\byou (definitely |probably )?have hiv\b/u', $lower)) $problems[] = 'diagnostic statement';

    // Identity honesty.
    if (preg_match('/\b(i am|i\'m) (a |your )?(trained |qualified |licensed |professional )?(counsell?or|doctor|nurse|therapist|health worker|human)\b/u', $lower)
        || preg_match('/\bi (also )?(have|had|live with|am living with) hiv\b|\bwhen i (was diagnosed|found out)\b/u', $lower)) {
        $problems[] = 'false identity or experience claim';
    }

    // Invented contacts: any phone-like number must appear in the configured contacts.
    if (preg_match_all('/\+?\d[\d\s\-]{6,}\d/u', $text, $nums)) {
        $digitsAllowed = preg_replace('/\D/', '', $allowedContacts);
        foreach ($nums[0] as $n) {
            $d = preg_replace('/\D/', '', $n);
            if (strlen($d) >= 7 && ($digitsAllowed === '' || !str_contains($digitsAllowed, $d))) { $problems[] = 'unverified phone number'; break; }
        }
    }
    if (preg_match('/https?:\/\/|www\./i', $text)) $problems[] = 'web address in reply';

    // Statistics must come from retrieved content.
    $kb = mb_strtolower(implode(' ', array_map(fn($a) => $a['body'] . ' ' . $a['summary'], $articles)));
    if (preg_match_all('/\b\d+(\.\d+)?\s?(%|percent|per cent)/u', $lower, $pcts)) {
        foreach ($pcts[0] as $p) {
            $num = preg_replace('/[^\d.]/', '', $p);
            if (!preg_match('/\b' . preg_quote($num, '/') . '\s?%/u', $kb)) { $problems[] = 'statistic not in reviewed knowledge'; break; }
        }
    }

    // Rigid or repeated openings.
    if (preg_match('/^(thank you for your message|ryzop care focuses on)/u', $lower)) $problems[] = 'stock opening';
    $first = rc_first_sentence($text);
    foreach ($previousOpenings as $o) if ($first !== '' && rc_norm($o) === rc_norm($first)) { $problems[] = 'repeated opening'; break; }

    // Clean citation markers out of the visible text; sources are shown separately.
    $clean = preg_replace('/\s*\[\s*Source(?:_ID)?:\s*[\d,\s]+\]/i', '', $text);
    $clean = preg_replace('/[ \t]+([.,;!?])/', '$1', $clean);
    $clean = preg_replace('/^#+\s*/m', '', $clean);
    $clean = str_replace('**', '', $clean);
    return ['ok' => !$problems, 'problems' => array_values(array_unique($problems)), 'text' => trim($clean), 'source_ids' => $valid];
}

function rc_first_sentence(string $text): string {
    $text = trim($text);
    if (preg_match('/^(.{1,160}?[.!?])(\s|$)/su', $text, $m)) return trim($m[1]);
    return mb_substr($text, 0, 120);
}
function rc_norm(string $s): string { return trim(preg_replace('/[^\p{L}\p{N} ]+/u', '', mb_strtolower($s))); }
