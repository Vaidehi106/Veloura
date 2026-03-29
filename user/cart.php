<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php"); exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_quantity'])) {
    $cart_id     = intval($_POST['cart_id']);
    $new_quantity = max(1, intval($_POST['new_quantity']));
    $conn->query("UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id AND user_id = $user_id");
    header("Location: cart.php"); exit;
}

$cart = $conn->query("SELECT c.id, i.name, i.brand, i.price, c.quantity
                      FROM cart c JOIN inventory i ON c.product_id = i.id
                      WHERE c.user_id = $user_id");

$items = []; $grand_total = 0;
while ($row = $cart->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $grand_total += $row['subtotal'];
    $items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Your Cart</title>
  <link rel="stylesheet" href="../veloura.css">
  <style>
    .v-cart-layout { display: grid; grid-template-columns: 1fr 340px; gap: 32px; padding: 40px 48px; align-items: start; }
    .v-cart-items { }
    .v-cart-item {
      background: var(--bg2); border: 1px solid var(--border);
      border-radius: 10px; padding: 20px 24px;
      display: flex; align-items: center; gap: 20px;
      margin-bottom: 16px;
    }
    .v-cart-item-info { flex: 1; }
    .v-cart-item-info h4 { font-family: 'Playfair Display', serif; font-size: 1rem; margin-bottom: 4px; }
    .v-cart-item-info .brand { font-size: .78rem; color: var(--muted); letter-spacing: .05em; text-transform: uppercase; }
    .v-cart-item-price { font-size: .95rem; color: var(--gold); font-weight: 600; min-width: 90px; text-align: right; }
    .v-qty-form { display: flex; align-items: center; gap: 8px; }
    .v-qty-input {
      width: 52px; background: var(--bg3); border: 1px solid var(--border);
      color: var(--text); font-family: 'Jost', sans-serif; font-size: .9rem;
      padding: 7px 10px; border-radius: var(--radius); text-align: center;
    }
    .v-qty-input:focus { outline: none; border-color: var(--gold); }

    .v-cart-summary {
      background: var(--bg2); border: 1px solid var(--border);
      border-radius: 10px; padding: 28px;
      position: sticky; top: 24px;
    }
    .v-cart-summary h3 {
      font-family: 'Playfair Display', serif; font-size: 1.15rem;
      margin-bottom: 24px; padding-bottom: 16px;
      border-bottom: 1px solid var(--border);
    }
    .v-summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: .9rem; color: var(--muted); }
    .v-summary-total { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }
    .v-summary-total span { font-size: 1rem; font-weight: 600; color: var(--text); }
    .v-summary-total .amount { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--gold); }
    .v-checkout-btn { width: 100%; padding: 15px; margin-top: 24px; font-size: .88rem; }

    .v-empty-cart {
      grid-column: 1/-1; text-align: center; padding: 80px 0;
    }
    .v-empty-cart span {
      font-family: 'Playfair Display', serif; font-size: 1.4rem;
      color: var(--text); display: block; margin-bottom: 8px;
    }
    .v-empty-cart p { color: var(--muted); margin-bottom: 24px; }
  </style>
</head>
<body>

<nav class="v-nav">
  <a class="v-logo" href="../index.php">VELO<span>URA</span></a>
  <div class="v-nav-links">
    <a href="../index.php">← Continue Shopping</a>
    <a href="../logout.php" class="v-btn-gold">Sign Out</a>
  </div>
</nav>

<div class="v-page-header">
  <div>
    <h1>Your Cart</h1>
    <p><?= count($items) ?> item<?= count($items) !== 1 ? 's' : '' ?> selected</p>
  </div>
</div>

<div class="v-cart-layout">
  <?php if (empty($items)): ?>
  <div class="v-empty-cart">
    <span>Your cart is empty</span>
    <p>Discover our luxury beauty collection</p>
    <a href="../index.php" class="v-btn v-btn-primary">Browse Collection</a>
  </div>
  <?php else: ?>
  <div class="v-cart-items">
    <?php foreach ($items as $item): ?>
    <div class="v-cart-item">
      <div class="v-cart-item-info">
        <h4><?= htmlspecialchars($item['name']) ?></h4>
        <div class="brand"><?= htmlspecialchars($item['brand']) ?></div>
      </div>
      <form method="POST" action="cart.php" class="v-qty-form">
        <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
        <input type="number" name="new_quantity" value="<?= $item['quantity'] ?>" min="1" class="v-qty-input">
        <button type="submit" name="update_quantity" class="v-btn v-btn-outline v-btn-sm">Update</button>
      </form>
      <div class="v-cart-item-price">₹<?= number_format($item['subtotal'], 2) ?></div>
      <form method="POST" action="remove_from_cart.php">
        <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
        <button type="submit" class="v-btn v-btn-danger v-btn-sm">Remove</button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="v-cart-summary">
    <h3>Order Summary</h3>
    <?php foreach ($items as $item): ?>
    <div class="v-summary-row">
      <span><?= htmlspecialchars($item['name']) ?> ×<?= $item['quantity'] ?></span>
      <span>₹<?= number_format($item['subtotal'], 2) ?></span>
    </div>
    <?php endforeach; ?>
    <div class="v-summary-total">
      <span>Total</span>
      <span class="amount">₹<?= number_format($grand_total, 2) ?></span>
    </div>
    <a href="checkout.php" class="v-btn v-btn-primary v-checkout-btn">Proceed to Checkout</a>
  </div>
  <?php endif; ?>
</div>

</body>
</html>
