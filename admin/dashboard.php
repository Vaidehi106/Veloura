<?php
session_start();
include "../db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}

$users    = mysqli_query($conn, "SELECT * FROM users");
$products = mysqli_query($conn, "SELECT * FROM inventory");
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM inventory WHERE is_deleted=0"));
$total_users    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$deleted        = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM inventory WHERE is_deleted=1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Admin Dashboard</title>
  <link rel="stylesheet" href="../veloura.css">
  <style>
    .v-layout { display: flex; min-height: 100vh; }
    .v-sidebar {
      width: 240px; background: var(--bg2);
      border-right: 1px solid var(--border);
      display: flex; flex-direction: column;
      padding: 32px 0; position: fixed;
      top: 0; left: 0; height: 100vh;
    }
    .v-sidebar .logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem; letter-spacing: .15em;
      color: var(--gold); padding: 0 28px 32px;
      border-bottom: 1px solid var(--border);
    }
    .v-sidebar .logo em { font-style: italic; color: var(--gold-lt); }
    .v-sidebar-label {
      font-size: .65rem; letter-spacing: .18em; text-transform: uppercase;
      color: var(--muted); padding: 24px 28px 8px;
    }
    .v-sidebar a {
      display: flex; align-items: center; gap: 10px;
      padding: 11px 28px; color: var(--muted);
      text-decoration: none; font-size: .88rem;
      transition: color .2s, background .2s;
      border-left: 2px solid transparent;
    }
    .v-sidebar a:hover, .v-sidebar a.active {
      color: var(--gold); background: rgba(201,168,76,.06);
      border-left-color: var(--gold);
    }
    .v-sidebar .v-sidebar-bottom {
      margin-top: auto; padding: 0 28px;
    }
    .v-sidebar .v-sidebar-bottom a {
      padding: 11px 0; border-left: none; color: var(--muted);
    }
    .v-sidebar .v-sidebar-bottom a:hover { color: #e74c3c; background: transparent; }

    .v-main { margin-left: 240px; flex: 1; }

    .v-stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; padding: 32px 48px 0; }
    .v-stat {
      background: var(--bg2); border: 1px solid var(--border);
      border-radius: 10px; padding: 24px 28px;
    }
    .v-stat-label { font-size: .72rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; }
    .v-stat-value { font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--gold); }
    .v-stat-sub { font-size: .8rem; color: var(--muted); margin-top: 4px; }

    .v-section-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem; color: var(--text);
      margin-bottom: 20px;
    }

    .v-role-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .72rem; }
    .v-role-admin { background: rgba(201,168,76,.12); color: var(--gold); border: 1px solid var(--border); }
    .v-role-user  { background: rgba(255,255,255,.05); color: var(--muted); border: 1px solid rgba(255,255,255,.08); }
  </style>
</head>
<body>

<div class="v-layout">
  <aside class="v-sidebar">
    <div class="logo">VELO<em>URA</em></div>
    <div class="v-sidebar-label">Admin Panel</div>
    <a href="dashboard.php" class="active">Overview</a>
    <a href="create.php">Add Product</a>
    <a href="../index.php">View Shop</a>
    <div class="v-sidebar-label">Account</div>
    <div class="v-sidebar-bottom">
      <a href="../logout.php">Sign Out</a>
    </div>
  </aside>

  <main class="v-main">
    <div class="v-page-header">
      <div>
        <h1>Dashboard</h1>
        <p>Welcome back, <?= htmlspecialchars($_SESSION['username']) ?></p>
      </div>
      <a href="create.php" class="v-btn v-btn-primary">+ Add Product</a>
    </div>

    <div class="v-stats">
      <div class="v-stat">
        <div class="v-stat-label">Active Products</div>
        <div class="v-stat-value"><?= $total_products ?></div>
        <div class="v-stat-sub">Listed in shop</div>
      </div>
      <div class="v-stat">
        <div class="v-stat-label">Registered Users</div>
        <div class="v-stat-value"><?= $total_users ?></div>
        <div class="v-stat-sub">Total accounts</div>
      </div>
      <div class="v-stat">
        <div class="v-stat-label">Archived</div>
        <div class="v-stat-value"><?= $deleted ?></div>
        <div class="v-stat-sub">Soft-deleted products</div>
      </div>
    </div>

    <div class="v-section" style="margin-top:32px">
      <div class="v-section-title">All Products</div>
      <div class="v-card" style="padding:0;overflow:hidden">
        <table class="v-table">
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Brand</th><th>Price</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $products = mysqli_query($conn, "SELECT * FROM inventory");
            while ($p = mysqli_fetch_assoc($products)): ?>
            <tr>
              <td style="color:var(--muted)">#<?= $p['id'] ?></td>
              <td><?= htmlspecialchars($p['name']) ?></td>
              <td style="color:var(--muted)"><?= htmlspecialchars($p['brand']) ?></td>
              <td>₹<?= number_format($p['price'],2) ?></td>
              <td>
                <?php if ($p['is_deleted']): ?>
                  <span class="v-badge v-badge-deleted">Archived</span>
                <?php else: ?>
                  <span class="v-badge v-badge-active">Active</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($p['is_deleted'] == 0): ?>
                  <a href="edit.php?id=<?= $p['id'] ?>" class="v-btn v-btn-outline v-btn-sm">Edit</a>
                  <a href="delete.php?id=<?= $p['id'] ?>"
                     onclick="return confirm('Delete this product?')"
                     class="v-btn v-btn-danger v-btn-sm" style="margin-left:6px">Delete</a>
                <?php else: ?>
                  <a href="restore.php?id=<?= $p['id'] ?>" class="v-btn v-btn-outline v-btn-sm">Restore</a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="v-section">
      <div class="v-section-title">All Users</div>
      <div class="v-card" style="padding:0;overflow:hidden">
        <table class="v-table">
          <thead>
            <tr><th>ID</th><th>Username</th><th>Role</th></tr>
          </thead>
          <tbody>
            <?php
            $users = mysqli_query($conn, "SELECT * FROM users");
            while ($u = mysqli_fetch_assoc($users)): ?>
            <tr>
              <td style="color:var(--muted)">#<?= $u['id'] ?></td>
              <td><?= htmlspecialchars($u['username']) ?></td>
              <td>
                <span class="v-role-badge <?= $u['role']==='admin' ? 'v-role-admin' : 'v-role-user' ?>">
                  <?= ucfirst($u['role']) ?>
                </span>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

</body>
</html>
