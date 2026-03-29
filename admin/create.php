<?php
session_start();
include "../db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $image = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed  = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mime     = mime_content_type($_FILES['image']['tmp_name']);
        $max_size = 3 * 1024 * 1024;

        if (!in_array($mime, $allowed)) {
            $error = "Only JPG, PNG, WEBP or GIF images are allowed.";
        } elseif ($_FILES['image']['size'] > $max_size) {
            $error = "Image must be under 3MB.";
        } else {
            $ext        = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename   = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $upload_dir = '../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image = $filename;
            } else {
                $error = "Failed to upload image. Check folder permissions.";
            }
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO inventory (name, brand, price, image, is_deleted) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssds", $name, $brand, $price, $image);
        if ($stmt->execute()) {
            header("Location: dashboard.php"); exit;
        } else {
            $error = "Error adding product: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Veloura — Add Product</title>
  <link rel="stylesheet" href="../veloura.css">
  <style>
    .v-layout { display: flex; min-height: 100vh; }
    .v-sidebar {
      width: 240px; background: var(--bg2); border-right: 1px solid var(--border);
      display: flex; flex-direction: column; padding: 32px 0;
      position: fixed; top: 0; left: 0; height: 100vh;
    }
    .v-sidebar .logo { font-family: 'Playfair Display', serif; font-size: 1.4rem; letter-spacing: .15em; color: var(--gold); padding: 0 28px 32px; border-bottom: 1px solid var(--border); }
    .v-sidebar .logo em { font-style: italic; color: var(--gold-lt); }
    .v-sidebar-label { font-size: .65rem; letter-spacing: .18em; text-transform: uppercase; color: var(--muted); padding: 24px 28px 8px; }
    .v-sidebar a { display: flex; align-items: center; gap: 10px; padding: 11px 28px; color: var(--muted); text-decoration: none; font-size: .88rem; transition: color .2s, background .2s; border-left: 2px solid transparent; }
    .v-sidebar a:hover, .v-sidebar a.active { color: var(--gold); background: rgba(201,168,76,.06); border-left-color: var(--gold); }
    .v-sidebar .v-sidebar-bottom { margin-top: auto; padding: 0 28px; }
    .v-sidebar .v-sidebar-bottom a { padding: 11px 0; border-left: none; color: var(--muted); }
    .v-sidebar .v-sidebar-bottom a:hover { color: #e74c3c; background: transparent; }
    .v-main { margin-left: 240px; flex: 1; }
    .v-form-wrap { max-width: 560px; margin: 0 auto; }
    .v-btn-primary { width: 100%; padding: 14px; margin-top: 8px; }

    .v-upload-zone {
      border: 2px dashed var(--border); border-radius: 8px;
      padding: 32px; text-align: center; cursor: pointer;
      transition: border-color .2s, background .2s; position: relative;
    }
    .v-upload-zone:hover { border-color: var(--gold); background: rgba(201,168,76,.04); }
    .v-upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .v-upload-icon { font-size: 2rem; margin-bottom: 8px; }
    .v-upload-text { font-size: .85rem; color: var(--muted); }
    .v-upload-text span { color: var(--gold); }
    .v-upload-hint { font-size: .75rem; color: var(--muted); margin-top: 4px; }
    #preview-wrap { margin-top: 16px; display: none; }
    #preview-wrap img { width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
    #preview-name { font-size: .78rem; color: var(--muted); margin-top: 8px; text-align: center; }
  </style>
</head>
<body>
<div class="v-layout">
  <aside class="v-sidebar">
    <div class="logo">VELO<em>URA</em></div>
    <div class="v-sidebar-label">Admin Panel</div>
    <a href="dashboard.php">Overview</a>
    <a href="create.php" class="active">Add Product</a>
    <a href="../index.php">View Shop</a>
    <div class="v-sidebar-label">Account</div>
    <div class="v-sidebar-bottom"><a href="../logout.php">Sign Out</a></div>
  </aside>

  <main class="v-main">
    <div class="v-page-header">
      <div><h1>Add New Product</h1><p>Add a new item to the Veloura collection</p></div>
      <a href="dashboard.php" class="v-btn v-btn-outline">← Back</a>
    </div>
    <div class="v-section">
      <div class="v-form-wrap">
        <?php if ($error): ?><div class="v-alert v-alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <div class="v-card">
          <form method="POST" enctype="multipart/form-data">
            <div class="v-form-group">
              <label class="v-label">Product Name</label>
              <input type="text" name="name" class="v-input" placeholder="e.g. Matte Velvet Lipstick" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Brand</label>
              <input type="text" name="brand" class="v-input" placeholder="e.g. MAC, L'Oreal" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Price (₹)</label>
              <input type="number" name="price" class="v-input" placeholder="0.00" step="0.01" min="0" required>
            </div>
            <div class="v-form-group">
              <label class="v-label">Product Image <span style="color:var(--muted);font-size:.7rem">(optional)</span></label>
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
            <button type="submit" class="v-btn v-btn-primary">Add to Collection</button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>
<script>
document.getElementById('image-input').addEventListener('change', function(e) {
  const file = e.target.files[0];
  if (!file) return;
  const wrap = document.getElementById('preview-wrap');
  const img  = document.getElementById('preview-img');
  const name = document.getElementById('preview-name');
  const reader = new FileReader();
  reader.onload = ev => {
    img.src = ev.target.result;
    wrap.style.display = 'block';
    name.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
  };
  reader.readAsDataURL(file);
});
</script>
</body>
</html>
