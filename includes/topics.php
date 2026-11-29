<?php
/**
 * Shared concept map for Ryzop Care.
 * Used by intent routing (what is the person talking about?) and by knowledge
 * retrieval (which related words should also count as a match?).
 * Patterns run against lower-cased text. This is a routing aid, not a clinical tool.
 */
function rc_topic_map(): array {
    return [
        'stigma' => [
            're' => '/\b(stigma\w*|discriminat\w*|reject\w*|jokes?|joking|mock\w*|laugh(ed|ing)? at|gossip\w*|insult\w*|tease[ds]?|teasing|treated (badly|differently)|judg\w*|shun\w*|isolat\w*|call(ed)? (me )?names|look down on|despise\w*|accept(ed|ance)?|accept me)\b/u',
            'terms' => ['stigma', 'discrimination', 'gossip', 'verbal stigma', 'dignity', 'rights', 'rejection', 'acceptance'],
        ],
        'disclosure' => [
            're' => '/\b(disclos\w*|tell(ing)? (him|her|them|my|anyone|someone|people|others|everyone)|how (do i|to|can i) tell|told (him|her|them|my)|finds? out|found out|know(s)? about my|share my status|my status|keep (it|this) (a )?secret|secret|hide (it|my)|hiding (it|my))\b/u',
            'terms' => ['disclosure', 'supported disclosure', 'trusted person', 'privacy', 'confidentiality', 'telling'],
        ],
        'relationships' => [
            're' => '/\b(girlfriend|boyfriend|partner|husband|wife|spouse|fianc\w*|relationship|dating|date someone|marry|marriage|married|sexual|sex|lover|love life)\b/u',
            'terms' => ['partner', 'relationship', 'partner notification', 'undetectable', 'serodiscordant', 'couple'],
        ],
        'family' => [
            're' => '/\b(family|parents?|mother|mum|mom|father|dad|siblings?|brother|sister|relatives?|children|child|kids?|son|daughter|community|friends?|church|neighbou?rs?|in-laws?)\b/u',
            'terms' => ['family', 'social support', 'treatment buddy', 'peer support', 'friends', 'community'],
        ],
        'fear_anxiety' => [
            're' => '/\b(scared|afraid|fear\w*|worr\w*|anxi\w*|panic\w*|nervous|terrified|frightened|stress\w*|overwhelm\w*)\b/u',
            'terms' => ['fear', 'anxiety', 'stress', 'coping', 'emotional wellbeing'],
        ],
        'loneliness' => [
            're' => '/\b(lonely|loneliness|alone|isolated|no one|nobody|no friends|left out)\b/u',
            'terms' => ['loneliness', 'isolation', 'peer support', 'support group', 'social support'],
        ],
        'low_mood' => [
            're' => '/\b(sad|sadness|depress\w*|crying|cry|hopeless\w*|giving up|give up|gave up|worthless|no point|empty|tired of|ashamed|shame\w*|guilt\w*|hate myself|motivat\w*|unmotivated|self[- ]?esteem|confidence|useless|burden)\b/u',
            'terms' => ['depression', 'hope', 'motivation', 'self-esteem', 'emotional wellbeing', 'coping', 'self-stigma'],
        ],
        'diagnosis' => [
            're' => '/\b(diagnos\w*|tested positive|positive result|just found out|newly|my results?|positive status|hiv[- ]positive|living with hiv|i have hiv|i\'?m positive|i am positive|found out i)\b/u',
            'terms' => ['diagnosis', 'coping', 'new diagnosis', 'psychosocial support', 'living with hiv'],
        ],
        'adherence' => [
            're' => '/\b(arvs?|art|antiretroviral\w*|pills?|medication|medicine|drugs|treatment|refill|missed (a )?dose|adheren\w*|viral load|clinic visits?|appointments?)\b/u',
            'terms' => ['adherence', 'treatment', 'antiretroviral therapy', 'viral load', 'treatment buddy', 'reminders'],
        ],
        'living_long' => [
            're' => '/\b(long life|live long|living long|life expectancy|normal life|how long (can|will|do)|will i die|going to die|die (soon|young|early)|my future|healthy life|full life|live a (full|normal|long|healthy))\b/u',
            'terms' => ['long healthy life', 'treatment', 'chronic condition', 'living with hiv', 'hope'],
        ],
        'prevention' => [
            're' => '/\b(prevent\w*|condoms?|prep|pep|protect (my|him|her|them|others)|transmi\w*|pass (it|hiv) (on|to)|infect (him|her|my|others|someone)|spread|catch hiv|get hiv)\b/u',
            'terms' => ['prevention', 'transmission', 'condoms', 'PrEP', 'PEP', 'undetectable'],
        ],
        'testing' => [
            're' => '/\b(hiv test\w*|test(ed|ing)? (for|positive|negative)|get tested|window period|self[- ]?test\w*|retest\w*|confirm\w* (my|the) (test|result))\b/u',
            'terms' => ['testing', 'confirmatory testing', 'window period', 'self-test'],
        ],
        'support_services' => [
            're' => '/\b(counsell?or|counsel\w*|support groups?|peer support|peers?|helpline|where can i (get|find)|health worker|therapy|therapist|psycholog\w*|psychiatr\w*|social worker|professional help|someone to talk to)\b/u',
            'terms' => ['counselling', 'psychosocial support', 'support group', 'referral', 'professional support'],
        ],
        'violence' => [
            're' => '/\b(beat(s|en|ing)? me|hit(s|ting)? me|abus\w*|violen\w*|threaten\w*|forced me|chased me|kicked me out|unsafe at home)\b/u',
            'terms' => ['gender-based violence', 'safety', 'support services', 'violence'],
        ],
        'hiv' => [
            're' => '/\b(hiv|aids|plhiv|plwha|positive status|virus)\b/u',
            'terms' => ['hiv', 'living with hiv'],
        ],
    ];
}

/** Return the topic keys whose patterns match the given text. */
function rc_detect_topics(string $text): array {
    $t = mb_strtolower($text);
    $found = [];
    foreach (rc_topic_map() as $key => $def) {
        if (preg_match($def['re'], $t)) $found[] = $key;
    }
    return $found;
}

/** Extra retrieval terms implied by the detected topics. */
function rc_topic_terms(array $topics): array {
    $map = rc_topic_map(); $terms = [];
    foreach ($topics as $t) foreach ($map[$t]['terms'] ?? [] as $term) $terms[] = mb_strtolower($term);
    return array_values(array_unique($terms));
}
