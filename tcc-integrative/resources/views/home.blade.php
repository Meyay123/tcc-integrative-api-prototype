<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TCC Integrative App</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0f1e;
      --card: #111827;
      --card2: #161f35;
      --accent: #3b82f6;
      --accent2: #06b6d4;
      --gold: #f59e0b;
      --text: #f1f5f9;
      --muted: #94a3b8;
      --border: rgba(255,255,255,0.07);
    }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      overflow-x: hidden;
    }
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 50% at 20% 20%, rgba(59,130,246,0.12) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 80% 80%, rgba(6,182,212,0.10) 0%, transparent 60%);
      pointer-events: none;
      z-index: 0;
    }
    .orb { position: fixed; border-radius: 50%; filter: blur(80px); opacity: 0.15; pointer-events: none; z-index: 0; animation: floatOrb 12s ease-in-out infinite; }
    .orb1 { width: 400px; height: 400px; background: var(--accent); top: -100px; left: -100px; }
    .orb2 { width: 300px; height: 300px; background: var(--accent2); bottom: -50px; right: -50px; animation-delay: 4s; }
    .orb3 { width: 200px; height: 200px; background: var(--gold); top: 50%; left: 60%; animation-delay: 8s; }
    @keyframes floatOrb {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33% { transform: translate(30px, -20px) scale(1.05); }
      66% { transform: translate(-20px, 30px) scale(0.95); }
    }
    .wrapper { position: relative; z-index: 1; width: 100%; max-width: 460px; }
    .header { text-align: center; margin-bottom: 36px; animation: fadeUp 0.6s ease both; }
    .badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(59,130,246,0.12); border: 1px solid rgba(59,130,246,0.3);
      border-radius: 999px; padding: 6px 16px; font-size: 12px; font-weight: 500;
      color: var(--accent2); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 20px;
    }
    .badge-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent2); animation: pulse 2s ease infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(1.4); } }
    h1 { font-family: 'Syne', sans-serif; font-size: clamp(28px, 6vw, 40px); font-weight: 800; line-height: 1.1; letter-spacing: -0.02em; margin-bottom: 12px; }
    h1 span { background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 60%, var(--gold) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .subtitle { color: var(--muted); font-size: 14px; font-weight: 300; line-height: 1.6; max-width: 320px; margin: 0 auto; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 28px; box-shadow: 0 25px 60px rgba(0,0,0,0.4); animation: fadeUp 0.7s ease 0.1s both; }
    .section-label { font-size: 10px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 14px; padding-left: 4px; }
    .nav-grid { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
    .nav-btn {
      display: flex; align-items: center; gap: 14px; padding: 14px 18px;
      border-radius: 14px; text-decoration: none; color: var(--text);
      background: var(--card2); border: 1px solid var(--border);
      transition: all 0.2s ease; cursor: pointer; position: relative; overflow: hidden;
    }
    .nav-btn::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, var(--accent), transparent); opacity: 0; transition: opacity 0.3s ease; }
    .nav-btn:hover::before { opacity: 0.08; }
    .nav-btn:hover { border-color: rgba(255,255,255,0.15); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.3); }
    .nav-btn.primary { background: linear-gradient(135deg, #2563eb, #0891b2); border-color: transparent; box-shadow: 0 4px 20px rgba(37,99,235,0.35); }
    .nav-btn.primary:hover { box-shadow: 0 8px 30px rgba(37,99,235,0.5); transform: translateY(-2px); }
    .nav-btn.primary::before { display: none; }
    .icon-wrap { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; position: relative; z-index: 1; }
    .nav-btn.primary .icon-wrap { background: rgba(255,255,255,0.15); }
    .icon-sms { background: rgba(59,130,246,0.15); }
    .icon-email { background: rgba(6,182,212,0.15); }
    .icon-otp { background: rgba(245,158,11,0.15); }
    .icon-mail { background: rgba(16,185,129,0.15); }
    .icon-ai { background: rgba(168,85,247,0.15); }
    .btn-text { position: relative; z-index: 1; }
    .btn-title { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 600; display: block; line-height: 1.2; }
    .btn-desc { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; font-weight: 300; }
    .nav-btn.primary .btn-desc { color: rgba(255,255,255,0.65); }
    .arrow { margin-left: auto; color: var(--muted); font-size: 16px; position: relative; z-index: 1; transition: transform 0.2s ease; }
    .nav-btn:hover .arrow { transform: translateX(4px); color: var(--text); }
    .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; }
    .divider-line { flex: 1; height: 1px; background: var(--border); }
    .divider-text { font-size: 11px; color: var(--muted); font-weight: 500; }
    .google-btn {
      display: flex; align-items: center; justify-content: center; gap: 10px;
      width: 100%; padding: 13px 18px; border-radius: 14px;
      background: rgba(255,255,255,0.04); border: 1px solid var(--border);
      color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 14px;
      font-weight: 500; cursor: pointer; transition: all 0.2s ease; text-decoration: none;
    }
    .google-btn:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15); transform: translateY(-1px); }
    .google-icon { width: 18px; height: 18px; flex-shrink: 0; }
    .footer { text-align: center; margin-top: 24px; font-size: 11px; color: rgba(148,163,184,0.5); animation: fadeUp 0.8s ease 0.3s both; line-height: 1.6; }
    .footer span { display: inline-block; width: 4px; height: 4px; background: var(--accent); border-radius: 50%; vertical-align: middle; margin: 0 6px; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .nav-btn:nth-child(1) { animation: fadeUp 0.5s ease 0.2s both; }
    .nav-btn:nth-child(2) { animation: fadeUp 0.5s ease 0.28s both; }
    .nav-btn:nth-child(3) { animation: fadeUp 0.5s ease 0.36s both; }
    .nav-btn:nth-child(4) { animation: fadeUp 0.5s ease 0.44s both; }
    .nav-btn:nth-child(5) { animation: fadeUp 0.5s ease 0.52s both; }
  </style>
</head>
<body>
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="orb orb3"></div>
  <div class="wrapper">
    <div class="header">
      <div class="badge"><div class="badge-dot"></div> TCC Integrative App</div>
      <h1>Your <span>All-in-One</span><br/>Integration Hub</h1>
      <p class="subtitle">Access OTP verification, mailbox, and AI assistant tools from one unified dashboard.</p>
    </div>
    <div class="card">
      <p class="section-label">🔐 Verification</p>
      <div class="nav-grid">
        <a href="{{ route('otp.phone') }}" class="nav-btn primary">
          <div class="icon-wrap">📱</div>
          <div class="btn-text">
            <span class="btn-title">Send OTP via SMS</span>
            <span class="btn-desc">Phone number verification via Repohive</span>
          </div>
          <span class="arrow">→</span>
        </a>
        <a href="{{ route('otp.email') }}" class="nav-btn">
          <div class="icon-wrap icon-email">📧</div>
          <div class="btn-text">
            <span class="btn-title">Send OTP via Email</span>
            <span class="btn-desc">Unlimited email OTP testing</span>
          </div>
          <span class="arrow">→</span>
        </a>
        <a href="{{ route('otp.verify') }}" class="nav-btn">
          <div class="icon-wrap icon-otp">🔑</div>
          <div class="btn-text">
            <span class="btn-title">Validate OTP</span>
            <span class="btn-desc">Enter and verify your one-time code</span>
          </div>
          <span class="arrow">→</span>
        </a>
      </div>
      <p class="section-label">⚡ Tools</p>
      <div class="nav-grid">
        <a href="{{ route('mailbox') }}" class="nav-btn">
          <div class="icon-wrap icon-mail">📬</div>
          <div class="btn-text">
            <span class="btn-title">Open Mailbox</span>
            <span class="btn-desc">View your received messages</span>
          </div>
          <span class="arrow">→</span>
        </a>
        <a href="{{ route('ai-chatbot') }}" class="nav-btn">
          <div class="icon-wrap icon-ai">🤖</div>
          <div class="btn-text">
            <span class="btn-title">AI Chatbot</span>
            <span class="btn-desc">Chat with your AI assistant</span>
          </div>
          <span class="arrow">→</span>
        </a>
      </div>
      <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">or continue with</span>
        <div class="divider-line"></div>
      </div>
      <a href="#" class="google-btn">
        <svg class="google-icon" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        Login with Google Account
      </a>
    </div>
    <div class="footer">
      Built with Laravel · Blade · CSS
      <span></span>
      Powered by Repohive API
    </div>
  </div>
</body>
</html>