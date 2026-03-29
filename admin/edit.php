<?php
session_start();
include "../db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}

$error = '';
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM inventory WHERE id = $product_id");
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else { echo "Product not found!"; exit; }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $image = $product['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mime     = mime_content_type($_FILES['image']['tmp_name']);
        $max_size = 3 * 1024 * 1024;
        if (!in_array($mime, $allowed)) {
            $error = "Only JPG, PNG, WEBP or GIF allowed.";
        } elseif ($_FILES['image']['size'] > $max_size) {
            $error = "Image must be under 3MB.";
        } else {
            $ext        = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename   = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                if ($product['image'] && file_exists($upload_dir . $product['image'])) unlink($upload_dir . $product['image']);
                $image = $filename;
            } else { $error = "Failed to upload image."; }
        }
    }

    if (isset($_POST['remove_image']) && $_POST['remove_image'] === '1') {
        $upload_dir = '../uploads/';
        if ($product['image'] && file_exists($upload_dir . $product['image'])) unlink($upload_dir . $product['image']);
        $image = null;
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE inventory SET name=?, brand=?, price=?, image=? WHERE id=?");
        $stmt->bind_param("ssdsi", $name, $brand, $price, $image, $product_id);
        if ($stmt->execute()) { header("Location: dashboard.php"); exit; }
        else { $error = "Error: " . $stmt->error; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Edit Product</title>
  <link rel="stylesheet" href="../veloura.css">
  <style>
    .v-layout{display:flex;min-height:100vh}
    .v-sidebar{width:240px;background:var(--bg2);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:32px 0;position:fixed;top:0;left:0;height:100vh}
    .v-sidebar .logo{font-family:'Playfair Display',serif;font-size:1.4rem;letter-spacing:.15em;color:var(--gold);padding:0 28px 32px;border-bottom:1px solid var(--border)}
    .v-sidebar .logo em{font-style:italic;color:var(--gold-lt)}
    .v-sidebar-label{font-size:.65rem;letter-spacing:.18em;text-transform:uppercase;color:var(--muted);padding:24px 28px 8px}
    .v-sidebar a{display:flex;align-items:center;gap:10px;padding:11px 28px;color:var(--muted);text-decoration:none;font-size:.88rem;transition:color .2s,background .2s;border-left:2px solid transparent}
    .v-sidebar a:hover,.v-sidebar a.active{color:var(--gold);background:rgba(201,168,76,.06);border-left-color:var(--gold)}
    .v-sidebar .v-sidebar-bottom{margin-top:auto;padding:0 28px}
    .v-sidebar .v-sidebar-bottom a{padding:11px 0;border-left:none;color:var(--muted)}
    .v-sidebar .v-sidebar-bottom a:hover{color:#e74c3c;background:transparent}
    .v-main{margin-left:240px;flex:1}
    .v-form-wrap{max-width:560px;margin:0 auto}
    .v-btn-primary{width:100%;padding:14px;margin-top:8px}
    .v-upload-zone{border:2px dashed var(--border);border-radius:8px;padding:32px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s;position:relative}
    .v-upload-zone:hover{border-color:var(--gold);background:rgba(201,168,76,.04)}
    .v-upload-zone input[type="file"]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
    .v-upload-icon{font-size:2rem;margin-bottom:8px}
    .v-upload-text{font-size:.85rem;color:var(--muted)}
    .v-upload-text span{color:var(--gold)}
    .v-upload-hint{font-size:.75rem;color:var(--muted);margin-top:4px}
    .v-current-image img{width:100%;max-height:200px;object-fit:cover;border-radius:8px;border:1px solid var(--border)}
    .v-current-image-label{font-size:.75rem;color:var(--muted);margin-top:6px;display:flex;align-items:center;justify-content:space-between}
    .v-remove-img{display:flex;align-items:center;gap:6px;font-size:.78rem;color:#e74c3c;cursor:pointer}
    #preview-wrap{margin-top:16px;display:none}
    #preview-wrap img{width:100%;max-height:220px;object-fit:cover;border-radius:8px;border:1px solid var(--border)}
    #preview-name{font-size:.78rem;color:var(--muted);margin-top:8px;text-align:center}
  </style>
</head>
<body>
<div class="v-layout">
  <aside class="v-sidebar">
    <div class="logo">VELO<em>URA</em></div>
    <div class="v-sidebar-label">Admin Panel</div>
    <a href="dashboard.php">Overview</a>
    <a href="create.php">Add Product</a>
    <a href="../index.php">View Shop</a>
    <div class="v-sidebar-label">Account</div>
    <div class="v-sidebar-bottom"><a href="../logout.php">Sign Out</a></div>
  </aside>
  <main class="v-main">
    <div class="v-page-header">
      <div><h1>Edit Product</h1><p>Update product details</p></div>
      <a href="dashboard.php" class="v-btn v-btn-outline">← Back</a>
    </div>
    <div class="v-section">
      <div class="v-form-wrap">
        <?php if ($error): ?><div class="v-alert v-alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if (isset($product)): ?>
        <div class="v-card">
          <form method="POST" enctype="multipart/form-data">
            <div class="v-form-group">
              <label class="v-label">Product Name</label>
              <input type="text" name="name" class="v-input" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Brand</label>
              <input type="text" name="brand" class="v-input" value="<?= htmlspecialchars($product['brand']) ?>" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Price (₹)</label>
              <input type="number" name="price" class="v-input" value="<?= htmlspecialchars($product['price']) ?>" step="0.01" min="0" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Product Image</label>
              <?php if (!empty($product['image'])): ?>
              <div class="v-current-image" style="margin-bottom:12px">
                <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="Current">
                <div class="v-current-image-label">
                  <span>Current image</span>
                  <label class="v-remove-img">
                    <input type="checkbox" name="remove_image" value="1"> Remove
                  </label>
                </div>
              </div>
              <label class="v-label">Replace with new image</label>
              <?php endif; ?>
              <div class="v-upload-zone">
                <input type="file" name="image" id="image-input" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="v-upload-icon">🖼️</div>
                <div class="v-upload-text">Drop image here or <span>browse</span></div>
                <div class="v-upload-hint">JPG, PNG, WEBP · Max 3MB</div>
              </div>
              <div id="preview-wrap">
                <img id="preview-img" src="" alt="Preview">
                <div id="preview-name"></div>
              </div>
            </div>
            <button type="submit" class="v-btn v-btn-primary">Save Changes</button>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>
<script>
document.getElementById('image-input').addEventListener('change', function(e) {
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = ev => {
    document.getElementById('preview-img').src = ev.target.result;
    document.getElementById('preview-wrap').style.display = 'block';
    document.getElementById('preview-name').textContent = file.name + ' (' + (file.size/1024).toFixed(0) + ' KB)';
  };
  reader.readAsDataURL(file);
});
</script>
</body>
</html>
