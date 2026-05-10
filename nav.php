<?php
// nav.php — shared header, nav, and global CSS (monochrome edition)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Mini Store System' ?></title>
<style>

/* ── Reset ─────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Segoe UI', Arial, sans-serif;
  background: #f4f4f4;
  color: #1a1a1a;
  min-height: 100vh;
}

/* ── Header ─────────────────────────────────────────── */
header {
  background: #111;
  color: #f0f0f0;
  padding: 0 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 58px;
  position: sticky;
  top: 0;
  z-index: 100;
  border-bottom: 1px solid #2a2a2a;
}

.header-brand h1 {
  font-size: 17px;
  font-weight: 700;
  letter-spacing: .3px;
  color: #f0f0f0;
}

.header-user {
  font-size: 13px;
  display: flex;
  align-items: center;
  gap: 10px;
  color: #aaa;
}

.badge-role {
  background: #2a2a2a;
  border: 1px solid #3a3a3a;
  border-radius: 20px;
  padding: 3px 10px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .5px;
  color: #ccc;
}
.badge-role.admin {
  background: #fff;
  border-color: #ddd;
  color: #111;
}

/* ── Navigation ─────────────────────────────────────── */
nav {
  background: #fff;
  border-bottom: 1px solid #e0e0e0;
  padding: 0 28px;
  display: flex;
  align-items: center;
  gap: 4px;
  height: 48px;
  flex-wrap: nowrap;
  overflow-x: auto;
}

nav a {
  text-decoration: none;
  padding: 6px 16px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  color: #555;
  border: 1px solid transparent;
  white-space: nowrap;
  transition: background .15s, color .15s, border-color .15s;
}
nav a:hover {
  background: #f0f0f0;
  color: #111;
}
nav a.active {
  background: #111;
  color: #fff;
  border-color: #111;
}
nav .nav-logout {
  margin-left: auto;
  color: #888;
}
nav .nav-logout:hover {
  background: #1a1a1a;
  color: #fff;
}

/* ── Main ───────────────────────────────────────────── */
main { padding: 28px; max-width: 1200px; margin: 0 auto; }

/* ── Page title ─────────────────────────────────────── */
.page-title {
  font-size: 20px;
  font-weight: 700;
  color: #111;
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 2px solid #e0e0e0;
}

/* ── Cards ──────────────────────────────────────────── */
.card {
  background: #fff;
  border: 1px solid #e4e4e4;
  border-radius: 10px;
  padding: 22px;
  margin-bottom: 22px;
}

/* ── Tables ─────────────────────────────────────────── */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
thead tr { background: #111; color: #f0f0f0; }
thead th { padding: 12px 14px; text-align: left; font-weight: 600; letter-spacing: .3px; }
tbody tr { border-bottom: 1px solid #ebebeb; transition: background .12s; }
tbody tr:hover { background: #f7f7f7; }
tbody td { padding: 11px 14px; }
tbody tr:last-child { border-bottom: none; }

/* ── Buttons ────────────────────────────────────────── */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: opacity .15s, transform .1s;
}
.btn:active  { transform: scale(.97); }
.btn:hover   { opacity: .85; }
.btn-primary   { background: #111;    color: #fff; border-color: #111; }
.btn-success   { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
.btn-warning   { background: #fff;    color: #111; border-color: #aaa; }
.btn-danger    { background: #fff;    color: #c00; border-color: #c00; }
.btn-info      { background: #444;    color: #fff; border-color: #444; }
.btn-secondary { background: #f0f0f0; color: #333; border-color: #ccc; }
.btn-sm { padding: 5px 11px; font-size: 12px; }

/* ── Alerts ─────────────────────────────────────────── */
.alert {
  padding: 12px 16px;
  border-radius: 7px;
  margin-bottom: 16px;
  font-size: 13px;
  border: 1px solid transparent;
}
.alert-success  { background: #f0fdf0; color: #14532d; border-color: #bbf7d0; }
.alert-error    { background: #fff0f0; color: #7f1d1d; border-color: #fecaca; }
.alert-info     { background: #f8f8f8; color: #333;    border-color: #ddd; }

/* ── Forms ──────────────────────────────────────────── */
.form-group { margin-bottom: 16px; }
.form-group label {
  display: block;
  font-size: 11px;
  font-weight: 700;
  color: #777;
  margin-bottom: 6px;
  text-transform: uppercase;
  letter-spacing: .6px;
}
.form-group input,
.form-group select {
  width: 100%;
  padding: 10px 13px;
  border: 1px solid #d0d0d0;
  border-radius: 7px;
  font-size: 14px;
  color: #1a1a1a;
  background: #fff;
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.form-group input:focus,
.form-group select:focus {
  border-color: #555;
  box-shadow: 0 0 0 3px rgba(0,0,0,.06);
}

/* ── Search ─────────────────────────────────────────── */
.search-wrap {
  display: flex;
  gap: 8px;
  align-items: center;
  margin-bottom: 16px;
  flex-wrap: wrap;
}
.search-wrap input {
  padding: 9px 13px;
  border: 1px solid #d0d0d0;
  border-radius: 7px;
  font-size: 13px;
  outline: none;
  min-width: 220px;
  transition: border-color .2s;
}
.search-wrap input:focus { border-color: #555; }

/* ── Stock colours (mono-safe) ──────────────────────── */
.stock-ok   { color: #111;  font-weight: 700; }
.stock-low  { color: #7a3a00; font-weight: 700; }
.stock-zero { color: #900;  font-weight: 700; }

/* ── Stats row ──────────────────────────────────────── */
.stats-row { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 22px; }
.stat-card {
  background: #fff;
  border: 1px solid #e4e4e4;
  border-radius: 10px;
  padding: 16px 22px;
  flex: 1;
  min-width: 150px;
}
.stat-info .value { font-size: 24px; font-weight: 800; color: #111; }
.stat-info .label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

/* ── Responsive ─────────────────────────────────────── */
@media (max-width: 600px) {
  main { padding: 14px; }
  header, nav { padding-left: 14px; padding-right: 14px; }
}
</style>
</head>
<body>

<header>
  <div class="header-brand">
    <h1>Mini Store System</h1>
  </div>
  <div class="header-user">
    <span><?= htmlspecialchars($_SESSION['user']) ?></span>
    <span class="badge-role <?= $_SESSION['role'] === 'admin' ? 'admin' : '' ?>">
      <?= strtoupper($_SESSION['role']) ?>
    </span>
  </div>
</header>

<nav>
  <a href="index.php"    <?= basename($_SERVER['PHP_SELF']) === 'index.php'       ? 'class="active"' : '' ?>>Inventory</a>
  <a href="add_sale.php" <?= basename($_SERVER['PHP_SELF']) === 'add_sale.php'    ? 'class="active"' : '' ?>>Record Sale</a>
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="add_product.php" <?= basename($_SERVER['PHP_SELF']) === 'add_product.php' ? 'class="active"' : '' ?>>Add Product</a>
  <?php endif; ?>
  <a href="logout.php" class="nav-logout">Logout</a>
</nav>

<main>
