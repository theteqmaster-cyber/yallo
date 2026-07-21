// app.js - Logic for Yallo

document.addEventListener("DOMContentLoaded", () => {
    // --- State ---
    let kidName = localStorage.getItem('yallo_name') || '';
    let kidGrade = localStorage.getItem('yallo_grade') || '';
    let parentPin = localStorage.getItem('yallo_pin') || '1234';
    
    // --- Navigation & Setup ---
    document.querySelectorAll('.screen').forEach(s => {
        if (s.id !== 'screen-splash') s.classList.remove('active');
    });
    
    setTimeout(() => {
        const splash = document.getElementById('screen-splash');
        if (splash) {
            splash.classList.add('fade-out');
            setTimeout(() => {
                splash.classList.remove('active');
                if (kidName && kidGrade) {
                    document.getElementById('topbar-grade-label').textContent = 'Grade ' + kidGrade;
                    showScreen('main');
                } else {
                    showScreen('onboarding');
                }
            }, 500); // wait for fade out
        }
    }, 2000); // 2 second delay for splash

    // Onboarding Grade Selection
    const gradeBtns = document.querySelectorAll('.grade-btn');
    gradeBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            // If in onboarding
            if(e.target.closest('#screen-onboarding')) {
                document.querySelectorAll('#screen-onboarding .grade-btn').forEach(b => b.classList.remove('selected'));
                e.target.classList.add('selected');
                kidGrade = e.target.dataset.grade;
                checkOnboardReady();
            }
        });
    });

    const nameInput = document.getElementById('kid-name-input');
    nameInput?.addEventListener('input', checkOnboardReady);

    function checkOnboardReady() {
        kidName = nameInput.value.trim();
        const startBtn = document.getElementById('start-btn');
        startBtn.disabled = !(kidName && kidGrade);
    }

    document.getElementById('start-btn')?.addEventListener('click', () => {
        localStorage.setItem('yallo_name', kidName);
        localStorage.setItem('yallo_grade', kidGrade);
        document.getElementById('topbar-grade-label').textContent = 'Grade ' + kidGrade;
        showScreen('main');
    });

    // --- Tabs ---
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
            e.currentTarget.classList.add('active');
            const tabId = e.currentTarget.dataset.tab;
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.getElementById('tab-' + tabId).classList.add('active');
        });
    });

    // --- Chat Logic ---
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-btn');
    const chatMessages = document.getElementById('chat-messages');

    function appendKidMessage(text) {
        const div = document.createElement('div');
        div.className = 'msg-group kid-group';
        div.innerHTML = `<div class="msg kid-msg">${escapeHTML(text)}</div>`;
        chatMessages.appendChild(div);
        scrollToBottom();
    }

    function appendYalloMessage(text, isLoading = false) {
        const div = document.createElement('div');
        div.className = 'msg-group yallo-group';
        div.innerHTML = `
            <img src="mascot.png" class="msg-avatar" />
            <div class="msg yallo-msg ${isLoading ? 'loading-msg' : ''}">${escapeHTML(text)}</div>
        `;
        chatMessages.appendChild(div);
        scrollToBottom();
        return div;
    }

    function scrollToBottom() {
        chatMessages.parentElement.scrollTop = chatMessages.parentElement.scrollHeight;
    }

    async function sendMessage(text) {
        if (!text.trim()) return;
        
        document.getElementById('quick-prompts').style.display = 'none';
        
        appendKidMessage(text);
        chatInput.value = '';
        
        const loadingDiv = appendYalloMessage("Thinking...", true);
        
        try {
            const response = await fetch('chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text, grade: kidGrade, name: kidName })
            });
            const data = await response.json();
            
            loadingDiv.remove();
            
            if (data.error) {
                appendYalloMessage("Oops, I had a little hiccup. Try again!");
                console.error(data.error);
            } else {
                appendYalloMessage(data.reply);
            }
        } catch (err) {
            loadingDiv.remove();
            appendYalloMessage("Oops, I can't connect right now. Check your internet!");
        }
    }

    sendBtn.addEventListener('click', () => sendMessage(chatInput.value));
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage(chatInput.value);
        }
    });

    // Quick chips
    document.querySelectorAll('.chip').forEach(chip => {
        chip.addEventListener('click', () => sendMessage(chip.textContent));
    });

    // --- Parent Corner Logic ---
    document.getElementById('parent-btn').addEventListener('click', () => {
        showScreen('parent');
        document.getElementById('parent-lock').style.display = 'flex';
        document.getElementById('parent-dashboard').style.display = 'none';
        enteredPin = '';
        updatePinDots();
    });

    let enteredPin = '';
    document.querySelectorAll('.pin-key').forEach(key => {
        key.addEventListener('click', (e) => {
            const val = e.currentTarget.dataset.key;
            const err = document.getElementById('pin-error');
            err.textContent = '';
            
            if (val === 'clear') { enteredPin = enteredPin.slice(0, -1); }
            else if (val === 'enter') {
                if (enteredPin === parentPin) {
                    document.getElementById('parent-lock').style.display = 'none';
                    document.getElementById('parent-dashboard').style.display = 'block';
                    loadParentHistory();
                } else {
                    err.textContent = 'Incorrect PIN';
                    enteredPin = '';
                }
            } else {
                if (enteredPin.length < 4) enteredPin += val;
            }
            updatePinDots();
        });
    });

    function updatePinDots() {
        for (let i = 0; i < 4; i++) {
            const dot = document.getElementById('pd' + i);
            if (i < enteredPin.length) dot.classList.add('filled');
            else dot.classList.remove('filled');
        }
    }

    // Helper to escape HTML to prevent XSS
    function escapeHTML(str) {
        const p = document.createElement('p');
        p.appendChild(document.createTextNode(str));
        return p.innerHTML.replace(/\n/g, '<br>');
    }

    async function loadParentHistory() {
        const historyList = document.getElementById('history-list');
        historyList.innerHTML = '<p class="empty-state">Loading history...</p>';
        
        try {
            const response = await fetch(`history.php?user_id=${encodeURIComponent(kidName)}`);
            const data = await response.json();
            
            if (data.length === 0) {
                historyList.innerHTML = '<p class="empty-state">No chats found in database.</p>';
                return;
            }
            
            historyList.innerHTML = '';
            data.forEach(item => {
                const div = document.createElement('div');
                div.style.marginBottom = '15px';
                div.style.padding = '10px';
                div.style.background = 'rgba(0,0,0,0.2)';
                div.style.borderRadius = '10px';
                div.innerHTML = `
                    <div style="font-size:0.8rem; color:#ccc;">${new Date(item.created_at).toLocaleString()}</div>
                    <div style="margin-top:5px;"><strong>${kidName}:</strong> ${escapeHTML(item.message)}</div>
                    <div style="margin-top:5px;"><strong>Yallo:</strong> ${escapeHTML(item.reply)}</div>
                `;
                historyList.appendChild(div);
            });
        } catch (e) {
            historyList.innerHTML = '<p class="empty-state" style="color:#ff4757;">Failed to load history.</p>';
        }
    }
});

function showScreen(id) {
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    document.getElementById('screen-' + id).classList.add('active');
}
