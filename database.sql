CREATE TABLE products (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    quantity INT(11) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    supplier_id INT(11) NULL
);


CREATE TABLE suppliers (
    supplier_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT
);

ALTER TABLE products
ADD CONSTRAINT fk_supplier
FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
ON DELETE SET NULL;


CREATE TABLE purchase_log (
    log_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    product_id INT(11) NOT NULL,
    supplier_id INT(11) NULL,
    purchase_quantity INT(11) NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    purchase_date DATETIME NOT NULL,
    
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);


CREATE TABLE sale_log (
    log_id INT(11) PRIMARY KEY AUTO_INCREMENT,
    product_id INT(11) NOT NULL,
    sale_quantity INT(11) NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    sale_date DATETIME NOT NULL,
    
    FOREIGN KEY (product_id) REFERENCES products(id)
);