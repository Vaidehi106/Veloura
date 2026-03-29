<?php
include "db.php";

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $sql)) {
        header("Location: login.php"); exit;
    } else {
        $error = "Username already taken or an error occurred.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Create Account</title>
  <link rel="stylesheet" href="veloura.css">
  <style>
    body { display: flex; min-height: 100vh; }

    .v-auth-left {
      flex: 1;
      background: var(--bg2);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      border-right: 1px solid var(--border);
      padding: 60px; position: relative; overflow: hidden;
    }
    .v-auth-left::before {
      content: '';
      position: absolute; inset: 0;
      background: radial-gradient(ellipse at 70% 50%, rgba(201,168,76,.07) 0%, transparent 70%);
    }
    .v-auth-brand { position: relative; text-align: center; }
    .v-auth-brand .logo {
      font-family: 'Playfair Display', serif;
      font-size: 3rem; letter-spacing: .18em;
      color: var(--gold); display: block; margin-bottom: 12px;
    }
    .v-auth-brand .logo em { font-style: italic; color: var(--gold-lt); }
    .v-auth-brand .tagline {
      font-size: .8rem; letter-spacing: .25em; text-transform: uppercase; color: var(--muted);
    }
    .v-perks { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; width: 100%; max-width: 280px; }
    .v-perk { display: flex; align-items: center; gap: 14px; }
    .v-perk-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold); flex-shrink: 0; }
    .v-perk span { font-size: .85rem; color: var(--muted); letter-spacing: .03em; }

    .v-auth-right {
      width: 480px; min-width: 400px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 60px 56px;
    }
    .v-auth-right h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; color: var(--text); margin-bottom: 6px;
    }
    .v-auth-right .subtitle { font-size: .85rem; color: var(--muted); margin-bottom: 36px; }
    .v-auth-form { width: 100%; }
    .v-auth-form .v-btn-primary { width: 100%; padding: 14px; font-size: .85rem; margin-top: 8px; }
    .v-auth-footer { margin-top: 28px; text-align: center; font-size: .85rem; color: var(--muted); }
    .v-auth-footer a { color: var(--gold); text-decoration: none; }
    .v-auth-footer a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="v-auth-left">
  <div class="v-auth-brand">
    <span class="logo">VELO<em>URA</em></span>
    <span class="tagline">Luxury Beauty &amp; Skincare</span>
  </div>
  <div class="v-perks">
    <div class="v-perk"><div class="v-perk-dot"></div><span>Curated luxury makeup &amp; skincare</span></div>
    <div class="v-perk"><div class="v-perk-dot"></div><span>Exclusive member-only offers</span></div>
    <div class="v-perk"><div class="v-perk-dot"></div><span>Seamless shopping experience</span></div>
  </div>
</div>

<div class="v-auth-right">
  <h2>Create Account</h2>
  <p class="subtitle">Join the Veloura community</p>

  <?php if ($error): ?>
    <div class="v-alert v-alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" class="v-auth-form">
    <div class="v-form-group">
      <label class="v-label">Username</label>
      <input type="text" name="username" class="v-input" placeholder="Choose a username" required>
    </div>
    <div class="v-form-group">
      <label class="v-label">Password</label>
      <input type="password" name="password" class="v-input" placeholder="Create a password" required>
    </div>
    <div class="v-form-group">
      <label class="v-label">Account Type</label>
      <select name="role" class="v-input v-select">
        <option value="user">Customer</option>
        <option value="admin">Administrator</option>
      </select>
    </div>
    <button type="submit" class="v-btn v-btn-primary">Create Account</button>
  </form>

  <div class="v-auth-footer">
    Already have an account? <a href="login.php">Sign in</a>
  </div>
</div>

</body>
</html>
