# Mini Store Inventory System

A simple PHP + MySQL inventory and sales management system.

---

## Requirements

- XAMPP (Apache + MySQL)
- PHP 8.0+
- Any modern web browser

---

## Setup

**1. Copy the project**
Place the `store_project/` folder inside `htdocs/`.

**2. Create the database**
Open phpMyAdmin → SQL tab → paste and run `setup.sql`.

**3. Update passwords**
Run this in the SQL tab:
```sql
UPDATE users SET password = MD5('Admin@1234') WHERE username = 'admin';
UPDATE users SET password = MD5('Staff@1234') WHERE username = 'staff';
```

**4. Open the app**
Go to `http://localhost/store_project/login.php`

---

## Login Credentials

| Role  | Username | Password    |
|-------|----------|-------------|
| Admin | admin    | Admin@1234  |
| Staff | staff    | Staff@1234  |

---

## File Structure

```
store_project/
├── db.php            # Database connection
├── login.php         # Log in page
├── logout.php        # Logout
├── nav.php           # Shared header and styles
├── index.php         # Inventory dashboard
├── add_product.php   # Add product (admin only)
├── edit.php          # Edit product (admin only)
├── delete.php        # Delete product (admin only)
├── add_sale.php      # Record a sale
├── receipt.php       # View and print receipt
└── setup.sql         # Database setup script
```

---

## Features

- **Admin** — full access: manage products + record sales
- **Staff** — can only record sales
- Stock is automatically deducted after every sale
- Receipts are generated with a unique code (e.g. `RCP-000001`)
- All pages are protected by session login

---

## Database

| Table    | Description                        |
|----------|------------------------------------|
| products | Product name, price, and stock     |
| sales    | Sale records linked to products    |
| users    | Login accounts with roles          |

> **Note:** Change `store_dbLASTNAME` in `db.php` and `setup.sql` to your actual last name.