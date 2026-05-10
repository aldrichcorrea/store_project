<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$code = isset($_GET['code']) ? mysqli_real_escape_string($conn, trim($_GET['code'])) : '';
if ($code === '') { header("Location: index.php"); exit; }

$sql = "
    SELECT s.sale_id, s.receipt_code, s.quantity, s.sale_date, s.total,
           p.product_name, p.price
    FROM sales s
    JOIN products p ON s.product_id = p.product_id
    WHERE s.receipt_code = '$code'
";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    $pageTitle = "Receipt Not Found";
    include 'nav.php';
    ?>
    <div class="page-title">Receipt</div>
    <div class="card" style="max-width:480px;">
      <div class="alert alert-error">Receipt <strong><?= htmlspecialchars($code) ?></strong> was not found.</div>
      <a href="index.php" class="btn btn-secondary">Back to Inventory</a>
    </div>
    </main></body></html>
    <?php
    exit;
}

$sale = mysqli_fetch_assoc($result);
$pageTitle = "Receipt {$sale['receipt_code']}";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — Mini Store</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 30px 16px;
    min-height: 100vh;
    color: #1a1a1a;
  }


  .controls {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
    flex-wrap: wrap;
    justify-content: center;
  }
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 9px 20px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: opacity .15s;
  }
  .btn:hover { opacity: .82; }
  .btn-primary   { background: #111;    color: #fff; border-color: #111; }
  .btn-secondary { background: #f0f0f0; color: #333; border-color: #ccc; }
  .btn-success   { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }


  .receipt {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    width: 100%;
    max-width: 420px;
    overflow: hidden;
  }

  .receipt-header {
    background: #111;
    color: #f0f0f0;
    padding: 28px 28px 22px;
    text-align: center;
  }
  .receipt-header h2 { font-size: 18px; font-weight: 700; }
  .receipt-header p  { font-size: 12px; color: #aaa; margin-top: 4px; }

  .receipt-code-box {
    background: #f8f8f8;
    border-top: 2px dashed #ddd;
    border-bottom: 2px dashed #ddd;
    padding: 14px 28px;
    text-align: center;
  }
  .receipt-code-box .label {
    font-size: 10px;
    text-transform: uppercase;
    color: #999;
    letter-spacing: .6px;
  }
  .receipt-code-box .code {
    font-size: 22px;
    font-weight: 900;
    color: #111;
    letter-spacing: 2px;
    font-family: 'Courier New', monospace;
    margin-top: 4px;
  }

  .receipt-body { padding: 22px 28px; }

  .receipt-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px dashed #ebebeb;
    font-size: 13.5px;
  }
  .receipt-row:last-child { border-bottom: none; }
  .receipt-row .lbl { color: #999; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; }
  .receipt-row .val { font-weight: 600; color: #111; }

  .receipt-total {
    background: #111;
    color: #fff;
    border-radius: 8px;
    padding: 15px 18px;
    margin-top: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .receipt-total .lbl { font-size: 14px; font-weight: 700; }
  .receipt-total .val { font-size: 24px; font-weight: 900; }

  .receipt-footer {
    text-align: center;
    padding: 16px 28px 22px;
    font-size: 12px;
    color: #aaa;
    border-top: 1px dashed #ebebeb;
  }
  .receipt-footer p { margin-top: 4px; }

  /* Print */
  @media print {
    body { background: #fff; padding: 0; }
    .controls { display: none !important; }
    .receipt { box-shadow: none; border-radius: 0; max-width: 100%; border: none; }
  }
</style>
</head>
<body>

<div class="controls">
  <a href="add_sale.php" class="btn btn-success">New Sale</a>
  <a href="index.php"    class="btn btn-secondary">Back to Inventory</a>
  <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
</div>

<div class="receipt">
  <div class="receipt-header">
    <h2>Mini Store System</h2>
    <p>Official Sales Receipt</p>
  </div>

  <div class="receipt-code-box">
    <div class="label">Receipt Code</div>
    <div class="code"><?= htmlspecialchars($sale['receipt_code']) ?></div>
  </div>

  <div class="receipt-body">
    <div class="receipt-row">
      <span class="lbl">Served By</span>
      <span class="val"><?= htmlspecialchars($_SESSION['user']) ?></span>
    </div>
    <div class="receipt-row">
      <span class="lbl">Date</span>
      <span class="val"><?= date('F j, Y', strtotime($sale['sale_date'])) ?></span>
    </div>
    <div class="receipt-row">
      <span class="lbl">Product</span>
      <span class="val"><?= htmlspecialchars($sale['product_name']) ?></span>
    </div>
    <div class="receipt-row">
      <span class="lbl">Unit Price</span>
      <span class="val">&#8369;<?= number_format($sale['price'], 2) ?></span>
    </div>
    <div class="receipt-row">
      <span class="lbl">Quantity</span>
      <span class="val"><?= $sale['quantity'] ?></span>
    </div>

    <div class="receipt-total">
      <span class="lbl">TOTAL</span>
      <span class="val">&#8369;<?= number_format($sale['total'], 2) ?></span>
    </div>
  </div>

  <div class="receipt-footer">
    <strong>Thank you for your purchase.</strong>
    <p>Transaction #<?= $sale['sale_id'] ?> &nbsp;&middot;&nbsp; <?= htmlspecialchars($sale['receipt_code']) ?></p>
    <p style="margin-top:8px;">Mini Store System &copy; <?= date('Y') ?></p>
  </div>
</div>

</body>
</html>
