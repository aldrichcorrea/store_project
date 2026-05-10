<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$pageTitle = "Record Sale — Mini Store";
$error     = "";

// Fetch all products with stock > 0
$products = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0 ORDER BY product_name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity   = (int)$_POST['quantity'];

    // Validate product
    $pResult = mysqli_query($conn, "SELECT * FROM products WHERE product_id=$product_id");
    if (mysqli_num_rows($pResult) === 0) {
        $error = "Invalid product selected.";
    } else {
        $product = mysqli_fetch_assoc($pResult);

        if ($quantity <= 0) {
            $error = "Quantity must be at least 1.";
        } elseif ($quantity > $product['stock']) {
            $error = "Not enough stock. Available: {$product['stock']} unit(s).";
        } else {
            $total     = $product['price'] * $quantity;
            $sale_date = date('Y-m-d');

            // Insert sale (receipt_code updated after we have the sale_id)
            $sql = "INSERT INTO sales (product_id, quantity, sale_date, total)
                    VALUES ($product_id, $quantity, '$sale_date', $total)";

            if (mysqli_query($conn, $sql)) {
                $sale_id      = mysqli_insert_id($conn);
                $receipt_code = "RCP-" . str_pad($sale_id, 6, "0", STR_PAD_LEFT);

                // Update receipt_code
                mysqli_query($conn, "UPDATE sales SET receipt_code='$receipt_code' WHERE sale_id=$sale_id");

                // Deduct stock
                mysqli_query($conn, "UPDATE products SET stock=stock-$quantity WHERE product_id=$product_id");

                header("Location: receipt.php?code=$receipt_code");
                exit;
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

include 'nav.php';
?>

<div class="page-title"> Record a Sale</div>

<div class="card" style="max-width:560px;">
  <?php if ($error): ?>
    <div class="alert alert-error">️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="add_sale.php" id="saleForm">
    <div class="form-group">
      <label for="product_id">Select Product</label>
      <select id="product_id" name="product_id" onchange="updateTotal()" required>
        <option value="">— Choose a product —</option>
        <?php
        // Re-query to get fresh list
        $products = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0 ORDER BY product_name ASC");
        while ($p = mysqli_fetch_assoc($products)):
        ?>
          <option value="<?= $p['product_id'] ?>"
                  data-price="<?= $p['price'] ?>"
                  data-stock="<?= $p['stock'] ?>"
                  <?= (isset($_POST['product_id']) && $_POST['product_id'] == $p['product_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['product_name']) ?> — ₱<?= number_format($p['price'], 2) ?> (<?= $p['stock'] ?> left)
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="quantity">Quantity</label>
      <input type="number" id="quantity" name="quantity"
             min="1" placeholder="Enter quantity"
             value="<?= isset($_POST['quantity']) ? (int)$_POST['quantity'] : '' ?>"
             oninput="updateTotal()" required>
      <small id="stock-hint" style="color:#78909c; margin-top:4px; display:block;"></small>
    </div>

    <!-- Auto-computed total -->
    <div style="background:#f4f4f4; border-radius:10px; padding:16px 20px; margin-bottom:20px;">
      <div style="font-size:13px; color:#111; font-weight:600; text-transform:uppercase; letter-spacing:.4px; margin-bottom:4px;">Computed Total</div>
      <div id="total-display" style="font-size:28px; font-weight:800; color:#111;">₱0.00</div>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <button type="submit" class="btn btn-success"> Record Sale &amp; Generate Receipt</button>
      <a href="index.php" class="btn btn-secondary">← Cancel</a>
    </div>
  </form>
</div>

<script>
function updateTotal() {
  const sel   = document.getElementById('product_id');
  const qtyEl = document.getElementById('quantity');
  const opt   = sel.options[sel.selectedIndex];

  if (!opt || !opt.dataset.price) {
    document.getElementById('total-display').textContent = '₱0.00';
    document.getElementById('stock-hint').textContent = '';
    return;
  }

  const price = parseFloat(opt.dataset.price);
  const stock = parseInt(opt.dataset.stock);
  const qty   = parseInt(qtyEl.value) || 0;

  document.getElementById('stock-hint').textContent = `Available stock: ${stock} unit(s)`;
  document.getElementById('total-display').textContent =
    '₱' + (price * qty).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
}
// Run on page load if values are pre-filled (e.g. after error)
window.addEventListener('DOMContentLoaded', updateTotal);
</script>

</main>
</body>
</html>
