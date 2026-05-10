<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
// Block staff from accessing this page
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=access_denied");
    exit;
}
include 'db.php';

$pageTitle = "Add Product — Mini Store";
$success   = "";
$error     = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, trim($_POST['product_name']));
    $price = floatval($_POST['price']);
    $stock = (int)$_POST['stock'];

    if ($name === '') {
        $error = "Product name is required.";
    } elseif ($price <= 0) {
        $error = "Price must be greater than zero.";
    } elseif ($stock < 0) {
        $error = "Stock cannot be negative.";
    } else {
        $sql = "INSERT INTO products (product_name, price, stock) VALUES ('$name', $price, $stock)";
        if (mysqli_query($conn, $sql)) {
            $success = "Product '$name' added successfully!";
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
}

include 'nav.php';
?>

<div class="page-title"> Add New Product</div>

<div class="card" style="max-width:520px;">
  <?php if ($success): ?>
    <div class="alert alert-success"> <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error">️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="add_product.php">
    <div class="form-group">
      <label for="product_name">Product Name</label>
      <input type="text" id="product_name" name="product_name"
             placeholder="e.g. Ballpen"
             value="<?= isset($_POST['product_name']) && $error ? htmlspecialchars($_POST['product_name']) : '' ?>"
             required>
    </div>
    <div class="form-group">
      <label for="price">Price (₱)</label>
      <input type="number" id="price" name="price"
             placeholder="0.00" step="0.01" min="0.01"
             value="<?= isset($_POST['price']) && $error ? htmlspecialchars($_POST['price']) : '' ?>"
             required>
    </div>
    <div class="form-group">
      <label for="stock">Initial Stock</label>
      <input type="number" id="stock" name="stock"
             placeholder="0" min="0"
             value="<?= isset($_POST['stock']) && $error ? htmlspecialchars($_POST['stock']) : '' ?>"
             required>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button type="submit" class="btn btn-success"> Save Product</button>
      <a href="index.php" class="btn btn-secondary">← Back to Inventory</a>
    </div>
  </form>
</div>

</main>
</body>
</html>
