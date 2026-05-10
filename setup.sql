CREATE DATABASE IF NOT EXISTS store_dbcorreababasaabion;
USE store_dbcorreababasaabion;

CREATE TABLE IF NOT EXISTS products (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    price        DECIMAL(10,2) NOT NULL,
    stock        INT NOT NULL DEFAULT 0
);

INSERT INTO products (product_name, price, stock) VALUES
('Ballpen',           10.00,  100),
('Notebook',          50.00,   60),
('Pencil',             8.00,  150),
('Eraser',             5.00,  200),
('Sharpener',         12.00,   80),
('Ruler',             15.00,   70),
('Marker',            25.00,   90),
('Crayons',           40.00,   50),
('Folder',            20.00,   65),
('Bond Paper (ream)', 250.00,   30),
('Glue',              18.00,   85),
('Scissors',          35.00,   40),
('Highlighter',       22.00,   75),
('Correction Tape',   30.00,   55),
('Stapler',           60.00,   25);

CREATE TABLE IF NOT EXISTS sales (
    sale_id      INT AUTO_INCREMENT PRIMARY KEY,
    product_id   INT NOT NULL,
    quantity     INT NOT NULL,
    sale_date    DATE NOT NULL,
    total        DECIMAL(10,2),
    receipt_code VARCHAR(20) UNIQUE,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);


INSERT INTO sales (product_id, quantity, sale_date, total, receipt_code) VALUES
(1,  10, '2026-01-10',  100.00, 'RCP-000001'),
(1,   5, '2026-01-15',   50.00, 'RCP-000002'),
(2,   8, '2026-01-11',  400.00, 'RCP-000003'),
(3,  20, '2026-01-12',  160.00, 'RCP-000004'),
(4,  15, '2026-01-13',   75.00, 'RCP-000005'),
(5,   6, '2026-01-14',   72.00, 'RCP-000006'),
(6,  10, '2026-01-15',  150.00, 'RCP-000007'),
(7,  12, '2026-01-16',  300.00, 'RCP-000008'),
(8,   5, '2026-01-17',  200.00, 'RCP-000009'),
(9,   7, '2026-01-18',  140.00, 'RCP-000010'),
(10,  3, '2026-01-19',  750.00, 'RCP-000011'),
(11,  9, '2026-01-20',  162.00, 'RCP-000012'),
(12,  4, '2026-01-21',  140.00, 'RCP-000013'),
(13, 11, '2026-01-22',  242.00, 'RCP-000014'),
(14,  6, '2026-01-23',  180.00, 'RCP-000015');

CREATE TABLE IF NOT EXISTS users (
    user_id  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin','staff') NOT NULL DEFAULT 'staff'
);


INSERT INTO users (username, password, role) VALUES
('admin', MD5('Admin1234*'), 'admin'),
('staff', MD5('Staff1234*'), 'staff');
