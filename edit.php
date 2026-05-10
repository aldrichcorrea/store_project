<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=access_denied");
    exit;
}
include 'db.php';

$pageTitle = "Edit Product — Mini Store";
$error     = "";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Fetch existing product
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id"));
if (!$row) {
    header("Location: index.php");
    exit;
}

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
        $sql = "UPDATE products SET product_name='$name', price=$price, stock=$stock WHERE product_id=$id";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?msg=updated");
            exit;
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    }
    // Refresh row with POST values on error
    $row['product_name'] = $_POST['product_name'];
    $row['price']        = $_POST['price'];
    $row['stock']        = $_POST['stock'];
}

include 'nav.php';
?>

<div class="page-title">️ Edit Product</div>

<div class="card" style="max-width:520px;">
  <?php if ($error): ?>
    <div class="alert alert-error">️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="edit.php?id=<?= $id ?>">
    <div class="form-group">
      <label for="product_name">Product Name</label>
      <input type="text" id="product_name" name="product_name"
             value="<?= htmlspecialchars($row['product_name']) ?>" required>
    </div>
    <div class="form-group">
      <label for="price">Price (₱)</label>
      <input type="number" id="price" name="price"
             step="0.01" min="0.01"
             value="<?= htmlspecialchars($row['price']) ?>" required>
    </div>
    <div class="form-group">
      <label for="stock">Stock</label>
      <input type="number" id="stock" name="stock"
             min="0"
             value="<?= htmlspecialchars($row['stock']) ?>" required>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button type="submit" class="btn btn-warning"> Update Product</button>
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
    </div>
  </form>
</div>

</main>
</body>
</html>
