<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = md5($_POST['password']);

    $sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log In — Mini Store</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #111;
    font-family: 'Segoe UI', Arial, sans-serif;
  }

  
  .card {
    background: #1a1a1a;
    border: 1px solid #2e2e2e;
    border-radius: 12px;
    width: 100%;
    max-width: 400px;
    overflow: hidden;
    box-shadow: 0 24px 64px rgba(0,0,0,.6);
  }


  .card-header {
    background: #222;
    border-bottom: 1px solid #2e2e2e;
    padding: 32px 32px 24px;
    text-align: center;
  }
  .brand-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: #fff;
    border-radius: 10px;
    margin-bottom: 14px;
    font-size: 22px;
    font-weight: 800;
    color: #111;
    letter-spacing: -1px;
  }
  .card-header h1 {
    font-size: 20px;
    font-weight: 700;
    color: #f5f5f5;
    letter-spacing: .3px;
  }
  .card-header p {
    font-size: 13px;
    color: #777;
    margin-top: 4px;
  }


  .card-body { padding: 28px 32px 32px; }

  .alert-error {
    background: #2a1a1a;
    border: 1px solid #5a2222;
    color: #f87171;
    padding: 11px 14px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 20px;
  }


  .form-group { margin-bottom: 18px; }

  label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #999;
    margin-bottom: 7px;
    text-transform: uppercase;
    letter-spacing: .7px;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 11px 14px;
    background: #111;
    border: 1px solid #333;
    border-radius: 7px;
    font-size: 14px;
    color: #f0f0f0;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  input::placeholder { color: #555; }
  input:focus {
    border-color: #777;
    box-shadow: 0 0 0 3px rgba(255,255,255,.05);
  }


  .pw-wrap { position: relative; }
  .pw-wrap input { padding-right: 44px; }
  .pw-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: #555;
    display: flex;
    align-items: center;
    transition: color .2s;
  }
  .pw-toggle:hover { color: #ccc; }
  .pw-toggle svg {
    width: 18px; height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
  }


  .strength-bar-wrap {
    display: flex;
    gap: 4px;
    margin-top: 8px;
  }
  .strength-bar-wrap span {
    flex: 1;
    height: 3px;
    border-radius: 2px;
    background: #2e2e2e;
    transition: background .3s;
  }
  .s-1 { background: #7f1d1d !important; }
  .s-2 { background: #92400e !important; }
  .s-3 { background: #854d0e !important; }
  .s-4 { background: #166534 !important; }


  .req-list {
    margin-top: 8px;
    display: flex;
    flex-direction: column;
    gap: 3px;
  }
  .req {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: #555;
    transition: color .2s;
  }
  .req-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #333;
    flex-shrink: 0;
    transition: background .2s;
  }
  .req.met { color: #9ca3af; }
  .req.met .req-dot { background: #4ade80; }


  .btn-login {
    width: 100%;
    margin-top: 60px;
    padding: 12px;
    background: #fff;
    color: #111;
    border: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    letter-spacing: .4px;
    transition: background .18s;
  }
  .btn-login:hover  { background: #e0e0e0; }
  .btn-login:active { background: #bbb; }
</style>
</head>
<body>

<div class="card">
  <div class="card-header">
    <div class="brand-mark">MS</div>
    <h1>Mini Store System</h1>
    <p>Inventory &amp; Sales Management</p>
  </div>

  <div class="card-body">
    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" id="loginForm" novalidate>

      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               placeholder="Enter your username" required autocomplete="username"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="pw-wrap">
          <input type="password" id="password" name="password"
                 placeholder="Enter your password" required autocomplete="current-password"
                 oninput="checkStrength(this.value)">

          <button type="button" class="pw-toggle" onclick="togglePw()" aria-label="Toggle password visibility">
            <svg id="icon-eye" viewBox="0 0 24 24">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            <svg id="icon-eye-off" viewBox="0 0 24 24" style="display:none">
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
              <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>


      <button type="submit" class="btn-login">Log In</button>
    </form>
  </div>
</div>

<script>

  function togglePw() {
    const inp = document.getElementById('password');
    const on  = document.getElementById('icon-eye');
    const off = document.getElementById('icon-eye-off');
    const isHidden = inp.type === 'password';
    inp.type        = isHidden ? 'text' : 'password';
    on.style.display  = isHidden ? 'none' : '';
    off.style.display = isHidden ? ''     : 'none';
  }


  function checkStrength(v) {
    const rules = {
      'r-len':     v.length >= 8,
      'r-lower':   /[a-z]/.test(v),
      'r-upper':   /[A-Z]/.test(v),
      'r-num':     /[0-9]/.test(v),
      'r-special': /[^A-Za-z0-9]/.test(v),
    };

    let score = 0;
    for (const [id, met] of Object.entries(rules)) {
      document.getElementById(id).classList.toggle('met', met);
      if (met) score++;
    }

    const colors = ['', 's-1', 's-2', 's-3', 's-4'];
    ['b1','b2','b3','b4'].forEach((id, i) => {
      const el = document.getElementById(id);
      el.className = '';
      if (score > i) el.classList.add(colors[Math.min(score, 4)]);
    });
  }

  document.getElementById('loginForm').addEventListener('submit', function(e) {
    const v = document.getElementById('password').value;
    const valid = v.length >= 8
               && /[a-z]/.test(v)
               && /[A-Z]/.test(v)
               && /[0-9]/.test(v)
               && /[^A-Za-z0-9]/.test(v);
    if (!valid) {
      e.preventDefault();
      checkStrength(v); 
    }
  });
</script>

</body>
</html>
