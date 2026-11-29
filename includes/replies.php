<?php
/**
 * Natural replies used when the AI is not needed (greetings) or not available
 * (no API key, provider outage, reply failed validation). They are chosen by the
 * person's concern and rotated so the same text is not repeated in a conversation.
 * None of these state HIV facts.
 */
function rc_pick(array $options, array $previousReplies): string {
    $prev = array_map('rc_reply_key', $previousReplies);
    $fresh = array_values(array_filter($options, fn($o) => !in_array(rc_reply_key($o), $prev, true)));
    $pool = $fresh ?: $options;
    return $pool[array_rand($pool)];
}
function rc_reply_key(string $s): string { return mb_strtolower(mb_substr(trim($s), 0, 60)); }

function rc_greeting_reply(array $intent, array $previousReplies, bool $midConversation): string {
    if (!empty($intent['asks_how_are_you'])) {
        return rc_pick([
            "Thanks for asking! I'm here and ready to listen. How are you doing today?",
            "That's kind of you to ask. I'm here for you. How are things with you today?",
        ], $previousReplies);
    }
    if ($midConversation) {
        return rc_pick([
            "Hi again. I'm still here with you. How are you feeling now?",
            "Hello again. Would you like to carry on from where we left off, or is something else on your mind?",
        ], $previousReplies);
    }
    return rc_pick([
        "Hello! It's good to have you here. How are you feeling today?",
        "Hi there, welcome. This is a private space to talk. How are you doing today?",
        "Hello, I'm glad you reached out. How are things with you today?",
    ], $previousReplies);
}

function rc_simple_reply(string $type, array $previousReplies): string {
    $sets = [
        'gratitude' => [
            "You're very welcome. I'm glad that helped. Is there anything else on your mind?",
            "You're welcome. Take things one step at a time, and come back whenever you want to talk.",
            "I'm glad that was useful. I'm here if you'd like to talk more.",
        ],
        'closing' => [
            "Take good care of yourself. You're welcome back any time you want to talk.",
            "Goodbye for now. I hope the rest of your day is gentle on you. I'm here whenever you need to talk.",
            "Thank you for talking with me today. Look after yourself, and come back any time.",
        ],
        'acknowledgement' => [
            "Take your time. Is there anything about this you'd like to think through together?",
            "That's okay. We can go at whatever pace feels right for you. What's on your mind right now?",
        ],
        'out_of_scope' => [
            "That's not something I can help with here, I'm afraid. But if anything is weighing on you, I'm happy to talk.",
            "I'll have to leave that one to someone else! If there's something on your mind, though, I'm here to listen.",
            "I'm not able to help with that one. Whenever you'd like to talk about how you're feeling, I'm here.",
        ],
        'general' => [
            "I'm here to listen. Could you tell me a little more about what's on your mind?",
            "I'd like to understand what you're going through. What would you like to talk about?",
        ],
    ];
    return rc_pick($sets[$type] ?? $sets['general'], $previousReplies);
}

/**
 * Concern-specific supportive reply for when the AI cannot be used.
 * Picks by the most specific topic present.
 */
function rc_fallback_support(array $intent, array $previousReplies): string {
    $topics = $intent['topics'] ?? [];
    $sets = [
        'disclosure' => [
            "Deciding whether, when and how to share your status is a very personal choice, and it's okay to take your time. Many people find it helps to first think about who they trust most and whether telling them would feel safe. A counsellor at your health facility can also help you plan the conversation, or even be there with you. What worries you most about telling them?",
            "It makes sense that this feels hard. Telling someone you care about is a big step, and you don't have to rush it. You might start by thinking about what you'd want them to understand, and what support you'd hope for afterwards. Would it help to talk through how they might react?",
        ],
        'stigma' => [
            "Being judged or rejected because of HIV, or even worrying that it might happen, is painful. It isn't a reflection of your worth. You deserve respect and understanding. Would you like to talk about what has been happening, or about who in your life feels safe and supportive?",
            "That sounds really hurtful. Stigma says a lot about other people's fears and misunderstandings, not about who you are. You don't have to carry this alone. What has been the hardest part for you?",
        ],
        'relationships' => [
            "Relationships can bring up a lot of worry when HIV is part of the picture. Your feelings make sense, and you deserve a caring, respectful relationship. If you'd like, we can talk through what's on your mind about your partner, one step at a time.",
        ],
        'family' => [
            "Family reactions can matter so much, and it's natural to worry about them. You get to decide who knows and when. Is there someone in your family who feels safer or more understanding than the others?",
        ],
        'low_mood' => [
            "I'm really sorry you're feeling this low. When things feel heavy, it can help to talk to someone you trust, or to a counsellor who can support you properly. You matter, and you don't have to go through this alone. Can you tell me a bit more about what's been weighing on you?",
        ],
        'fear_anxiety' => [
            "It's completely understandable to feel scared. A lot can feel uncertain right now. Let's take it slowly. What is the fear that feels biggest for you at the moment?",
            "That sounds frightening, and your feelings are valid. You don't have to figure everything out today. Would it help to talk about what you're most worried might happen?",
        ],
        'loneliness' => [
            "Feeling alone with something like this is really hard. Many people find comfort in peer support groups or a counsellor at their health facility, where they can talk openly. Is there anyone in your life you feel even a little comfortable talking to?",
        ],
        'diagnosis' => [
            "Learning about an HIV diagnosis can bring up many emotions at once: shock, fear, sadness, even anger. All of that is normal. You don't have to work everything out at once. How have you been coping since you found out?",
        ],
        'adherence' => [
            "It sounds like treatment has been on your mind. Whatever is making it difficult, it's worth talking it through with your clinic or health worker. They can help find a way that works for you. What has been the hardest part?",
        ],
    ];
    // Most specific concern first; a follow-up's own words outrank topics inherited from context.
    foreach (['low_mood', 'disclosure', 'stigma', 'relationships', 'family', 'loneliness', 'fear_anxiety', 'adherence', 'diagnosis'] as $k) {
        if (in_array($k, $topics, true)) return rc_pick($sets[$k], $previousReplies);
    }
    return rc_pick([
        "I'm here with you. Could you tell me a bit more about what's on your mind, so I can understand it better?",
        "That sounds like a lot to hold. What would feel most helpful to talk about right now?",
    ], $previousReplies);
}

/** Honest knowledge-gap line used when a factual question has no reviewed answer and the AI is unavailable. */
function rc_knowledge_gap_reply(array $previousReplies): string {
    return rc_pick([
        "That's an important question. I don't have reviewed information on it in the Ryzop Care Knowledge Hub yet, and I don't want to guess. A health worker or counsellor at your clinic can give you a reliable answer. Is there something about it that's worrying you?",
        "I want to give you accurate information, and I don't have a reviewed answer to that yet. Please ask a health worker or counsellor, who can explain it properly. In the meantime, I'm happy to talk about how you're feeling.",
    ], $previousReplies);
}
