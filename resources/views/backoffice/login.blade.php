<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Backoffice Login - Max Cure Hospital</title>
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}" />
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    h2, h4, p { margin-top: 0; }
    h2 { font-size: 30px; }
    h4 { font-size: 22px; margin-bottom: 4px; }
    body { font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.5; color: #212529; }
    a { text-decoration: none; }
    .text-center { text-align: center; }
    .text-muted { color: #6c757d; }
    .small { font-size: 13px; }
    .font-weight-bold { font-weight: 600; }
    .mb-0 { margin-bottom: 0; }
    .mb-4 { margin-bottom: 26px; }
    .mt-4 { margin-top: 24px; }
    .d-none { display: none !important; }
    .form-group { margin-bottom: 18px; }
    .form-group > label { display: block; margin-bottom: 7px; }
    .form-control { display: block; width: 100%; font: inherit; color: #212529; outline: none; }
    .form-check { display: flex; align-items: center; gap: 8px; }
    .form-check > label { margin: 0; }
    .form-check input { width: 16px; height: 16px; margin: 0; accent-color: #e12454; }
    .btn-login { display: flex; width: 100%; align-items: center; justify-content: center; font: inherit; font-weight: 700; cursor: pointer; }
    #loginBtnText, #loginBtnSpinner { display: inline-flex; align-items: center; gap: 8px; }
    .spinner { width: 16px; height: 16px; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .alert-danger { margin-bottom: 18px; padding: 10px 14px; border-radius: 10px; background: #fdecef; color: #9b1638; border: 1px solid #f6c3ce; }
    .icon { width: 1em; height: 1em; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    :root {
      --navy: #223a66;
      --navy-dark: #101d38;
      --red: #e12454;
      --ease: cubic-bezier(.2, .8, .2, 1);
    }

    body {
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      overflow-x: hidden;
      background: linear-gradient(-45deg, #101d38, #223a66, #2b5288, #5a2350);
      background-size: 400% 400%;
      animation: bgShift 14s ease infinite;
    }

    /* ---------- Background decoration ---------- */
    .bg-layer { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }

    .blob { position: absolute; border-radius: 50%; filter: blur(70px); opacity: .45; animation: drift 12s ease-in-out infinite alternate; }
    .blob-1 { width: 340px; height: 340px; background: var(--red); top: -100px; left: -80px; }
    .blob-2 { width: 400px; height: 400px; background: #2ec4ff; bottom: -150px; right: -100px; animation-delay: -6s; }

    .float-icon { position: absolute; bottom: -60px; color: rgba(255, 255, 255, .16); animation: floatUp linear infinite; }

    /* ---------- Card ---------- */
    .login-wrap {
      position: relative;
      z-index: 1;
      display: flex;
      width: 100%;
      max-width: 900px;
      background: #fff;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 30px 80px rgba(0, 0, 0, .4);
      animation: cardIn .8s var(--ease) both;
    }

    .brand-panel {
      position: relative;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 45px 40px;
      color: #fff;
      background: linear-gradient(160deg, var(--navy) 0%, var(--navy-dark) 100%);
      overflow: hidden;
    }
    .brand-panel::before,
    .brand-panel::after {
      content: "";
      position: absolute;
      border: 1px solid rgba(255, 255, 255, .12);
      border-radius: 50%;
      animation: ripple 6s ease-out infinite;
      width: 420px; height: 420px; top: -180px; right: -180px;
    }
    .brand-panel::after { animation-delay: -3s; }

    .heart-badge {
      width: 72px; height: 72px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 20px;
      background: var(--red);
      font-size: 38px;
      margin-bottom: 25px;
      animation: heartbeat 1.6s ease-in-out infinite;
    }
    .brand-panel h2 { color: #fff; font-weight: 700; margin-bottom: 10px; }
    .brand-panel p { color: rgba(255, 255, 255, .72); }

    .ecg { width: 100%; height: 80px; margin-top: 25px; }
    .ecg path {
      fill: none;
      stroke: #ff5c85;
      stroke-width: 2.5;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-dasharray: 100;
      stroke-dashoffset: 100;
      filter: drop-shadow(0 0 6px #ff5c85);
      animation: ecgDraw 3s linear infinite;
    }

    .form-panel { flex: 1; padding: 45px 40px; }

    .login-logo { height: 68px; width: auto; max-width: 100%; border-radius: 8px; object-fit: contain; }

    /* ---------- Staggered entrance ---------- */
    .reveal { animation: fadeUp .6s var(--ease) both; animation-delay: calc(var(--i) * 90ms + 250ms); }

    /* ---------- Inputs ---------- */
    .input-box { position: relative; }
    .input-box .form-control {
      height: 50px;
      padding: 10px 46px;
      border: 2px solid #e6e9f2;
      border-radius: 12px;
      background: #f8f9fc;
      transition: border-color .25s, box-shadow .25s, background .25s, transform .25s;
    }
    .input-box .form-control:focus {
      background: #fff;
      border-color: var(--red);
      box-shadow: 0 8px 20px rgba(225, 36, 84, .14);
      transform: translateY(-2px);
    }
    .input-icon {
      position: absolute; left: 16px; top: 50%;
      transform: translateY(-50%);
      z-index: 2;
      color: #9aa3b8;
      font-size: 18px;
      transition: color .25s, transform .25s;
    }
    .input-box:focus-within .input-icon { color: var(--red); transform: translateY(-60%) scale(1.15); }

    .toggle-pass {
      position: absolute; right: 8px; top: 50%;
      transform: translateY(-50%);
      z-index: 2;
      border: 0; background: none;
      padding: 6px 8px;
      color: #9aa3b8;
      font-size: 18px;
      cursor: pointer;
    }
    .toggle-pass:hover, .toggle-pass:focus { color: var(--navy); }

    /* ---------- Button ---------- */
    .btn-login {
      position: relative;
      overflow: hidden;
      height: 52px;
      border: 0;
      border-radius: 50px;
      color: #fff;
      font-weight: 700;
      letter-spacing: .5px;
      background: linear-gradient(90deg, var(--red), #b51d55, var(--navy), var(--red));
      background-size: 300% 100%;
      transition: background-position .6s, transform .25s, box-shadow .25s;
    }
    .btn-login:hover {
      color: #fff;
      background-position: 100% 0;
      transform: translateY(-3px);
      box-shadow: 0 12px 25px rgba(225, 36, 84, .35);
    }
    .btn-login:active { transform: translateY(0); }
    .btn-login::after {
      content: "";
      position: absolute; top: 0; left: -75%;
      width: 50%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .4), transparent);
      transform: skewX(-20deg);
      animation: shine 3.5s ease-in-out infinite;
    }
    .btn-login:disabled { color: #fff; opacity: .85; transform: none; cursor: wait; }

    .shake { animation: shake .5s ease .7s both; }

    .back-link { display: inline-block; transition: transform .25s, color .25s; }
    .back-link:hover { transform: translateX(-5px); color: var(--red) !important; text-decoration: none; }

    /* ---------- Keyframes ---------- */
    @keyframes bgShift { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
    @keyframes drift { to { transform: translate(60px, 50px) scale(1.15); } }
    @keyframes floatUp { to { transform: translateY(-120vh) rotate(360deg); } }
    @keyframes cardIn { from { opacity: 0; transform: translateY(40px) scale(.95); } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } }
    @keyframes ripple { from { transform: scale(.5); opacity: 1; } to { transform: scale(1.4); opacity: 0; } }
    @keyframes heartbeat { 0%, 40%, 100% { transform: scale(1); } 10%, 30% { transform: scale(1.12); } 20% { transform: scale(1); } }
    @keyframes ecgDraw { 0% { stroke-dashoffset: 100; } 70%, 85% { stroke-dashoffset: 0; } 100% { stroke-dashoffset: -100; } }
    @keyframes shine { 0%, 60% { left: -75%; } 100% { left: 130%; } }
    @keyframes shake { 0%, 100% { transform: translateX(0); } 20%, 60% { transform: translateX(-8px); } 40%, 80% { transform: translateX(8px); } }

    /* ---------- Responsive ---------- */
    @media (max-width: 767px) {
      .login-wrap { max-width: 430px; }
      .brand-panel { display: none; }
      .form-panel { padding: 35px 25px; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation: none !important; transition: none !important; }
      .ecg path { stroke-dashoffset: 0; }
      .float-icon { display: none; }
    }
  </style>
</head>
<body>
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M20.8 5.6a5.4 5.4 0 0 0-7.6 0L12 6.8l-1.2-1.2a5.4 5.4 0 1 0-7.6 7.6L12 22l8.8-8.8a5.4 5.4 0 0 0 0-7.6z"/><path d="M5 12h3l2-3 3 6 2-3h4"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><path d="M4 4l16 16"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></symbol>
    <symbol id="i-pill" viewBox="0 0 24 24"><rect x="2" y="8" width="20" height="8" rx="4" transform="rotate(-45 12 12)"/><path d="m9 9 6 6"/></symbol>
  </svg>
  <div class="bg-layer" aria-hidden="true">
    <span class="blob blob-1"></span>
    <span class="blob blob-2"></span>
    <svg class="icon float-icon" style="left:6%;  font-size:42px; animation-duration:16s;" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-heart"/></svg>
    <svg class="icon float-icon" style="left:20%; font-size:28px; animation-duration:21s; animation-delay:-8s;" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pill"/></svg>
    <svg class="icon float-icon" style="left:76%; font-size:48px; animation-duration:19s; animation-delay:-4s;" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-heart"/></svg>
    <svg class="icon float-icon" style="left:90%; font-size:30px; animation-duration:14s; animation-delay:-10s;" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-plus"/></svg>
    <svg class="icon float-icon" style="left:55%; font-size:34px; animation-duration:24s; animation-delay:-15s;" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-plus"/></svg>
  </div>

  <main class="login-wrap">
    <section class="brand-panel">
      <div class="heart-badge reveal-badge" aria-hidden="true"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-heart"/></svg></div>
      <h2 class="reveal" style="--i:1">Welcome Back!</h2>
      <p class="reveal mb-0" style="--i:2">Sign in to manage the Max Cure Hospital backoffice.</p>
      <svg class="ecg" viewBox="0 0 320 80" preserveAspectRatio="none" aria-hidden="true">
        <path pathLength="100" d="M0 45 H70 L82 32 L94 45 H112 L122 55 L138 8 L154 72 L166 45 H205 L220 28 L236 45 H320" />
      </svg>
    </section>

    <section class="form-panel">
      <div class="text-center mb-4 reveal" style="--i:0">
        <img src="{{ asset('images/logo.webp') }}" alt="Max Cure Hospital" class="login-logo mb-3">
        <h4 class="font-weight-bold text-dark mb-1">Max Cure Hospital</h4>
        <p class="text-muted mb-0">Backoffice Admin Login</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 shake" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('backoffice.login.submit') }}" id="loginForm">
        @csrf
        <div class="form-group reveal" style="--i:1">
          <label for="email" class="font-weight-bold">Email Address</label>
          <div class="input-box">
            <svg class="icon input-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-mail"/></svg>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              class="form-control"
              placeholder="admin@maxcurehospital.com"
              autocomplete="username"
              required
              autofocus
            >
          </div>
        </div>

        <div class="form-group reveal" style="--i:2">
          <label for="password" class="font-weight-bold">Password</label>
          <div class="input-box">
            <svg class="icon input-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-lock"/></svg>
            <input
              type="password"
              id="password"
              name="password"
              class="form-control"
              placeholder="Enter your password"
              autocomplete="current-password"
              required
            >
            <button type="button" class="toggle-pass" id="togglePass" aria-label="Show password">
              <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-eye"/></svg>
            </button>
          </div>
        </div>

        <div class="form-group form-check reveal" style="--i:3">
          <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
          <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <div class="reveal mt-4" style="--i:4">
          <button type="submit" id="loginBtn" class="btn btn-login btn-block">
            <span id="loginBtnText">Sign In <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-arrow"/></svg></span>
            <span id="loginBtnSpinner" class="d-none">
              <span class="spinner" aria-hidden="true"></span>
              Signing in...
            </span>
          </button>
        </div>
      </form>

      <div class="text-center mt-4 reveal" style="--i:5">
        <a href="{{ route('home') }}" class="text-muted small back-link">&larr; Back to Website</a>
      </div>
    </section>
  </main>

  <script>
    var btn = document.getElementById('loginBtn');
    var btnText = document.getElementById('loginBtnText');
    var btnSpinner = document.getElementById('loginBtnSpinner');

    function setLoading(loading) {
      btn.disabled = loading;
      btnText.classList.toggle('d-none', loading);
      btnSpinner.classList.toggle('d-none', !loading);
    }

    document.getElementById('loginForm').addEventListener('submit', function () {
      setLoading(true);
    });

    // Browser ke Back button se wapas aane par button atka na rahe
    window.addEventListener('pageshow', function () {
      setLoading(false);
    });

    document.getElementById('togglePass').addEventListener('click', function () {
      var input = document.getElementById('password');
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      this.querySelector('use').setAttribute('href', show ? '#i-eye-off' : '#i-eye');
      this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  </script>
</body>
</html>