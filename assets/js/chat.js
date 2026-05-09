// ── Chat Widget Logic ───────────────────────────────────────
const BASE_CHAT = (document.querySelector('meta[name="base-url"]')?.content || '').replace(/\/$/, '');

function toggleChat(){
    const w = document.getElementById('chatWindow');
    const icon = document.querySelector('.chat-toggle-icon');
    const close = document.querySelector('.chat-toggle-close');
    if(!w) return;
    const showing = w.style.display !== 'none';
    w.style.display = showing ? 'none' : 'flex';
    if(icon) icon.style.display = showing ? 'inline' : 'none';
    if(close) close.style.display = showing ? 'none' : 'inline';
    if(!showing){
        const inp = document.getElementById('chatInput');
        if(inp) inp.focus();
        scrollChatToBottom();
    }
}

function sendChatMessage(e){
    if(e) e.preventDefault();
    const input = document.getElementById('chatInput');
    const msg = input?.value?.trim();
    if(!msg) return false;

    appendChatMsg('user', msg);
    input.value = '';
    showTypingIndicator();

    fetch(BASE_CHAT+'/api/ai-response.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'message='+encodeURIComponent(msg)
    })
    .then(r=>r.json())
    .then(d=>{
        removeTypingIndicator();
        if(d.success){
            appendChatMsg('assistant', d.response);
        } else {
            appendChatMsg('assistant', 'Sorry, something went wrong. Please try again.');
        }
    })
    .catch(()=>{
        removeTypingIndicator();
        appendChatMsg('assistant','Network error. Please check your connection.');
    });
    return false;
}

function appendChatMsg(role, text){
    // Support both widget and full page chat
    const containers = document.querySelectorAll('.chat-messages');
    containers.forEach(container=>{
        const div = document.createElement('div');
        div.className = `chat-msg ${role}`;
        const bubble = document.createElement('div');
        bubble.className = 'msg-bubble';
        // Simple markdown: **bold**, line breaks
        let html = text.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>');
        html = html.replace(/\n/g,'<br>');
        html = html.replace(/• /g,'<br>• ');
        bubble.innerHTML = html;
        div.appendChild(bubble);
        container.appendChild(div);
    });
    scrollChatToBottom();
}

function showTypingIndicator(){
    const containers = document.querySelectorAll('.chat-messages');
    containers.forEach(container=>{
        const div = document.createElement('div');
        div.className = 'chat-msg assistant typing-indicator';
        div.innerHTML = '<div class="chat-typing"><span></span><span></span><span></span></div>';
        container.appendChild(div);
    });
    scrollChatToBottom();
}

function removeTypingIndicator(){
    document.querySelectorAll('.typing-indicator').forEach(el=>el.remove());
}

function scrollChatToBottom(){
    document.querySelectorAll('.chat-messages').forEach(c=>{
        c.scrollTop = c.scrollHeight;
    });
}

// Full-page chat suggestion clicks
document.addEventListener('DOMContentLoaded',()=>{
    document.querySelectorAll('.chat-suggestion').forEach(btn=>{
        btn.addEventListener('click',()=>{
            const input = document.getElementById('chatInput') || document.getElementById('fullChatInput');
            if(input){
                input.value = btn.textContent;
                // Trigger send
                const form = input.closest('form');
                if(form) form.dispatchEvent(new Event('submit'));
            }
        });
    });
});

// Full page chat form
function sendFullChatMessage(e){
    return sendChatMessage(e);
}
