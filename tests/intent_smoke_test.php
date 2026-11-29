<?php
require_once __DIR__ . '/_assert.php';
require_once __DIR__ . '/../includes/intent.php';

$hiv = [h('user', 'I am HIV positive and I am afraid people will reject me.'), h('assistant', 'That sounds like a difficult thing to carry.')];
$cases = [
 // [message, history, expected type, expected in_scope]
 ['Hello.', [], 'greeting', true],
 ['Good morning', [], 'greeting', true],
 ['How are you?', [], 'greeting', true],
 ['Thank you, that helps', $hiv, 'gratitude', true],
 ['Bye, take care', $hiv, 'closing', true],
 ['I am afraid people will reject me because I have HIV.', [], 'support', true],
 ['I feel worried about living with HIV', [], 'support', true],
 ['What is HIV stigma?', [], 'support', true],
 ['People make jokes about people living with HIV.', [], 'support', true],
 ['Sometimes I feel like giving up on myself.', [], 'support', true],
 ['I am scared.', [], 'support', true],
 ['Can a person living with HIV live a long life?', [], 'information_question', true],
 ['Should I stop taking my ARVs?', [], 'clinical_question', true],
 ['Who will win the next football match?', [], 'out_of_scope', false],
 ['Can you solve this algebra equation?', [], 'out_of_scope', false],
 // Follow-ups must be read in context, not rejected as unrelated.
 ['What should I do?', $hiv, 'follow_up', true],
 ['Will they accept me?', $hiv, 'follow_up', true],
 ["I don't know how to tell them.", $hiv, 'follow_up', true],
 ['I am scared.', $hiv, 'follow_up', true],
 ['What if my family finds out?', $hiv, 'follow_up', true],
 ['ok', $hiv, 'acknowledgement', true],
 ['What should I do?', [], 'general', true],
];
foreach ($cases as [$msg, $hist, $type, $scope]) {
    $r = classify_intent($msg, $hist);
    check($r['type'] === $type && $r['in_scope'] === $scope, sprintf('intent "%s"%s => %s', $msg, $hist ? ' (with context)' : '', $type), 'got ' . $r['type'] . ' in_scope=' . var_export($r['in_scope'], true));
}
$r = classify_intent('Will they accept me?', $hiv);
check(in_array('stigma', $r['topics'], true), 'follow-up inherits topics from context', implode(',', $r['topics']));
finish();
