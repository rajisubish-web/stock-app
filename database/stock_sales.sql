-- Stock, Sales, Commission & Advance system (MySQL 8+)
SET NAMES utf8mb4;

CREATE TABLE companies (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(200) NOT NULL,
    phone      VARCHAR(20) NULL,
    address    VARCHAR(500) NULL,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id        BIGINT UNSIGNED NOT NULL,
    name              VARCHAR(150) NOT NULL,
    email             VARCHAR(190) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password          VARCHAR(255) NOT NULL,
    remember_token    VARCHAR(100) NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE password_reset_tokens (
    email      VARCHAR(190) PRIMARY KEY,
    token      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sessions (
    id            VARCHAR(190) PRIMARY KEY,
    user_id       BIGINT UNSIGNED NULL,
    ip_address    VARCHAR(45) NULL,
    user_agent    TEXT NULL,
    payload       LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX (user_id),
    INDEX (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE salesmen (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    UNIQUE (company_id, id),
    name          VARCHAR(150) NOT NULL,
    phone         VARCHAR(20) NULL,
    designation   ENUM('manager','trainee') NOT NULL DEFAULT 'trainee',
    manager_id    BIGINT UNSIGNED NULL,               -- trainee's manager
    joined_date   DATE NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,
    FOREIGN KEY (company_id, manager_id) REFERENCES salesmen(company_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    UNIQUE (company_id, id),
    product_name  VARCHAR(200) NOT NULL,
    UNIQUE (company_id, product_name),
    mc            DECIMAL(12,2) NOT NULL DEFAULT 0,  -- purchase price
    cd            DECIMAL(12,2) NOT NULL DEFAULT 0,  -- manager commission per unit
    td            DECIMAL(12,2) NOT NULL DEFAULT 0,  -- trainee commission per unit
    mrp           DECIMAL(12,2) GENERATED ALWAYS AS (mc + cd + td) STORED,  -- selling price
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE purchases (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    product_id     BIGINT UNSIGNED NOT NULL,
    purchase_date  DATE NOT NULL,
    total_count    INT UNSIGNED NOT NULL,
    mc             DECIMAL(12,2) NOT NULL,           -- purchase price of this batch
    total_amount   DECIMAL(14,2) GENERATED ALWAYS AS (total_count * mc) STORED,
    paid_amount    DECIMAL(14,2) NOT NULL DEFAULT 0,
    payment_status ENUM('pending','partial','paid') NOT NULL DEFAULT 'pending',
    created_at     TIMESTAMP NULL,
    updated_at     TIMESTAMP NULL,
    INDEX (purchase_date),
    FOREIGN KEY (company_id, product_id) REFERENCES products(company_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Prices are copied into each sale, so later price changes don't alter old reports.
-- td goes to the seller (salesman_id), cd goes to manager_id.
-- When a manager sells, manager_id = salesman_id, so he gets cd + td.
CREATE TABLE sales (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    salesman_id        BIGINT UNSIGNED NOT NULL,
    manager_id         BIGINT UNSIGNED NOT NULL,
    product_id         BIGINT UNSIGNED NOT NULL,
    sale_date          DATE NOT NULL,
    quantity           INT UNSIGNED NOT NULL,
    mc                 DECIMAL(12,2) NOT NULL,
    cd                 DECIMAL(12,2) NOT NULL,
    td                 DECIMAL(12,2) NOT NULL,
    mrp                DECIMAL(12,2) GENERATED ALWAYS AS (mc + cd + td) STORED,
    total_amount       DECIMAL(14,2) GENERATED ALWAYS AS (quantity * (mc + cd + td)) STORED,
    manager_commission DECIMAL(14,2) GENERATED ALWAYS AS (quantity * cd) STORED,
    trainee_commission DECIMAL(14,2) GENERATED ALWAYS AS (quantity * td) STORED,
    created_at         TIMESTAMP NULL,
    updated_at         TIMESTAMP NULL,
    INDEX (sale_date),
    INDEX (salesman_id, sale_date),
    INDEX (manager_id, sale_date),
    FOREIGN KEY (company_id, salesman_id) REFERENCES salesmen(company_id, id),
    FOREIGN KEY (company_id, manager_id) REFERENCES salesmen(company_id, id),
    FOREIGN KEY (company_id, product_id) REFERENCES products(company_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- advance = money taken early, settlement = balance commission paid
CREATE TABLE salesman_payments (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    salesman_id   BIGINT UNSIGNED NOT NULL,
    payment_date  DATE NOT NULL,
    type          ENUM('advance','settlement') NOT NULL DEFAULT 'advance',
    amount        DECIMAL(12,2) NOT NULL,
    note          VARCHAR(255) NULL,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,
    INDEX (salesman_id, payment_date),
    FOREIGN KEY (company_id, salesman_id) REFERENCES salesmen(company_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Report: current stock
CREATE VIEW v_stock AS
SELECT p.company_id,
       p.id AS product_id,
       p.product_name,
       COALESCE(pu.qty, 0) AS purchased,
       COALESCE(s.qty, 0)  AS sold,
       CAST(COALESCE(pu.qty, 0) AS SIGNED) - CAST(COALESCE(s.qty, 0) AS SIGNED) AS balance_stock
FROM products p
LEFT JOIN (SELECT product_id, SUM(total_count) AS qty FROM purchases GROUP BY product_id) pu
       ON pu.product_id = p.id
LEFT JOIN (SELECT product_id, SUM(quantity) AS qty FROM sales GROUP BY product_id) s
       ON s.product_id = p.id;

-- Report: salesman day-wise sales, commission, advance
CREATE VIEW v_salesman_daily AS
SELECT m.company_id,
       t.salesman_id,
       m.name,
       t.txn_date,
       SUM(t.qty)        AS total_qty,
       SUM(t.sales)      AS total_sales,
       SUM(t.commission) AS commission,
       SUM(t.advance)    AS advance,
       SUM(t.settlement) AS settlement
FROM (
    SELECT salesman_id, sale_date AS txn_date, quantity AS qty, total_amount AS sales,
           trainee_commission AS commission, 0 AS advance, 0 AS settlement
    FROM sales
    UNION ALL
    SELECT manager_id, sale_date, 0, 0, manager_commission, 0, 0
    FROM sales
    UNION ALL
    SELECT salesman_id, payment_date, 0, 0, 0,
           IF(type = 'advance', amount, 0),
           IF(type = 'settlement', amount, 0)
    FROM salesman_payments
) t
JOIN salesmen m ON m.id = t.salesman_id
GROUP BY m.company_id, t.salesman_id, m.name, t.txn_date;

-- Report: overall balance per salesman
-- balance > 0: office has to pay him, balance < 0: he has taken extra
CREATE VIEW v_salesman_balance AS
SELECT m.company_id,
       m.id AS salesman_id,
       m.name,
       COALESCE(SUM(d.commission), 0) AS total_commission,
       COALESCE(SUM(d.advance), 0)    AS total_advance,
       COALESCE(SUM(d.settlement), 0) AS total_settled,
       COALESCE(SUM(d.commission - d.advance - d.settlement), 0) AS balance
FROM salesmen m
LEFT JOIN v_salesman_daily d ON d.salesman_id = m.id
GROUP BY m.company_id, m.id, m.name;
