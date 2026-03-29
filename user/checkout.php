<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$cart    = $conn->query("SELECT c.id, i.name, i.brand, i.price, c.quantity
                         FROM cart c JOIN inventory i ON c.product_id = i.id
                         WHERE c.user_id = $user_id");

$cart_items = []; $total_amount = 0;
while ($item = $cart->fetch_assoc()) {
    $cart_items[] = $item;
    $total_amount += $item['price'] * $item['quantity'];
}

$order_placed = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    $order_placed = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Checkout</title>
  <link rel="stylesheet" href="../veloura.css">
  <style>
    .v-checkout-layout { display: grid; grid-template-columns: 1fr 360px; gap: 32px; padding: 40px 48px; align-items: start; }

    .v-order-item {
      display: flex; justify-content: space-between; align-items: center;
      padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,.04);
    }
    .v-order-item:last-child { border-bottom: none; }
    .v-order-item-info h4 { font-size: .95rem; margin-bottom: 3px; }
    .v-order-item-info .meta { font-size: .78rem; color: var(--muted); }
    .v-order-item-price { font-weight: 600; color: var(--gold); }

    .v-checkout-summary {
      background: var(--bg2); border: 1px solid var(--border);
      border-radius: 10px; padding: 28px;
      position: sticky; top: 24px;
    }
    .v-checkout-summary h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem; margin-bottom: 20px; padding-bottom: 16px;
      border-bottom: 1px solid var(--border);
    }
    .v-summary-row { display: flex; justify-content: space-between; font-size: .88rem; color: var(--muted); margin-bottom: 10px; }
    .v-summary-total {
      display: flex; justify-content: space-between; align-items: center;
      margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border);
    }
    .v-summary-total .label { font-weight: 600; color: var(--text); }
    .v-summary-total .amount { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--gold); }
    .v-place-btn { width: 100%; padding: 15px; margin-top: 20px; font-size: .88rem; }

    /* Success screen */
    .v-success {
      grid-column: 1/-1; text-align: center;
      padding: 80px 48px; max-width: 480px; margin: 0 auto;
    }
    .v-success-icon {
      width: 72px; height: 72px; border-radius: 50%;
      background: rgba(201,168,76,.1); border: 2px solid var(--gold);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.8rem; margin: 0 auto 24px;
    }
    .v-success h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; margin-bottom: 10px;
    }
    .v-success p { color: var(--muted); margin-bottom: 32px; line-height: 1.7; }

    .v-empty { grid-column: 1/-1; text-align: center; padding: 80px 0; }
    .v-empty span { font-family: 'Playfair Display', serif; font-size: 1.4rem; display: block; margin-bottom: 8px; }
    .v-empty p { color: var(--muted); margin-bottom: 24px; }
  </style>
</head>
<body>

<nav class="v-nav">
  <a class="v-logo" href="../index.php">VELO<span>URA</span></a>
  <div class="v-nav-links">
    <a href="cart.php">← Back to Cart</a>
    <a href="../logout.php" class="v-btn-gold">Sign Out</a>
  </div>
</nav>

<div class="v-page-header">
  <div>
    <h1>Checkout</h1>
    <p>Review your order before placing</p>
  </div>
</div>

<div class="v-checkout-layout">
  <?php if ($order_placed): ?>
  <div class="v-success">
    <div class="v-success-icon">✓</div>
    <h2>Order Placed!</h2>
    <p>Thank you for shopping with Veloura. Your order has been received and will be processed shortly.</p>
    <a href="../index.php" class="v-btn v-btn-primary">Continue Shopping</a>
  </div>

  <?php elseif (empty($cart_items)): ?>
  <div class="v-empty">
    <span>Nothing to checkout</span>
    <p>Your cart is empty</p>
    <a href="../index.php" class="v-btn v-btn-primary">Browse Collection</a>
  </div>

  <?php else: ?>
  <div>
    <div class="v-card">
      <div style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:16px">
        Order Items
      </div>
      <?php foreach ($cart_items as $item): ?>
      <div class="v-order-item">
        <div class="v-order-item-info">
          <h4><?= htmlspecialchars($item['name']) ?></h4>
          <div class="meta"><?= htmlspecialchars($item['brand']) ?> · Qty: <?= $item['quantity'] ?></div>
        </div>
        <div class="v-order-item-price">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="v-checkout-summary">
    <h3>Order Total</h3>
    <?php foreach ($cart_items as $item): ?>
    <div class="v-summary-row">
      <span><?= htmlspecialchars($item['name']) ?> ×<?= $item['quantity'] ?></span>
      <span>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
    </div>
    <?php endforeach; ?>
    <div class="v-summary-total">
      <span class="label">Total</span>
      <span class="amount">₹<?= number_format($total_amount, 2) ?></span>
    </div>
    <form method="POST">
      <button type="submit" name="place_order" class="v-btn v-btn-primary v-place-btn">
        Place Order
      </button>
    </form>
  </div>
  <?php endif; ?>
</div>

</body>
</html>