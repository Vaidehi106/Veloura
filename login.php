<?php
session_start();
include 'db.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['role'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];
        $role = $_POST['role'];

        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                if ($user['role'] === $role) {
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];
                    if ($role === 'admin') {
                        header("Location: admin/dashboard.php"); exit;
                    } else {
                        header("Location: index.php"); exit;
                    }
                } else { $error = "Incorrect role selected for this account."; }
            } else { $error = "Invalid password."; }
        } else { $error = "No account found with that username."; }
    } else { $error = "Please select a role."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Sign In</title>
  <link rel="stylesheet" href="veloura.css">
  <style>
    body { display: flex; min-height: 100vh; }

    .v-auth-left {
      flex: 1;
      background: var(--bg2);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      border-right: 1px solid var(--border);
      padding: 60px;
      position: relative; overflow: hidden;
    }
    .v-auth-left::before {
      content: '';
      position: absolute; inset: 0;
      background: radial-gradient(ellipse at 30% 50%, rgba(201,168,76,.07) 0%, transparent 70%);
    }
    .v-auth-brand { position: relative; text-align: center; }
    .v-auth-brand .logo {
      font-family: 'Playfair Display', serif;
      font-size: 3rem; letter-spacing: .18em;
      color: var(--gold); display: block; margin-bottom: 12px;
    }
    .v-auth-brand .logo em { font-style: italic; color: var(--gold-lt); }
    .v-auth-brand .tagline {
      font-size: .8rem; letter-spacing: .25em; text-transform: uppercase;
      color: var(--muted);
    }
    .v-auth-ornament {
      margin-top: 48px; display: flex; align-items: center; gap: 16px;
    }
    .v-auth-ornament span { height: 1px; width: 60px; background: var(--border); }
    .v-auth-ornament i { color: var(--gold); font-size: .85rem; letter-spacing: .1em; font-style: normal; }

    .v-auth-right {
      width: 480px; min-width: 400px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 60px 56px;
    }
    .v-auth-right h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; color: var(--text);
      margin-bottom: 6px;
    }
    .v-auth-right .subtitle {
      font-size: .85rem; color: var(--muted);
      margin-bottom: 36px;
    }
    .v-auth-form { width: 100%; }
    .v-auth-form .v-form-group { margin-bottom: 20px; }
    .v-auth-form .v-btn-primary { width: 100%; padding: 14px; font-size: .85rem; margin-top: 8px; }
    .v-auth-footer {
      margin-top: 28px; text-align: center;
      font-size: .85rem; color: var(--muted);
    }
    .v-auth-footer a { color: var(--gold); text-decoration: none; }
    .v-auth-footer a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="v-auth-left">
  <div class="v-auth-brand">
    <span class="logo">VELO<em>URA</em></span>
    <span class="tagline">Luxury Beauty &amp; Skincare</span>
    <div class="v-auth-ornament">
      <span></span><i>Est. 2024</i><span></span>
    </div>
  </div>
</div>

<div class="v-auth-right">
  <h2>Welcome Back</h2>
  <p class="subtitle">Sign in to your Veloura account</p>

  <?php if ($error): ?>
    <div class="v-alert v-alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" class="v-auth-form">
    <div class="v-form-group">
      <label class="v-label">Username</label>
      <input type="text" name="username" class="v-input" placeholder="Enter your username" required>
    </div>
    <div class="v-form-group">
      <label class="v-label">Password</label>
      <input type="password" name="password" class="v-input" placeholder="Enter your password" required>
    </div>
    <div class="v-form-group">
      <label class="v-label">Sign in as</label>
      <select name="role" class="v-input v-select" required>
        <option value="user">Customer</option>
        <option value="admin">Administrator</option>
      </select>
    </div>
    <button type="submit" class="v-btn v-btn-primary">Sign In</button>
  </form>

  <div class="v-auth-footer">
    Don't have an account? <a href="register.php">Create one</a>
  </div>
</div>

</body>
</html>
