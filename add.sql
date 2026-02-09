

-- 1. Table-ka Macaamiisha
CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255)
);

-- 2. Table-ka Hagaajinta (Repairs)
CREATE TABLE repairs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT,
    device_model VARCHAR(100),
    serial_number VARCHAR(100),
    issue_description TEXT,
    cost DECIMAL(10,2),
    deposit DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('Pending', 'In Progress', 'Ready', 'Delivered') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- 3. Table-ka Adeegyada Software-ka (Software/Unlocking)
CREATE TABLE software_services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(100), -- Gmail Unlock, iCloud, etc.
    price DECIMAL(10,2),
    customer_name VARCHAR(100),
    service_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Table-ka Inventory-ga (Spare Parts)
CREATE TABLE inventory (
    id INT PRIMARY KEY AUTO_INCREMENT,
    item_name VARCHAR(100),
    quantity INT,
    price_per_unit DECIMAL(10,2)
);