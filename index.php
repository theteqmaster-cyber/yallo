<?php
// index.php - Main entry point
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="theme-color" content="#1a0533" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <title>Yallo – Learn with AI!</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- SPLASH SCREEN -->
<div id="screen-splash" class="screen active" style="align-items:center; justify-content:center; z-index:999; background:var(--bg-color);">
  <img src="mascot.png" alt="Yallo Mascot" class="splash-mascot" />
  <h1 class="splash-text">Yallo</h1>
</div>

<!-- ONBOARDING -->
<div id="screen-onboarding" class="screen">
  <img src="mascot.png" alt="Yallo" class="onboard-mascot" />
  <h2>Hi there! I'm Yallo! 👋</h2>
  <p>I'm your smart learning buddy.</p>
  
  <div style="margin:20px 0;">
    <label>What grade are you in?</label>
    <div class="grade-buttons">
      <button class="grade-btn" data-grade="3">Grade 3</button>
      <button class="grade-btn" data-grade="4">Grade 4</button>
      <button class="grade-btn" data-grade="5">Grade 5</button>
      <button class="grade-btn" data-grade="6">Grade 6</button>
      <button class="grade-btn" data-grade="7">Grade 7</button>
    </div>
  </div>
  
  <input type="text" id="kid-name-input" placeholder="What's your name?" maxlength="20" />
  <button id="start-btn" class="btn-primary" disabled>Let's Go! 🚀</button>
</div>

<!-- MAIN APP -->
<div id="screen-main" class="screen">
  <!-- TOP BAR -->
  <header class="topbar">
    <div class="topbar-left">
      <img src="mascot.png" alt="Yallo" class="topbar-logo" />
      <div>
        <span class="topbar-title">Yallo</span>
        <span class="topbar-grade" id="topbar-grade-label">Grade 3</span>
      </div>
    </div>
    <button class="icon-btn" id="parent-btn" title="Parent Corner">🔐</button>
  </header>

  <!-- NAV TABS -->
  <nav class="bottom-nav">
    <button class="nav-btn active" data-tab="chat">
      <span class="nav-icon">💬</span><span class="nav-label">Chat</span>
    </button>
    <!-- Future expansion: Games tab can go here -->
  </nav>

  <!-- CHAT TAB -->
  <div class="tab-content active" id="tab-chat">
    <div class="chat-messages" id="chat-messages">
      <div class="msg-group yallo-group">
        <img src="mascot.png" alt="Yallo" class="msg-avatar" />
        <div class="msg yallo-msg">
          Hi there! I'm Yallo, your learning buddy! 🌟<br/>
          Ask me anything about school and I'll help you understand it!
        </div>
      </div>
      <div class="quick-prompts" id="quick-prompts">
        <span>Quick questions:</span>
        <div class="prompt-chips">
          <button class="chip">What is 7 × 8?</button>
          <button class="chip">What is photosynthesis?</button>
          <button class="chip">Tell me a fun fact!</button>
          <button class="chip">Help me spell "necessary"</button>
        </div>
      </div>
    </div>
    
    <div class="chat-input-bar">
      <textarea id="chat-input" placeholder="Ask me anything..." rows="1"></textarea>
      <button id="send-btn" class="send-btn">➔</button>
    </div>
  </div>
</div>

<!-- PARENT CORNER -->
<div id="screen-parent" class="screen">
  <div class="topbar" style="justify-content: flex-start; gap: 15px;">
    <button class="icon-btn" onclick="showScreen('main')" style="font-size:1.2rem;">←</button>
    <h2 style="font-size:1.2rem; margin:0;">Parent Corner</h2>
  </div>
  
  <div id="parent-lock" class="parent-lock">
    <h3>Enter 4-digit PIN</h3>
    <p>Default is 1234</p>
    <div class="pin-dots">
      <span class="pin-dot" id="pd0"></span>
      <span class="pin-dot" id="pd1"></span>
      <span class="pin-dot" id="pd2"></span>
      <span class="pin-dot" id="pd3"></span>
    </div>
    <div class="pin-pad">
      <button class="pin-key" data-key="1">1</button>
      <button class="pin-key" data-key="2">2</button>
      <button class="pin-key" data-key="3">3</button>
      <button class="pin-key" data-key="4">4</button>
      <button class="pin-key" data-key="5">5</button>
      <button class="pin-key" data-key="6">6</button>
      <button class="pin-key" data-key="7">7</button>
      <button class="pin-key" data-key="8">8</button>
      <button class="pin-key" data-key="9">9</button>
      <button class="pin-key" data-key="clear">✕</button>
      <button class="pin-key" data-key="0">0</button>
      <button class="pin-key pin-enter" data-key="enter">✓</button>
    </div>
    <p class="pin-error" id="pin-error"></p>
  </div>
  
  <div id="parent-dashboard" style="display:none; padding-top:20px;">
    <div style="background:var(--card-bg); padding:20px; border-radius:15px; margin-bottom:20px;">
      <h3>Recent Chats</h3>
      <div id="history-list" style="margin-top:15px; max-height: 400px; overflow-y: auto;">
        <p class="empty-state">Loading history...</p>
      </div>
    </div>
    <button class="btn-primary" onclick="showScreen('main')" style="width:100%;">Lock & Return</button>
  </div>
</div>

<footer style="text-align:center;padding:14px 12px;font-size:12px;opacity:0.72;">
  Built by <a href="https://mphathisi.com" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline;">Mphathisi Ndlovu</a> &middot; M.P.A.S &middot;
  <a href="https://github.com/theteqmaster-cyber/yallo" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:underline;">GitHub</a>
</footer>

<script src="app.js"></script>
</body>
</html>
