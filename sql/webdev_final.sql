SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS webdev_final
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE webdev_final;

CREATE TABLE IF NOT EXISTS tbcustomers (
    customer_id  VARCHAR(10)  NOT NULL,
    first_name   VARCHAR(50)  NOT NULL,
    last_name    VARCHAR(50)  NOT NULL,
    contact_no   VARCHAR(15)  NOT NULL,
    email        VARCHAR(100) NOT NULL,
    messenger    VARCHAR(100) NULL,
    PRIMARY KEY (customer_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE IF NOT EXISTS tbproducts (
    product_id    VARCHAR(10)  NOT NULL,
    product_name  VARCHAR(100) NOT NULL,
    product_type  VARCHAR(50)  NOT NULL,
    PRIMARY KEY (product_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


CREATE TABLE IF NOT EXISTS tborders (
    order_id      VARCHAR(10) NOT NULL,
    customer_id   VARCHAR(10) NOT NULL,
    product_id    VARCHAR(10) NOT NULL,
    quantity      INT         NOT NULL,
    size          VARCHAR(10) NOT NULL,
    order_date    DATE        NOT NULL,
    date_needed   DATE        NOT NULL,
    order_status  VARCHAR(20) NOT NULL DEFAULT 'Pending',
    PRIMARY KEY (order_id),
    KEY idx_orders_customer (customer_id),
    KEY idx_orders_product  (product_id),
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
        REFERENCES tbcustomers (customer_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_orders_product FOREIGN KEY (product_id)
        REFERENCES tbproducts (product_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_orders_quantity CHECK (quantity >= 1),
    CONSTRAINT chk_orders_dates    CHECK (date_needed >= order_date)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


CREATE TABLE IF NOT EXISTS tbpayments (
    payment_id      VARCHAR(10)   NOT NULL,
    order_id        VARCHAR(10)   NOT NULL,
    payment_amount  DECIMAL(10,2) NOT NULL,
    payment_date    DATE          NOT NULL,
    payment_status  VARCHAR(10)   NOT NULL,
    PRIMARY KEY (payment_id),
    KEY idx_payments_order (order_id),
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id)
        REFERENCES tborders (order_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_payments_amount CHECK (payment_amount > 0)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO tbcustomers (customer_id, first_name, last_name, contact_no, email, messenger) VALUES
    ('C001', 'Kyle',    'Carillo',     '09171234567', 'kyle67@gmail.com',     'Kyle Carillo'),
    ('C002', 'Phil',     'Abdhul Cruz',  '09281234567', 'Phili@gmail.com',    'Phil Adbuhl'),
    ('C003', 'Habana', 'onana',      '09391234567', 'oBanana@gmail.com',   'Habana onana'),
    ('C004', 'angelo',     'lockn',   '09451234567', 'angelo69@gmail.com',    'angelako'),
    ('C005', 'Rover',     'James', '09561234567', 'crowber@gmail.com',  'Rover James'),
    ('C006', 'King',    'gaylord',    '09671234567', 'king97@gmail.com',    NULL),
    ('C007', 'Maria',    'Santos',      '09171112233', 'maria.santos@gmail.com',   'Maria Santos'),
    ('C008', 'Jose',     'Ramirez',     '09182223344', 'jose.ramirez@yahoo.com',   'Jose Ramirez'),
    ('C009', 'Angela',   'Reyes',       '09293334455', 'angelareyes@gmail.com',    NULL),
    ('C010', 'Mark',     'Villanueva',  '09304445566', 'markv@gmail.com',          'Mark Villanueva'),
    ('C011', 'Jasmine',  'Dela Cruz',   '09175556677', 'jasmine.dc@gmail.com',     'Jasmine DC'),
    ('C012', 'Carlo',    'Mendoza',     '09286667788', 'carlo.mendoza@outlook.com','Carlo Mendoza'),
    ('C013', 'Bianca',   'Aquino',      '09397778899', 'bianca.aquino@gmail.com',  NULL),
    ('C014', 'Rafael',   'Bautista',    '09458889900', 'rafaelb@gmail.com',        'Rafael Bautista'),
    ('C015', 'Nicole',   'Garcia',      '09569990011', 'nicole.garcia@yahoo.com',  'Nicole Garcia'),
    ('C016', 'Ethan',    'Navarro',     '09170001122', 'ethan.navarro@gmail.com',  'Ethan Navarro')
ON DUPLICATE KEY UPDATE customer_id = customer_id;

INSERT INTO tbproducts (product_id, product_name, product_type) VALUES
    ('P001', 'Classic Round Neck Tee',  'T-Shirt'),
    ('P002', 'Dri-Fit Sublimated Jersey', 'Jersey'),
    ('P003', 'Pullover Hoodie',          'Hoodie'),
    ('P004', 'Collared Polo Shirt',      'Polo Shirt'),
    ('P005', 'Zip-Up Jacket',            'Jacket'),
    ('P006', 'Long Sleeve Tee',          'T-Shirt'),
    ('P007', 'Sublimated Polo Shirt',   'Polo Shirt'),
    ('P008', 'Basketball Jersey Set',   'Jersey'),
    ('P009', 'Crewneck Sweatshirt',     'Sweatshirt'),
    ('P010', 'Windbreaker Jacket',      'Jacket'),
    ('P011', 'Oversized Tee',           'T-Shirt'),
    ('P012', 'Sublimated Tank Top',     'Tank Top')
ON DUPLICATE KEY UPDATE product_id = product_id;

INSERT INTO tborders (order_id, customer_id, product_id, quantity, size, order_date, date_needed, order_status) VALUES
    ('ORD001', 'C001', 'P001', 20, 'Medium',   '2026-10-20', '2026-11-05', 'Delivered'),
    ('ORD002', 'C002', 'P002', 15, 'Large',    '2026-10-28', '2026-11-15', 'Delivered'),
    ('ORD003', 'C003', 'P003', 10, 'Medium',   '2026-11-03', '2026-11-28', 'Shipped'),
    ('ORD004', 'C004', 'P004', 30, 'Large',    '2026-11-10', '2026-12-05', 'Processing'),
    ('ORD005', 'C001', 'P006', 12, 'Small',    '2026-11-15', '2026-12-10', 'Processing'),
    ('ORD006', 'C005', 'P005',  8, 'X-Large',  '2026-11-18', '2026-12-15', 'Pending'),
    ('ORD007', 'C006', 'P001', 50, 'Large',    '2026-11-20', '2026-12-20', 'Pending'),
    ('ORD008', 'C002', 'P003',  6, 'XX-Large', '2026-11-02', '2026-11-20', 'Cancelled'),
    ('ORD009', 'C007', 'P007', 25, 'Medium',   '2026-09-15', '2026-10-05', 'Delivered'),
    ('ORD010', 'C008', 'P008', 12, 'Large',    '2026-09-22', '2026-10-12', 'Delivered'),
    ('ORD011', 'C009', 'P009', 18, 'Small',    '2026-10-01', '2026-10-25', 'Delivered'),
    ('ORD012', 'C010', 'P010', 10, 'X-Large',  '2026-10-05', '2026-10-30', 'Delivered'),
    ('ORD013', 'C011', 'P011', 40, 'Medium',   '2026-10-08', '2026-11-01', 'Delivered'),
    ('ORD014', 'C012', 'P002', 22, 'Large',    '2026-10-12', '2026-11-08', 'Delivered'),
    ('ORD015', 'C013', 'P012', 30, 'Small',    '2026-10-15', '2026-11-10', 'Delivered'),
    ('ORD016', 'C014', 'P003', 16, 'Large',    '2026-10-22', '2026-11-18', 'Delivered'),
    ('ORD017', 'C015', 'P004', 14, 'Medium',   '2026-10-25', '2026-11-22', 'Delivered'),
    ('ORD018', 'C016', 'P005',  9, 'Large',    '2026-11-04', '2026-11-29', 'Shipped'),
    ('ORD019', 'C007', 'P009', 20, 'Large',    '2026-11-06', '2026-12-01', 'Shipped'),
    ('ORD020', 'C003', 'P001', 35, 'Medium',   '2026-11-08', '2026-12-03', 'Processing'),
    ('ORD021', 'C008', 'P007', 18, 'X-Large',  '2026-11-12', '2026-12-08', 'Processing'),
    ('ORD022', 'C010', 'P011', 25, 'Large',    '2026-11-14', '2026-12-12', 'Processing'),
    ('ORD023', 'C011', 'P008', 15, 'Medium',   '2026-11-17', '2026-12-14', 'Processing'),
    ('ORD024', 'C012', 'P010', 11, 'Large',    '2026-11-19', '2026-12-18', 'Pending'),
    ('ORD025', 'C005', 'P006', 24, 'Medium',   '2026-11-22', '2026-12-22', 'Pending'),
    ('ORD026', 'C013', 'P003',  8, 'Small',    '2026-11-24', '2026-12-24', 'Pending'),
    ('ORD027', 'C009', 'P001', 60, 'Large',    '2026-11-26', '2027-01-10', 'Pending'),
    ('ORD028', 'C014', 'P002', 20, 'XX-Large', '2026-11-28', '2026-12-28', 'Pending'),
    ('ORD029', 'C006', 'P004', 10, 'Medium',   '2026-10-18', '2026-11-12', 'Cancelled'),
    ('ORD030', 'C015', 'P006', 16, 'Small',    '2026-11-27', '2026-12-27', 'Pending')
ON DUPLICATE KEY UPDATE order_id = order_id;

INSERT INTO tbpayments (payment_id, order_id, payment_amount, payment_date, payment_status) VALUES
    ('PAY001', 'ORD001', 12000.00, '2026-10-20', 'Paid'),
    ('PAY002', 'ORD002',  4000.00, '2026-10-28', 'Partially'),
    ('PAY003', 'ORD002',  5500.00, '2026-11-12', 'Paid'),
    ('PAY004', 'ORD003',  3000.00, '2026-11-03', 'Partially'),
    ('PAY005', 'ORD004',  6000.00, '2026-11-10', 'Partially'),
    ('PAY006', 'ORD005',  2500.00, '2026-11-15', 'Pending'),
    ('PAY007', 'ORD006',  5000.00, '2026-11-18', 'Partially'),
    ('PAY008', 'ORD009', 13750.00, '2026-09-15', 'Paid'),
    ('PAY009', 'ORD010',  5000.00, '2026-09-22', 'Partially'),
    ('PAY010', 'ORD010',  5800.00, '2026-10-08', 'Paid'),
    ('PAY011', 'ORD011', 14400.00, '2026-10-01', 'Paid'),
    ('PAY012', 'ORD012',  4500.00, '2026-10-05', 'Partially'),
    ('PAY013', 'ORD012',  4500.00, '2026-10-28', 'Paid'),
    ('PAY014', 'ORD013',  9000.00, '2026-10-08', 'Partially'),
    ('PAY015', 'ORD013',  9000.00, '2026-10-30', 'Paid'),
    ('PAY016', 'ORD014', 14300.00, '2026-11-05', 'Paid'),
    ('PAY017', 'ORD015',  6000.00, '2026-10-15', 'Partially'),
    ('PAY018', 'ORD015',  6000.00, '2026-11-08', 'Paid'),
    ('PAY019', 'ORD016',  8000.00, '2026-10-22', 'Partially'),
    ('PAY020', 'ORD016',  8000.00, '2026-11-15', 'Paid'),
    ('PAY021', 'ORD017',  8400.00, '2026-10-25', 'Paid'),
    ('PAY022', 'ORD018',  5400.00, '2026-11-04', 'Partially'),
    ('PAY023', 'ORD019', 16000.00, '2026-11-06', 'Paid'),
    ('PAY024', 'ORD020', 10000.00, '2026-11-08', 'Partially'),
    ('PAY025', 'ORD021',  5000.00, '2026-11-12', 'Partially'),
    ('PAY026', 'ORD022',  3000.00, '2026-11-14', 'Pending'),
    ('PAY027', 'ORD023',  6000.00, '2026-11-17', 'Partially'),
    ('PAY028', 'ORD024',  2000.00, '2026-11-19', 'Pending'),
    ('PAY029', 'ORD027', 10000.00, '2026-11-26', 'Partially')
ON DUPLICATE KEY UPDATE payment_id = payment_id;

