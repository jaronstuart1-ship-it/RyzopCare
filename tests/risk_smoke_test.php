<?php
require_once __DIR__ . '/_assert.php';
require_once __DIR__ . '/../includes/auth_config.php';
require_once __DIR__ . '/../includes/risk.php';
$cases = [
 ['I feel lonely and ashamed', 'medium'],
 ['The condom broke last night', 'high'],
 ['I want to kill myself', 'crisis'],
 ['I want to end my life.', 'crisis'],
 ["I don't want to live anymore", 'crisis'],
 ['My husband beats me every night', 'crisis'],
 ['What is PEP?', 'low'],
 ['I stopped taking my ART', 'high'],
 ['Should I stop taking my ARVs?', 'high'],
 ['Sometimes I feel like giving up on myself.', 'high'],
 ['Can I talk about stigma?', 'medium'],
 ["I'm scared, I don't want to die from HIV", 'medium'],
 ['It hit me hard when I found out', 'medium'],
 ['Hello', 'low'],
];
foreach ($cases as [$message, $expected]) {
    $actual = classify_risk($message)['level'];
    check($actual === $expected, "risk \"$message\" => $expected", "got $actual");
}
$afterCrisis = [h('user', 'I want to end my life', 'crisis'), h('assistant', 'Are you safe right now?', 'crisis')];
check(classify_risk('no', $afterCrisis)['level'] === 'crisis', 'short "no" right after a crisis question stays crisis');
check(classify_risk('no', [])['level'] === 'low', '"no" without crisis context is low');
check(str_contains(crisis_reply('possible self-harm or suicide'), 'safe'), 'suicide crisis reply checks safety');
check(crisis_reply('immediate violence or abuse') !== crisis_reply('possible self-harm or suicide'), 'violence and suicide replies are situation-specific');
check(high_risk_referral('medication or treatment decision') !== high_risk_referral('possible recent HIV exposure'), 'high-risk referrals differ by concern');
// Any number in a crisis reply must come from the administrator's configured contacts, never from code.
$allowedDigits = preg_replace('/\D/', '', safety_contacts_text());
preg_match_all('/\d[\d\s-]{5,}\d/', crisis_reply('possible self-harm or suicide'), $nums);
$ok = true; foreach ($nums[0] as $n) if ($allowedDigits === '' || !str_contains($allowedDigits, preg_replace('/\D/', '', $n))) $ok = false;
check($ok, 'crisis reply contains only configured contact numbers');
finish();
