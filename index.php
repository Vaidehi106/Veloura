<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php"); exit;
}

$result = mysqli_query($conn, "SELECT * FROM inventory WHERE is_deleted = 0");

$cart_message = '';
if (isset($_SESSION['cart_message'])) {
    $cart_message = $_SESSION['cart_message'];
    unset($_SESSION['cart_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Shop</title>
  <link rel="stylesheet" href="veloura.css">
  <style>
    .v-hero {
      padding: 56px 48px 40px;
      border-bottom: 1px solid var(--border);
      background: linear-gradient(135deg, var(--bg2) 0%, var(--bg) 100%);
      position: relative; overflow: hidden;
    }
    .v-hero::after {
      content: 'VELOURA';
      position: absolute; right: -20px; top: 50%; transform: translateY(-50%);
      font-family: 'Playfair Display', serif;
      font-size: 9rem; letter-spacing: .3em;
      color: rgba(201,168,76,.04); pointer-events: none; white-space: nowrap;
    }
    .v-hero-inner { position: relative; max-width: 600px; }
    .v-hero-label { font-size: .72rem; letter-spacing: .25em; text-transform: uppercase; color: var(--gold); margin-bottom: 12px; }
    .v-hero h1 { font-family: 'Playfair Display', serif; font-size: 2.4rem; line-height: 1.2; color: var(--text); margin-bottom: 10px; }
    .v-hero h1 em { font-style: italic; color: var(--gold-lt); }
    .v-hero p { color: var(--muted); font-size: .92rem; }

    .v-grid-header { padding: 28px 48px 0; display: flex; align-items: center; justify-content: space-between; }
    .v-grid-header h2 { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--text); }
    .v-grid-header .count { font-size: .8rem; color: var(--muted); }

    /* Product card with image */
    .v-product-card { padding: 0; overflow: hidden; }
    .v-product-img {
      width: 100%; height: 200px; object-fit: cover;
      display: block; background: var(--bg3);
      transition: transform .4s ease;
    }
    .v-product-card:hover .v-product-img { transform: scale(1.04); }
    .v-product-img-wrap { overflow: hidden; position: relative; height: 200px; }
    .v-product-no-img {
      width: 100%; height: 200px;
      background: var(--bg3);
      display: flex; align-items: center; justify-content: center;
      font-size: 2.8rem; color: var(--border);
    }
    .v-product-body { padding: 20px 20px 20px; }
    .v-product-body .badge {
      position: static; display: inline-block;
      margin-bottom: 10px;
    }
    .v-product-body h3 { font-family: 'Playfair Display', serif; font-size: 1.05rem; margin-bottom: 4px; }
    .v-product-body .brand { font-size: .78rem; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-bottom: 14px; }
    .v-product-body .price { font-size: 1.25rem; font-weight: 600; color: var(--gold); margin-bottom: 16px; }
    .v-card-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .v-card-actions .v-btn { flex: 1; text-align: center; }
    .v-card-actions form { flex: 1; }
    .v-card-actions form .v-btn { width: 100%; }

    .v-toast {
      position: fixed; bottom: 32px; left: 50%; transform: translateX(-50%);
      background: var(--bg2); border: 1px solid var(--gold);
      color: var(--gold-lt); padding: 14px 28px;
      border-radius: 50px; font-size: .85rem; letter-spacing: .05em;
      box-shadow: 0 8px 32px rgba(0,0,0,.4);
      animation: slideUp .3s ease, fadeOut .3s ease 2.7s forwards;
      z-index: 999;
    }
    @keyframes slideUp { from { transform: translateX(-50%) translateY(20px); opacity: 0; } to { transform: translateX(-50%) translateY(0); opacity: 1; } }
    @keyframes fadeOut { to { opacity: 0; pointer-events: none; } }

    .v-empty { grid-column: 1/-1; text-align: center; padding: 80px 0; color: var(--muted); }
    .v-empty span { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--text); display: block; margin-bottom: 8px; }
  </style>
</head>
<body>

<nav class="v-nav">
  <a class="v-logo" href="index.php">VELO<span>URA</span></a>
  <div class="v-nav-links">
    <span style="font-size:.82rem;letter-spacing:.05em;color:var(--muted)"><?= htmlspecialchars($_SESSION['username']) ?></span>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin/dashboard.php">Dashboard</a>
      <a href="admin/create.php">+ Add Product</a>
    <?php endif; ?>
    <a href="user/cart.php">Cart</a>
    <a href="logout.php" class="v-btn-gold">Sign Out</a>
  </div>
</nav>

<div class="v-hero">
  <div class="v-hero-inner">
    <div class="v-hero-label">New Collection</div>
    <h1>Luxury Beauty,<br><em>Redefined</em></h1>
    <p>Discover our curated edit of premium makeup and skincare essentials.</p>
  </div>
</div>

<div class="v-grid-header">
  <h2>All Products</h2>
  <span class="count"><?= mysqli_num_rows($result) ?> items</span>
</div>

<div class="v-product-grid">
  <?php
  $products = [];
  while ($row = mysqli_fetch_assoc($result)) $products[] = $row;
  if (empty($products)):
  ?>
  <div class="v-empty">
    <span>No products yet</span>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin/create.php" class="v-btn v-btn-outline" style="margin-top:16px">Add First Product</a>
    <?php endif; ?>
  </div>
  <?php else: foreach ($products as $row): ?>
  <div class="v-product-card">

    <!-- Image -->
    <div class="v-product-img-wrap">
      <?php if (!empty($row['image'])): ?>
        <img class="v-product-img"
             src="uploads/<?= htmlspecialchars($row['image']) ?>"
             alt="<?= htmlspecialchars($row['name']) ?>">
      <?php else: ?>
        <div class="v-product-no-img">✦</div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="v-product-body">
      <div class="badge">In Stock</div>
      <h3><?= htmlspecialchars($row['name']) ?></h3>
      <div class="brand"><?= htmlspecialchars($row['brand']) ?></div>
      <div class="price">₹<?= number_format($row['price'], 2) ?></div>

      <div class="v-card-actions">
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <a href="admin/edit.php?id=<?= $row['id'] ?>" class="v-btn v-btn-outline v-btn-sm">Edit</a>
          <a href="admin/delete.php?id=<?= $row['id'] ?>"
             onclick="return confirm('Delete this product?')"
             class="v-btn v-btn-danger v-btn-sm">Delete</a>
        <?php else: ?>
          <form method="POST" action="user/add_to_cart.php">
            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
            <button type="submit" class="v-btn v-btn-primary v-btn-sm">Add to Cart</button>
          </form>
        <?php endif; ?>
      </div>
    </div>

  </div>
  <?php endforeach; endif; ?>
</div>

<?php if ($cart_message): ?>
  <div class="v-toast">✓ <?= htmlspecialchars($cart_message) ?></div>
<?php endif; ?>

</body>
</html>
