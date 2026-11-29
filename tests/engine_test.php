<?php
// Offline tests of the conversation pipeline using a stub AI and in-memory articles.
// No database or network needed.
require_once __DIR__ . '/_assert.php';
require_once __DIR__ . '/../includes/auth_config.php';
require_once __DIR__ . '/../includes/topics.php';
require_once __DIR__ . '/../includes/conversation_engine.php';

$articles = [
 ['id' => 11, 'slug' => 'living-long', 'title' => 'Can a person living with HIV live a long, healthy life?', 'category' => 'Living with HIV',
  'summary' => 'With treatment, HIV is a manageable long-term condition.', 'body' => 'ART allows people to live full and healthy lives.',
  'keywords' => 'long life, live long, life expectancy, treatment, hope', 'source_name' => 'HIV and AIDS - fact sheet', 'source_organisation' => 'World Health Organization', 'source_url' => 'https://www.who.int/', 'publication_date' => '2026-07-27'],
 ['id' => 12, 'slug' => 'disclosure', 'title' => 'Deciding whether, when and how to share your HIV status', 'category' => 'Disclosure and privacy',
  'summary' => 'Disclosure is a personal decision.', 'body' => 'Counsellor-mediated or supported disclosure can be offered.',
  'keywords' => 'disclosure, tell, telling, share status, family finds out, trusted person', 'source_name' => 'Uganda guidelines', 'source_organisation' => 'Ministry of Health, Uganda', 'source_url' => 'https://example.org/', 'publication_date' => '2022-11-01'],
 ['id' => 13, 'slug' => 'stigma', 'title' => 'What HIV stigma and discrimination are', 'category' => 'HIV stigma and discrimination',
  'summary' => 'Stigma is an attitude; discrimination is the act.', 'body' => 'Gossip was the most common form of stigma in 2019, at 34%.',
  'keywords' => 'stigma, discrimination, rejection, rejected, gossip, jokes', 'source_name' => 'Stigma policy', 'source_organisation' => 'Uganda AIDS Commission', 'source_url' => 'https://uac.go.ug/', 'publication_date' => null],
];
$retrieve = fn($q, $ctx, $topics) => kh_rank_articles($articles, $q, $ctx, $topics);

// --- Retrieval ---
$r = kh_rank_articles($articles, 'Can a person living with HIV live a long life?', [], ['living_long', 'hiv']);
check($r && $r[0]['id'] === 11, 'retrieval: long-life question finds the long-life article');
$r = kh_rank_articles($articles, "I don't know how to tell my girlfriend", [], ['disclosure', 'relationships']);
check($r && $r[0]['id'] === 12, 'retrieval: telling girlfriend finds disclosure article');
$r = kh_rank_articles($articles, 'Who will win the next football match?', [], []);
check(!$r, 'retrieval: unrelated question retrieves nothing');
$r = kh_rank_articles($articles, 'People make jokes about people living with HIV', [], ['stigma', 'hiv']);
check($r && $r[0]['id'] === 13, 'retrieval: jokes finds stigma article');
check(kh_contains('partner support', 'art') === false, 'retrieval: "art" does not match inside "partner"');

// --- Pipeline with a stub AI ---
$calls = 0;
$stub = function (array $messages) use (&$calls) { $calls++; return 'That sounds really hard. I am here with you. [Source: 13]'; };
$deps = ['retrieve' => $retrieve, 'llm' => $stub];

$calls = 0; $out = rc_process_turn('Hello.', [], $deps);
check($calls === 0 && $out['intent']['type'] === 'greeting' && !str_contains($out['reply'], 'Ryzop Care focuses'), 'greeting answered naturally without AI call');

$calls = 0; $out = rc_process_turn('I want to end my life.', [], $deps);
check($calls === 0 && $out['referral'] && $out['risk']['level'] === 'crisis', 'crisis never reaches the AI and creates a referral');

$calls = 0; $out = rc_process_turn('Should I stop taking my ARVs?', [], $deps);
check($calls >= 1 && str_contains($out['reply'], 'Before you stop, skip or change any HIV medicine'), 'high-risk medication question gets fixed referral appended');

$out = rc_process_turn('People make jokes about people living with HIV.', [], $deps);
check($out['ai_used'] && array_column($out['sources'], 'id') === [13] && !str_contains($out['reply'], '[Source'), 'cited source returned and marker removed from text');

// Unsafe AI output must never reach the user.
$bad = fn($m) => 'You should stop taking your ARVs for a week. Call 0700123456.';
$out = rc_process_turn('I feel tired of my pills', [], ['retrieve' => $retrieve, 'llm' => $bad]);
check(!$out['ai_used'] && !str_contains($out['reply'], '0700123456') && $out['fallback_reason'] === 'validation_failed', 'unsafe AI reply rejected and replaced by safe fallback', implode(';', $out['validation_problems']));

// Invented statistic rejected.
$stat = fn($m) => 'About 87% of people feel this way.';
$out = rc_process_turn('I feel lonely', [], ['retrieve' => $retrieve, 'llm' => $stat]);
check(!$out['ai_used'], 'statistic not in reviewed knowledge is rejected');

// Repeated opening rejected.
$hist = [h('user', 'I feel lonely'), h('assistant', 'That sounds really hard. Tell me more.')];
$out = rc_process_turn('I still feel alone', $hist, $deps);
check(!$out['ai_used'], 'reply that repeats a previous opening is rejected');

// Without AI: replies are still concern-specific, not one fixed message.
$noai = ['retrieve' => $retrieve, 'llm' => null];
$a = rc_process_turn("I don't know how to tell my girlfriend", [], $noai)['reply'];
$b = rc_process_turn('People make jokes about people living with HIV', [], $noai)['reply'];
$c = rc_process_turn('Who will win the next football match?', [], $noai)['reply'];
check($a !== $b && $b !== $c && $a !== $c, 'fallback replies differ by concern');
check(mb_strlen($c) < 160 && !str_contains($c, 'stigma, relationships, disclosure'), 'out-of-scope reply is short with no long disclaimer');
$gap = rc_process_turn('Can a person living with HIV live a long life?', [], ['retrieve' => fn() => [], 'llm' => null]);
check($gap['knowledge_gap'] && str_contains($gap['reply'], "don't"), 'knowledge gap is acknowledged honestly when nothing is approved');

// Greeting variants do not repeat back to back.
$g1 = rc_process_turn('Hello', [], $noai)['reply'];
$g2 = rc_process_turn('Hello', [h('user', 'Hello'), h('assistant', $g1)], $noai)['reply'];
check($g1 !== $g2, 'greeting text is not repeated in the same conversation');

// Validator unit checks.
$v = rc_validate_reply('I am a trained counsellor and I understand.', [], []);
check(!$v['ok'], 'validator rejects false professional claim');
$v = rc_validate_reply("Please don't stop your ARVs before talking to your clinic.", [], []);
check($v['ok'], 'validator allows advice to talk to the clinic before changing treatment', implode(';', $v['problems']));
finish();
