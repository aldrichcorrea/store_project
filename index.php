<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$pageTitle = "Inventory — Mini Store";

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';

// Stats
$totalProducts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$totalSales    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM sales"))[0];
$totalRevenue  = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM sales"))[0];
$lowStock      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products WHERE stock <= 10"))[0];

// Main query: products + total sold (JOIN + SUM + GROUP BY)
$sql = "
    SELECT
        p.product_id,
        p.product_name,
        p.price,
        p.stock,
        COALESCE(SUM(s.quantity), 0) AS total_sold
    FROM products p
    LEFT JOIN sales s ON p.product_id = s.product_id
    " . ($search ? "WHERE p.product_name LIKE '%$search%'" : "") . "
    GROUP BY p.product_id, p.product_name, p.price, p.stock
    ORDER BY p.product_id ASC
";
$result = mysqli_query($conn, $sql);

include 'nav.php';
?>

<div class="page-title"> Product Inventory</div>

<!-- Stats Row -->
<div class="stats-row">
  <div class="stat-card">
        <div class="stat-info">
      <div class="value"><?= $totalProducts ?></div>
      <div class="label">Total Products</div>
    </div>
  </div>
  <div class="stat-card">
        <div class="stat-info">
      <div class="value"><?= $totalSales ?></div>
      <div class="label">Total Sales</div>
    </div>
  </div>
  <div class="stat-card">
        <div class="stat-info">
      <div class="value">₱<?= number_format($totalRevenue, 2) ?></div>
      <div class="label">Total Revenue</div>
    </div>
  </div>
  <div class="stat-card">
        <div class="stat-info">
      <div class="value" style="color:#111"><?= $lowStock ?></div>
      <div class="label">Low Stock Items</div>
    </div>
  </div>
</div>

<div class="card">
  <!-- Search & Actions -->
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
    <form method="GET" action="index.php" class="search-wrap" style="margin-bottom:0;">
      <input type="text" name="search" placeholder=" Search product name…"
             value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary">Search</button>
      <?php if ($search): ?>
        <a href="index.php" class="btn btn-secondary"> Clear</a>
      <?php endif; ?>
    </form>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="add_product.php" class="btn btn-success"> Add Product</a>
    <?php endif; ?>
  </div>

  <?php if ($search): ?>
    <div class="alert alert-info"> Showing results for: <strong><?= htmlspecialchars($search) ?></strong></div>
  <?php endif; ?>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Product Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Total Sold</th>
          <?php if ($_SESSION['role'] === 'admin'): ?>
            <th>Actions</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) === 0): ?>
          <tr><td colspan="6" style="text-align:center; padding:30px; color:#78909c;">No products found.</td></tr>
        <?php else: ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php
              $stockClass = 'stock-ok';
              if ($row['stock'] == 0)      $stockClass = 'stock-zero';
              elseif ($row['stock'] <= 10) $stockClass = 'stock-low';
            ?>
            <tr>
              <td><?= $row['product_id'] ?></td>
              <td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>
              <td>₱<?= number_format($row['price'], 2) ?></td>
              <td class="<?= $stockClass ?>">
                <?= $row['stock'] ?>
                <?php if ($row['stock'] <= 10 && $row['stock'] > 0): ?>
                  <span style="font-size:11px; margin-left:4px;">(Low)</span>
                <?php elseif ($row['stock'] == 0): ?>
                  <span style="font-size:11px; margin-left:4px;">(Out)</span>
                <?php endif; ?>
              </td>
              <td><?= $row['total_sold'] ?> unit<?= $row['total_sold'] != 1 ? 's' : '' ?></td>
              <?php if ($_SESSION['role'] === 'admin'): ?>
                <td>
                  <a href="edit.php?id=<?= $row['product_id'] ?>" class="btn btn-warning btn-sm">️ Edit</a>
                  <a href="delete.php?id=<?= $row['product_id'] ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete <?= htmlspecialchars($row['product_name']) ?>? This cannot be undone.')">
                     ️ Delete
                  </a>
                </td>
              <?php endif; ?>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</main>
</body>
</html>
