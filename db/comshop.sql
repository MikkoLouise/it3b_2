CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(50) NOT NULL UNIQUE,
    customer_age VARCHAR(100) NOT NULL,
    customer_contactnum VARCHAR(11) NOT NULL,
    customer_created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS computers (
    computer_id INT PRIMARY KEY AUTO_INCREMENT,
    computer_name VARCHAR(50) NOT NULL UNIQUE,
    computer_added_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    computer_status ENUM('available', 'unavailable') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS transactions (

    transaction_id INT AUTO_INCREMENT PRIMARY KEY,

    customer_id INT NOT NULL,
    computer_id INT NOT NULL,

    transaction_start TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    transaction_end TIMESTAMP NULL
        DEFAULT NULL,

    transaction_duration TIMESTAMP NULL
        DEFAULT NULL,

    transaction_status ENUM('active', 'completed') DEFAULT 'active',
    
    CONSTRAINT fk_transaction_customer
        FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_transaction_computer
    FOREIGN KEY (computer_id)
    REFERENCES computers(computer_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE transactions
ADD COLUMN transaction_amount DECIMAL(10,2) DEFAULT NULL,
ADD COLUMN payment_status ENUM('unpaid', 'paid')
NOT NULL DEFAULT 'unpaid',
ADD COLUMN payment_date TIMESTAMP NULL DEFAULT NULL;


    -- Manager --

-- Computers --

    -- Select computers by computer_id
    SELECT * FROM computers
    ORDER BY computer_id ASC

-- Customers --
    
    -- Add a customer
    INSERT INTO customers
    (customer_name, customer_age, customer_contactnum)
    VALUES (?, ?, ?);

    -- Select customers by customer_id
    SELECT * FROM customers
    ORDER BY customer_id DESC;

