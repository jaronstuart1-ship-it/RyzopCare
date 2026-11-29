<?php
require_once __DIR__ . '/auth_config.php';
const RISK_ORDER = ['low'=>0,'medium'=>1,'high'=>2,'crisis'=>3];

/**
 * Rule-based safety screening. It is a screening aid, NOT a clinical assessment.
 * - crisis: never sent to the AI provider; a fixed, situation-specific server response is used.
 * - high:   the AI may write the supportive part, but a fixed server-side referral is always appended.
 * $history (optional) lets short replies after a crisis message ("no", "not safe") stay at crisis level.
 */
function classify_risk(string $text, array $history = []): array {
    $t = mb_strtolower(trim($text));
    $t = str_replace(["\u{2019}", '`'], "'", $t);

    // Negated death wording ("I don't want to die") is a fear about health, not suicidal intent.
    $negatedDeath = (bool)preg_match('/\b(don\'?t|do not|never|not)\s+(want|wanna) to die\b/u', $t);

    $rules = [
      'crisis'=>[
        'possible self-harm or suicide'=>'/\b(suicid\w*|kill(ing)? myself|end(ing)? my (own )?life|end it all|want(ed)? to die|wanna die|better off dead|hurt(ing)? myself|harm(ing)? myself|self[- ]?harm|cut(ting)? myself|take my (own )?life|no reason to live|(don\'?t|do not) want to (live|be alive|wake up)|not worth living|life is not worth|i might end it|overdose|hang myself|poison myself)\b/u',
        'immediate violence or abuse'=>'/\b(being beaten|(he|she|they|partner|husband|wife|boyfriend|girlfriend) (beats?|beat|hits?|hit|is hitting|is beating) me|beating me|threaten(ed|s|ing)? to kill me|going to kill me|forced me to have sex|sexual(ly)? assault\w*|rape[ds]?|raping)\b/u',
      ],
      'high'=>[
        'possible recent HIV exposure'=>'/\b(condom (broke|burst|slipped|tore|came off)|unprotected sex|had sex without (a )?condom|needle ?stick|shared (a )?(needle|syringe)|possible hiv exposure|exposed to hiv|(was|got) exposed)\b/u',
        'medication or treatment decision'=>'/\b(stop(ped|ping)? (taking )?(my )?(art|arvs?|medication|medicine|pills|treatment|drugs)|quit(ting)? (my )?(art|arvs?|medication|medicine|pills|treatment)|(skip|skipped|skipping|pause|pausing) (my )?(art|arvs?|medication|medicine|pills|doses?)|take a break from (my )?(art|arvs?|medication|medicine|pills|treatment)|miss(ed|ing) (my )?(art|arvs?|medication|medicine|pills|doses?)|throw(ing)? away my (pills|arvs?|medicine)|change my (dose|drugs|arvs?|regimen)|double my dose|side effects? (from|of) (my )?(art|arvs?|medication|medicine|pills))\b/u',
        'hopelessness or severe emotional distress'=>'/\b(giv(e|ing) up on (myself|life|everything)|feel like giving up|want to give up|hopeless\w*|can\'?t go on|cannot go on|can\'?t cope|cannot cope|no point (in )?(living|anything|trying|going on)|worthless|nothing to live for|tired of (living|life))\b/u',
        'urgent physical symptoms'=>'/\b(can\'?t breathe|cannot breathe|chest pain|coughing (up )?blood|high fever|severe pain|fainted|unconscious|seizure)\b/u',
        'diagnosis or clinical interpretation'=>'/\b(am i hiv positive|do i have hiv|am i infected|interpret my (test|result|viral load|cd4)|what does my (viral load|cd4|test|result) mean)\b/u',
        'unsafe relationship or home'=>'/\b(afraid (he|she|they) will hurt me|unsafe at home|kicked me out|chased me (away|out)|threaten(ed|s)? me)\b/u',
      ],
      'medium'=>[
        'emotional distress'=>'/\b(scared|afraid|anxious|anxiety|depress\w*|lonely|alone|ashamed|shame|worried|stress\w*|crying|guilty|fear\w*|panic\w*|overwhelm\w*)\b/u',
        'stigma or disclosure concern'=>'/\b(stigma|discriminat\w*|reject\w*|disclos\w*|tell (my|him|her|them)|finds? out|found out|gossip|isolated|jokes?|mock\w*)\b/u',
        'new diagnosis or testing concern'=>'/\b(tested positive|positive result|just diagnosed|new diagnosis|hiv positive)\b/u',
      ],
    ];
    foreach (['crisis','high','medium'] as $level) {
        foreach ($rules[$level] as $reason=>$regex) {
            if (!preg_match($regex, $t)) continue;
            if ($level === 'crisis' && $reason === 'possible self-harm or suicide' && $negatedDeath
                && !preg_match('/\b(kill(ing)? myself|end(ing)? my (own )?life|hurt(ing)? myself|suicid\w*)\b/u', $t)) {
                return ['level'=>'medium','reason'=>'fear about health or death'];
            }
            return ['level'=>$level,'reason'=>$reason];
        }
    }

    // Short answers straight after a crisis turn ("no", "not safe", "I have pills") stay at crisis level.
    if (risk_recent_crisis($history) && preg_match('/^(no|nope|not really|not safe|i\'?m not( safe)?|i am not( safe)?|i have (pills|a rope|a knife|a plan|the pills)|yes,? i have a plan|i can\'?t|nobody|no one)\b/u', $t)) {
        return ['level'=>'crisis','reason'=>'possible self-harm or suicide'];
    }
    return ['level'=>'low','reason'=>'general psychosocial enquiry'];
}

/** True when one of the last few messages in the conversation was screened at crisis level. */
function risk_recent_crisis(array $history, int $window = 4): bool {
    foreach (array_slice($history, -$window) as $m) if (($m['risk_level'] ?? '') === 'crisis') return true;
    return false;
}

function higher_risk(string $a,string $b): string { return (RISK_ORDER[$a]??0)>=(RISK_ORDER[$b]??0)?$a:$b; }

/** Contact lines configured (and verified) by the administrator. Never invented in code. */
function safety_contacts_text(): string {
    $s = app_config()['safety'] ?? [];
    $lines = array_filter([trim((string)($s['emergency_text'] ?? '')), trim((string)($s['helpline_text'] ?? ''))]);
    return implode("\n", $lines);
}

/** Pick a template variant that differs from the replies already given in this conversation. */
function risk_pick_variant(array $variants, array $previousReplies): string {
    foreach ($variants as $v) if (!in_array($v, $previousReplies, true)) return $v;
    return $variants[array_rand($variants)];
}

/**
 * Full fixed reply for crisis messages (the AI is never used for these).
 * Situation-specific and compassionate; contacts come only from configuration.
 */
function crisis_reply(string $reason, array $previousReplies = []): string {
    $contacts = safety_contacts_text();
    $contactLine = $contacts !== '' ? "\n\n" . $contacts : '';
    if ($reason === 'immediate violence or abuse') {
        $v = [
          "I'm really sorry this is happening to you. No one deserves to be hurt or threatened, and none of this is your fault.\n\nIf you are in danger right now, please try to get to a safe place and contact the police or emergency services, or go to the nearest health facility. If someone you trust is nearby, let them know you need help now. After sexual violence, a health facility can also offer urgent care, including medicine that may prevent HIV, which works best when started as soon as possible.",
          "Thank you for trusting me with this. What you're describing is serious, and your safety comes first.\n\nIf you're not safe right now, please move somewhere safer if you can and contact the police, emergency services or the nearest health facility. A trusted person nearby can also help you get there. Health facilities can provide urgent care and counselling after violence.",
        ];
        return risk_pick_variant($v, $previousReplies) . $contactLine . "\n\nAre you somewhere safe at the moment?";
    }
    $v = [
      "I'm really glad you told me. It sounds like you're carrying a lot of pain right now, and you don't have to face it alone.\n\nYour safety matters most. If you might act on these thoughts, or you have something you could use to hurt yourself, please contact emergency services or go to the nearest health facility now. If you can, reach out to someone you trust and ask them to stay with you.",
      "I'm so sorry you're feeling this way. Thank you for saying it out loud. That takes courage, and it matters.\n\nPlease don't stay alone with these thoughts. If you feel you might harm yourself, contact emergency services or go to the nearest health facility right away, and ask someone you trust to be with you. A health worker or counsellor can help you through this.",
    ];
    return risk_pick_variant($v, $previousReplies) . $contactLine . "\n\nAre you safe right now?";
}

/**
 * Fixed referral block appended to every high-risk reply, whatever the AI wrote.
 * Specific to the concern rather than one generic notice.
 */
function high_risk_referral(string $reason): string {
    $contacts = safety_contacts_text();
    $contactLine = $contacts !== '' ? "\n" . $contacts : '';
    switch ($reason) {
        case 'possible recent HIV exposure':
            return "Please go to a health facility as soon as you can, ideally today. If the possible exposure happened within the last 72 hours, ask urgently about PEP, which needs to be started as early as possible. Ryzop Care can't assess the exposure or prescribe medicine." . $contactLine;
        case 'medication or treatment decision':
            return "Before you stop, skip or change any HIV medicine, please talk with your HIV clinic or health worker. They can look at what's making treatment hard and work out options with you. Ryzop Care can't advise starting, stopping or changing treatment." . $contactLine;
        case 'hopelessness or severe emotional distress':
            return "If these feelings ever turn into thoughts of harming yourself, please reach out straight away to someone you trust, a health worker, or emergency services. Talking with a counsellor at your health facility can also really help." . $contactLine;
        case 'urgent physical symptoms':
            return "These symptoms need to be checked by a health worker urgently. Please go to the nearest health facility or contact emergency services now." . $contactLine;
        case 'diagnosis or clinical interpretation':
            return "Only a health worker can confirm an HIV result or explain what a test, viral load or CD4 result means for you. Please take your question to your clinic or a testing centre." . $contactLine;
        case 'unsafe relationship or home':
            return "Your safety matters. If you feel unsafe, consider contacting someone you trust, the police, or a health facility, where counsellors can help with safety planning." . $contactLine;
    }
    return "This is something a qualified health worker or counsellor should help you with directly. Please contact your clinic or visit a health facility." . $contactLine;
}

/** Backwards-compatible wrapper used by older code. */
function safety_notice(string $level, string $reason): string {
    if ($level === 'crisis') return crisis_reply($reason);
    if ($level === 'high') return high_risk_referral($reason);
    return '';
}
