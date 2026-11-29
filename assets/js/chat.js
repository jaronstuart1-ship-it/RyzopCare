(function () {
    var box = document.getElementById('chatBox');
    var form = document.getElementById('chatForm');
    var input = document.getElementById('chatInput');
    var sendBtn = document.getElementById('chatSend');
    var errorEl = document.getElementById('chatError');
    if (!box || !form) return;

    var csrf = box.dataset.csrf;
    var conversationId = parseInt(box.dataset.conversation, 10) || 0;

    function addMessage(role, text) {
        var div = document.createElement('div');
        div.className = 'chat-msg ' + role;
        div.textContent = text; // textContent: never render model output as HTML
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
        return div;
    }

    box.scrollTop = box.scrollHeight;

    // Enter sends, Shift+Enter makes a new line
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var text = input.value.trim();
        if (!text) return;
        errorEl.textContent = '';

        var greeting = document.getElementById('greeting');
        if (greeting) greeting.removeAttribute('id');
        addMessage('user', text);
        input.value = '';
        sendBtn.disabled = true;
        var typing = addMessage('assistant typing', 'Ryzop Care is typing…');

        fetch('api/chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
            credentials: 'same-origin',
            body: JSON.stringify({ message: text, conversation_id: conversationId })
        })
        .then(function (res) {
            if (res.status === 401) { window.location.href = 'login.php'; throw new Error('Please log in again.'); }
            return res.json().then(function (data) { return { ok: res.ok, data: data }; });
        })
        .then(function (r) {
            typing.remove();
            if (!r.ok) { errorEl.textContent = r.data.error || 'Something went wrong.'; return; }
            conversationId = r.data.conversation_id;
            addMessage('assistant', r.data.reply);
            if (Array.isArray(r.data.sources) && r.data.sources.length) {
                var sourceLine = document.createElement('div');
                sourceLine.className = 'small text-muted mt-1 mb-2';
                sourceLine.textContent = 'Knowledge sources used: ';
                r.data.sources.forEach(function (s, index) {
                    if (index) sourceLine.appendChild(document.createTextNode('; '));
                    var label = s.title + ' (' + s.source + ')';
                    if (s.url) {
                        try { var parsed = new URL(s.url, window.location.href); if (parsed.protocol === 'https:' || parsed.protocol === 'http:') { var link = document.createElement('a'); link.href = parsed.href; link.target = '_blank'; link.rel = 'noopener noreferrer'; link.textContent = label; sourceLine.appendChild(link); } else { sourceLine.appendChild(document.createTextNode(label)); } }
                        catch (ignore) { sourceLine.appendChild(document.createTextNode(label)); }
                    } else { sourceLine.appendChild(document.createTextNode(label)); }
                });
                box.appendChild(sourceLine); box.scrollTop = box.scrollHeight;
            }
            if (window.history.replaceState) {
                window.history.replaceState(null, '', 'chat.php?id=' + conversationId);
            }
        })
        .catch(function (err) {
            typing.remove();
            errorEl.textContent = err.message || 'Network error. Please try again.';
        })
        .finally(function () { sendBtn.disabled = false; input.focus(); });
    });
})();
