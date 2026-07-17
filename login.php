<?php
session_start();
include("config.php");

if(isset($_GET['logout'])){
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

if(isset($_SESSION['username'])){
    header("Location: chat.php");
    exit();
}

$error = '';
$autoOpen = false;
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE username = ?");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hash);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        if($hash && (password_verify($password, $hash) || $password === $hash)){
            $_SESSION['username'] = $username;
            // Auto-upgrade plain text password to bcrypt hash
            if($password === $hash){
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE username = ?");
                mysqli_stmt_bind_param($upd, "ss", $newHash, $username);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }
            header("Location: chat.php");
            exit();
        } else {
            $error = "Invalid username or password";
            $autoOpen = true;
        }
    } else {
        $error = "DB Error: " . mysqli_error($conn);
        $autoOpen = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>LinkUp — Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
@font-face {
  font-family: 'Material Icons Round';
  font-style: normal;
  font-weight: 400;
  src: url(https://fonts.gstatic.com/s/materialiconsround/v108/LDItaoyNOAY6Uewc665JcIzCKsKc_M9q.woff2) format('woff2');
}
.material-icons-round {
  font-family: 'Material Icons Round';
  font-weight: normal;
  font-style: normal;
  font-size: 24px;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-smoothing: antialiased;
  font-feature-settings: 'liga';
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Inter', sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: radial-gradient(ellipse at 50% 0%, #1a2a4a 0%, #0d1b2e 40%, #07111f 100%);
  padding: 20px;
}

.wrapper {
  position: relative;
  z-index: 1;
  display: flex;
  width: 820px;
  height: 540px;
  border-radius: 24px;
  overflow: hidden;
  animation: wrapperGlow 4s ease-in-out infinite;
}
@keyframes wrapperGlow {
  0%,100% {
    box-shadow:
      0 0 0 1px rgba(99,102,241,0.3),
      0 0 30px rgba(99,102,241,0.25),
      0 0 60px rgba(59,130,246,0.15);
  }
  50% {
    box-shadow:
      0 0 0 1.5px rgba(139,92,246,0.5),
      0 0 50px rgba(99,102,241,0.45),
      0 0 90px rgba(59,130,246,0.25);
  }
}

.left {
  width: 50%;
  background: linear-gradient(150deg, #4f46e5 0%, #2563eb 60%, #1e40af 100%);
  padding: 44px 40px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  position: relative;
  overflow: hidden;
  cursor: pointer;
  transition: filter .2s;
  animation: panelGlow 4s ease-in-out infinite;
}
@keyframes panelGlow {
  0%,100% { box-shadow: 0 0 40px rgba(99,102,241,0.4), inset 0 1px 0 rgba(255,255,255,0.12); }
  50%      { box-shadow: 0 0 60px rgba(99,102,241,0.65), inset 0 1px 0 rgba(255,255,255,0.18); }
}
.left:hover { filter: brightness(1.04); }
.left .deco1 {
  position: absolute;
  width: 280px; height: 280px;
  background: rgba(255,255,255,.06);
  border-radius: 50%;
  top: -80px; right: -60px;
  pointer-events: none;
}
.left .deco2 {
  position: absolute;
  width: 180px; height: 180px;
  background: rgba(255,255,255,.05);
  border-radius: 50%;
  bottom: -60px; left: -40px;
  pointer-events: none;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  position: relative;
  z-index: 1;
}
.brand-name { font-size: 18px; font-weight: 700; color: #fff; letter-spacing: -.3px; }

.left-body { z-index: 1; }
.left-title { font-size: 28px; font-weight: 700; color: #fff; line-height: 1.25; margin-bottom: 12px; }
.left-sub { font-size: 13px; color: rgba(255,255,255,.65); line-height: 1.65; }

.features { position: relative; z-index: 1; }
.feat { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
.feat-icon {
  width: 30px; height: 30px;
  background: rgba(255,255,255,.15);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  border: 1px solid rgba(255,255,255,.15);
  flex-shrink: 0;
  animation: iconGlow 3s ease-in-out infinite;
}
@keyframes iconGlow {
  0%,100% { box-shadow: 0 0 8px rgba(139,92,246,0.35); }
  50%      { box-shadow: 0 0 16px rgba(139,92,246,0.65); }
}
.feat-icon .material-icons-round { font-size: 15px; color: rgba(255,255,255,.9); }
.feat-text { font-size: 13px; color: rgba(255,255,255,.8); font-weight: 500; }

.cta-hint {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(255,255,255,.15);
  border: 1px solid rgba(255,255,255,.25);
  border-radius: 20px;
  padding: 8px 16px;
  font-size: 12px; font-weight: 600;
  color: rgba(255,255,255,.9);
  margin-top: 18px;
  transition: background .2s;
  animation: hintGlow 2.5s ease-in-out infinite;
}
@keyframes hintGlow {
  0%,100% { box-shadow: 0 0 10px rgba(255,255,255,0.14); }
  50%      { box-shadow: 0 0 20px rgba(255,255,255,0.28); }
}
.left:hover .cta-hint { background: rgba(255,255,255,.22); }
.dot {
  width: 7px; height: 7px; border-radius: 50%;
  background: #fff;
  animation: blink 1.8s ease-in-out infinite;
}
@keyframes blink { 0%,100%{opacity:.3;} 50%{opacity:1;} }

.right {
  width: 50%;
  background: #ffffff;
  padding: 44px 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  border-left: 1px solid rgba(99,102,241,0.15);
}

.wrapper.state-0 .left  { width: 100%; border-radius: 24px; transition: width .7s cubic-bezier(.77,0,.18,1), border-radius .7s; cursor: pointer; }
.wrapper.state-0 .right { width: 0; overflow: hidden; opacity: 0; transition: width .7s cubic-bezier(.77,0,.18,1), opacity .3s; pointer-events: none; }
.wrapper.state-1 .left  { width: 50%; border-radius: 0; transition: width .7s cubic-bezier(.77,0,.18,1), border-radius .7s; }
.wrapper.state-1 .right { width: 50%; opacity: 1; overflow: auto; transition: width .7s cubic-bezier(.77,0,.18,1), opacity .4s .4s; pointer-events: all; display: flex; flex-direction: column; justify-content: center; }

.form-title { font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
.form-sub   { font-size: 13px; color: #64748b; margin-bottom: 24px; }

.field-label {
  display: block;
  font-size: 11px; font-weight: 600;
  color: #475569; letter-spacing: .5px;
  text-transform: uppercase;
  margin-bottom: 5px;
}
.field-wrap { position: relative; margin-bottom: 16px; }
.field-wrap .material-icons-round {
  position: absolute; left: 13px; top: 50%;
  transform: translateY(-50%);
  font-size: 17px; color: #94a3b8;
  pointer-events: none;
}
.field-input {
  width: 100%;
  padding: 12px 16px 12px 42px;
  border: 1.5px solid #e2e8f0;
  border-radius: 10px;
  font-size: 13.5px; color: #0f172a;
  background: #f8fafc;
  outline: none;
  transition: all .2s;
  font-family: 'Inter', sans-serif;
}
.field-input:focus {
  border-color: #4f46e5;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(79,70,229,.1);
}
.field-input::placeholder { color: #94a3b8; }
.pw-toggle {
  position: absolute; right: 12px; top: 50%;
  transform: translateY(-50%);
  background: none; border: none;
  cursor: pointer; color: #94a3b8;
  display: flex; transition: color .15s;
}
.pw-toggle:hover { color: #64748b; }
.pw-toggle .material-icons-round { font-size: 17px; }

.error-box {
  display: flex; align-items: center; gap: 8px;
  background: #fef2f2; border: 1px solid #fecaca;
  color: #dc2626; border-radius: 10px;
  padding: 10px 14px; font-size: 13px;
  margin-bottom: 16px;
}
.error-box .material-icons-round { font-size: 17px; flex-shrink: 0; }

.btn-main {
  width: 100%; padding: 13px;
  background: linear-gradient(135deg, #4f46e5, #2563eb);
  color: #fff; border: none; border-radius: 10px;
  font-size: 14px; font-weight: 600;
  cursor: pointer; font-family: 'Inter', sans-serif;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: all .2s;
  margin-bottom: 16px;
  animation: btnGlow 3s ease-in-out infinite;
}
@keyframes btnGlow {
  0%,100% { box-shadow: 0 0 12px rgba(79,70,229,0.45); }
  50%      { box-shadow: 0 0 22px rgba(79,70,229,0.7); }
}
.btn-main:hover { transform: translateY(-1px); }
.btn-main:active { transform: translateY(0); }
.btn-main .material-icons-round { font-size: 17px; }

.or-row { text-align: center; font-size: 12px; color: #94a3b8; margin-bottom: 12px; }
.btn-sec {
  width: 100%; padding: 12px;
  background: none;
  border: 1.5px solid #e2e8f0;
  border-radius: 10px;
  font-size: 13px; font-weight: 600; color: #374151;
  cursor: pointer; font-family: 'Inter', sans-serif;
  transition: all .2s; text-decoration: none;
  display: block; text-align: center;
  margin-bottom: 20px;
}
.btn-sec:hover { border-color: #4f46e5; color: #4f46e5; }

.trust-row { display: flex; justify-content: center; gap: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
.trust-item { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #94a3b8; }
.trust-item .material-icons-round { font-size: 14px; color: #a5b4fc; }

body::after {
  content: '';
  position: fixed;
  inset: 0;
  background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(255,255,255,0.012) 2px, rgba(255,255,255,0.012) 4px);
  pointer-events: none;
  z-index: 0;
}
</style>
</head>
<body>

<div class="wrapper <?php echo $autoOpen ? 'state-1' : 'state-0'; ?>" id="wrapper">

  <!-- LEFT -->
  <div class="left" id="leftPanel" onclick="openForm()">
    <div class="deco1"></div>
    <div class="deco2"></div>

    <div class="brand">
      <span class="material-icons-round" style="color:#fff;font-size:26px;">chat_bubble</span>
      <span class="brand-name">LinkUp</span>
    </div>

    <div class="left-body">
      <div class="left-title">Real-Time Chat,<br>Instantly Synced.</div>
      <div class="left-sub">Experience seamless real-time messaging with typing indicators, reactions, voice messages and more.</div>
    </div>

    <div class="features">
      <?php foreach([
        ['bolt',     'Real-time sync every 350ms'],
        ['lock',     'bcrypt encrypted passwords'],
        ['group',    'Group chat support'],
        ['push_pin', 'Pin important messages'],
      ] as $f): ?>
      <div class="feat">
        <div class="feat-icon">
          <span class="material-icons-round"><?= $f[0] ?></span>
        </div>
        <span class="feat-text"><?= $f[1] ?></span>
      </div>
      <?php endforeach; ?>

      <div class="cta-hint">
        <div class="dot"></div>
        Click to sign in
        <span class="material-icons-round" style="font-size:15px;">arrow_forward</span>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right" id="rightPanel">

    <div class="form-title">Welcome back</div>
    <div class="form-sub">Sign in to your LinkUp account</div>

    <?php if($error): ?>
    <div class="error-box">
      <span class="material-icons-round">error_outline</span>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
      <input type="hidden" name="login" value="1">

      <label class="field-label">Username</label>
      <div class="field-wrap">
        <span class="material-icons-round">person_outline</span>
        <input type="text" name="username" class="field-input" placeholder="Enter your username" required autofocus>
      </div>

      <label class="field-label">Password</label>
      <div class="field-wrap" style="margin-bottom:20px;">
        <span class="material-icons-round">lock_outline</span>
        <input type="password" name="password" id="pwField" class="field-input" placeholder="Enter your password" required>
        <button type="button" class="pw-toggle" onclick="togglePw()">
          <span class="material-icons-round" id="pwIcon">visibility_off</span>
        </button>
      </div>

      <button type="submit" class="btn-main">
        <span class="material-icons-round">login</span>Sign In
      </button>
    </form>

    <div class="or-row">Don't have an account?</div>
    <a href="register.php" class="btn-sec">Create Account</a>

    <div class="trust-row">
      <div class="trust-item"><span class="material-icons-round">lock</span>Encrypted</div>
      <div class="trust-item"><span class="material-icons-round">bolt</span>Real-time</div>
      <div class="trust-item"><span class="material-icons-round">verified</span>Secure</div>
    </div>

  </div>
</div>

<script>
let opened = <?php echo $autoOpen ? 'true' : 'false'; ?>;

function openForm() {
  if (opened) return;
  opened = true;
  document.getElementById('wrapper').className = 'wrapper state-1';
  setTimeout(function(){
    var uField = document.querySelector('input[name="username"]');
    if(uField) uField.focus();
  }, 750);
  document.getElementById('leftPanel').onclick = null;
  document.getElementById('leftPanel').style.cursor = 'default';
}

function togglePw() {
  const f = document.getElementById('pwField');
  const i = document.getElementById('pwIcon');
  f.type = f.type === 'password' ? 'text' : 'password';
  i.textContent = f.type === 'password' ? 'visibility_off' : 'visibility';
}
</script>

</body>
</html>