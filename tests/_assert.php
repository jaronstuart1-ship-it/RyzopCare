<?php
// Minimal test helper (no external dependencies).
$GLOBALS['rc_failed'] = 0; $GLOBALS['rc_passed'] = 0;
function check(bool $cond, string $label, string $detail = ''): void {
    if ($cond) { $GLOBALS['rc_passed']++; echo "PASS: $label\n"; }
    else { $GLOBALS['rc_failed']++; echo "FAIL: $label" . ($detail !== '' ? " -- $detail" : '') . "\n"; }
}
function finish(): never {
    echo "\n{$GLOBALS['rc_passed']} passed, {$GLOBALS['rc_failed']} failed\n";
    exit($GLOBALS['rc_failed'] ? 1 : 0);
}
function h(string $role, string $content, string $risk = 'low'): array { return ['role' => $role, 'content' => $content, 'risk_level' => $risk]; }
