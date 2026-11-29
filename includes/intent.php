<?php
require_once __DIR__ . '/auth_config.php';
require_once __DIR__ . '/topics.php';

/**
 * Context-aware intent routing. Not a clinical or diagnostic classifier.
 *
 * $history: earlier messages in this conversation, oldest first, each ['role'=>..,'content'=>..].
 * Returns:
 *   type     greeting | gratitude | closing | acknowledgement | support | information_question |
 *            clinical_question | follow_up | out_of_scope | general
 *   topics   topic keys (see topics.php), including topics inherited from context for follow-ups
 *   in_scope whether the message belongs to Ryzop Care's counselling scope
 *
 * Key design choice: ambiguous messages are NOT treated as out of scope. Only clearly
 * unrelated requests with no emotional, relational or HIV signal are routed as out_of_scope.
 */
function classify_intent(string $text, array $history = []): array {
    $t = mb_strtolower(trim($text));
    $t = preg_replace('/\s+/u', ' ', $t);
    $words = preg_split('/\s+/u', $t, -1, PREG_SPLIT_NO_EMPTY);
    $wordCount = count($words);
    $topics = rc_detect_topics($t);
    $hasPriorScope = rc_history_in_scope($history);
    $isQuestion = str_contains($t, '?') || preg_match('/^(what|how|can|could|is|are|does|do|will|would|should|why|when|where|who|which)\b/u', $t);

    $greeting = '/^(hi|hello|helo|hallo|hey|hey there|hiya|greetings|good (morning|afternoon|evening|day)|oli otya|wasuze otya|how are you( doing)?( today)?|how\'?s it going|hi there|hello there)([\s,]+(ryzop( care)?|there|friend))?[\s\p{P}]*$/u';
    if (preg_match($greeting, $t)) {
        return rc_intent('greeting', [], true, 'ordinary greeting', ['asks_how_are_you' => (bool)preg_match('/how are you|how\'?s it going/u', $t)]);
    }

    $hasSubstance = (bool)array_diff($topics, ['hiv']);
    if (!$hasSubstance && $wordCount <= 14 && preg_match('/^(ok(ay)?[, ]+)?(thanks?|thank you|thank u|thanks a lot|many thanks|i appreciate (it|that|you|this)|appreciate (it|that|you)|that (really )?help(s|ed)|this (really )?help(s|ed)|webale)\b/u', $t)) {
        return rc_intent('gratitude', [], true, 'appreciation');
    }
    if (!$hasSubstance && $wordCount <= 12 && preg_match('/^(ok(ay)?[, ]+)?(bye|goodbye|good night|see you|talk (to you )?later|i have to go|i need to go|i\'?ll go now|that\'?s all|i\'?m done|take care)\b/u', $t)) {
        return rc_intent('closing', [], true, 'closing message');
    }
    if (preg_match('/^(ok(ay)?|alright|sure|yes|yeah|yep|no|nope|hmm+|mm+|i see|fine|cool|right|not really|maybe|i don\'?t know|idk)[\s\p{P}]*$/u', $t)) {
        // Meaning depends entirely on the previous turn, so keep conversational context.
        return rc_intent('acknowledgement', rc_recent_topics($history), true, 'short reply that depends on context');
    }

    // Clinical decisions or interpretation - handled with safety rules (risk.php also screens these).
    if (preg_match('/\b(should i|can i|is it (ok|okay|safe|fine) (to|if i)|do i need to)\s+(stop|quit|pause|skip|change|switch|start|double|reduce|increase|take a break from)\b/u', $t)
        || preg_match('/\b(do i have hiv|am i (hiv )?positive|am i infected|what does my (result|test|viral load|cd4)|my (viral load|cd4) (is|was|came)|interpret my|which (drug|medicine|arv) should|what dose)\b/u', $t)) {
        return rc_intent('clinical_question', array_values(array_unique(array_merge($topics, ['adherence']))), true, 'clinical decision or interpretation request');
    }

    if ($topics) {
        $factual = array_intersect($topics, ['living_long', 'prevention', 'testing', 'hiv', 'adherence']);
        $emotional = array_intersect($topics, ['fear_anxiety', 'loneliness', 'low_mood', 'stigma', 'disclosure', 'relationships', 'family', 'violence']);
        $type = ($isQuestion && $factual && !$emotional) ? 'information_question' : 'support';
        if ($hasPriorScope && $wordCount <= 14 && rc_refers_back($t)) $type = 'follow_up';
        $merged = $type === 'follow_up' ? array_values(array_unique(array_merge($topics, rc_recent_topics($history)))) : $topics;
        return rc_intent($type, $merged, true, 'HIV-related, emotional or psychosocial concern');
    }

    $offTopic = '/\b(football|soccer|match(es)?|premier league|champions league|world cup|fixture|score(s|d)?|goal(s)?|bet(ting)?|lottery|weather|forecast|recipe|cook(ing)?|movie|film|music|song|lyrics|celebrity|politic\w*|election|president|parliament|math\w*|algebra|equation|calculus|homework|essay|code|coding|programming|python|javascript|php|html|bitcoin|crypto\w*|stock(s)?|forex|exchange rate|laptop|smartphone|iphone|android|translate|capital (city )?of|history of|who won|who will win|joke|riddle)\b/u';
    if (preg_match($offTopic, $t)) {
        return rc_intent('out_of_scope', [], false, 'clearly unrelated topic');
    }

    if ($hasPriorScope) {
        // "What should I do?", "I don't know how..." - interpret against the conversation.
        return rc_intent('follow_up', rc_recent_topics($history), true, 'follow-up interpreted in conversation context');
    }

    // Unclear and no context: let the assistant respond naturally and invite the person to say more.
    return rc_intent('general', [], true, 'unclear message without earlier context');
}

function rc_intent(string $type, array $topics, bool $inScope, string $reason, array $extra = []): array {
    return array_merge(['type' => $type, 'topics' => array_values($topics), 'in_scope' => $inScope, 'reason' => $reason], $extra);
}

/** Pronouns and short follow-up forms that refer to something said earlier. */
function rc_refers_back(string $t): bool {
    return (bool)preg_match('/\b(they|them|their|he|him|she|her|it|that|this|those|what should i do|what can i do|what do i do|what if|how do i|how can i|will they|would they|i don\'?t know how|what now|then what|i am scared|i\'?m scared|i am afraid|i\'?m afraid)\b/u', $t);
}

/** True when an earlier user message in this conversation was within counselling scope. */
function rc_history_in_scope(array $history): bool {
    foreach (array_slice($history, -10) as $m) {
        if (($m['role'] ?? '') !== 'user') continue;
        if (rc_detect_topics((string)$m['content'])) return true;
    }
    return false;
}

/** Topics from the most recent user messages (latest first) for context carry-over. */
function rc_recent_topics(array $history, int $userTurns = 3): array {
    $topics = []; $seen = 0;
    foreach (array_reverse($history) as $m) {
        if (($m['role'] ?? '') !== 'user') continue;
        $topics = array_merge($topics, rc_detect_topics((string)$m['content']));
        if (++$seen >= $userTurns) break;
    }
    return array_values(array_unique($topics));
}
