<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Validate OTP - TCC Integrative App</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --bg: #0a0f1e; --card: #111827; --card2: #161f35; --accent: #3b82f6; --accent2: #06b6d4; --gold: #f59e0b; --text: #f1f5f9; --muted: #94a3b8; --border: rgba(255,255,255,0.07); }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
    body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse 80% 50% at 20% 20%, rgba(59,130,246,0.12) 0%, transparent 60%), radial-gradient(ellipse 60% 40% at 80% 80%, rgba(6,182,212,0.10) 0%, transparent 60%); pointer-events: none; z-index: 0; }
    .orb { position: fixed; border-radius: 50%; filter: blur(80px); opacity: 0.15; pointer-events: none; z-index: 0; }
    .orb1 { width: 400px; height: 400px; background: var(--accent); top: -100px; left: -100px; }
    .orb2 { width: 300px; height: 300px; background: var(--gold); bottom: -50px; right: -50px; }
    .wrapper { position: relative; z-index: 1; width: 100%; max-width: 420px; animation: fadeUp 0.6s ease both; }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .back-btn { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); text-decoration: none; font-size: 13px; margin-bottom: 24px; transition: color 0.2s; }
    .back-btn:hover { color: var(--text); }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 32px; box-shadow: 0 25px 60px rgba(0,0,0,0.4); }
    .icon-header { width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, #d97706, #f59e0b); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; box-shadow: 0 8px 20px rgba(245,158,11,0.3); }
    .badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(245,158,11,0.12); border: 1px solid rgba(245,158,11,0.3); border-radius: 999px; padding: 4px 12px; font-size: 11px; color: var(--gold); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 12px; }
    h1 { font-family: 'Syne', sans-serif; font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    p.desc { color: var(--muted); font-size: 13px; line-height: 1.6; margin-bottom: 24px; }
    .target-info { background: var(--card2); border: 1px solid var(--border); border-radius: 12px; padding: 12px 16px; font-size: 13px; color: var(--accent2); margin-bottom: 20px; }
    label { display: block; font-size: 12px; font-weight: 500; color: var(--muted); letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 8px; }
    input[type="text"] { width: 100%; padding: 16px; border-radius: 12px; background: var(--card2); border: 1px solid var(--border); color: var(--text); font-family: 'Syne', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: 0.3em; text-align: center; outline: none; transition: border-color 0.2s; margin-bottom: 6px; }
    input[type="text"]:focus { border-color: var(--gold); }
    input[type="text"]::placeholder { color: var(--muted); font-size: 16px; letter-spacing: 0.1em; }
    .submit-btn { width: 100%; padding: 14px; border-radius: 12px; border: none; background: linear-gradient(135deg, #d97706, #f59e0b); color: white; font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 16px; box-shadow: 0 4px 20px rgba(245,158,11,0.35); transition: all 0.2s ease; }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(245,158,11,0.5); }
    .success-box { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); border-radius: 12px; padding: 12px 16px; color: #6ee7b7; font-size: 13px; margin-bottom: 20px; }
    .error-box { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); border-radius: 12px; padding: 12px 16px; color: #fca5a5; font-size: 13px; margin-bottom: 20px; }
    .alt-link { display: block; text-align: center; color: var(--muted); text-decoration: none; font-size: 13px; margin-top: 16px; padding: 10px; border-radius: 10px; transition: color 0.2s; }
    .alt-link:hover { color: var(--text); }
  </style>
</head>
<body>
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="wrapper">
    <a href="{{ route('home') }}" class="back-btn">← Back to Hub</a>
    <div class="card">
      <div class="icon-header">🔑</div>
      <div class="badge">OTP Verification</div>
      <h1>Validate OTP</h1>
      <p class="desc">Enter the 6-digit code sent to your phone or email.</p>

      @if(session('otp_target'))
        <div class="target-info">📨 Code sent to: <strong>{{ session('otp_target') }}</strong></div>
      @endif
      @if(session('success'))
        <div class="success-box">✅ {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="error-box">⚠️ {{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('otp.verify.post') }}">
        @csrf
        <label for="otp">Enter OTP Code</label>
        <input type="text" id="otp" name="otp" placeholder="000000" maxlength="6" required/>
        <button type="submit" class="submit-btn">✅ Verify OTP</button>
      </form>

      <a href="{{ route('home') }}" class="alt-link">← Back to Hub</a>
    </div>
  </div>
</body>
</html>