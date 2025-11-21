<?php
require_once 'config/db_connect.php';

try {
    // Create orders table
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_name VARCHAR(255) NOT NULL,
        customer_email VARCHAR(255) NOT NULL,
        customer_phone VARCHAR(20),
        customer_address TEXT,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create order_items table
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )");

    // Create products table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        category VARCHAR(100),
        cas_number VARCHAR(50),
        purity VARCHAR(20),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert sample products if table is empty
    $count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("INSERT INTO products (id, name, description, price, image, category, cas_number, purity) VALUES
            (1, 'Paracetamol', 'High-quality pharmaceutical grade paracetamol', 850.00, 'paracetamol.jpg', 'API', '103-90-2', '99.5%'),
            (2, 'Aspirin', 'Pure aspirin powder for pharmaceutical manufacturing', 1200.00, 'aspirin.jpg', 'API', '50-78-2', '99.0%'),
            (3, 'Lactose Monohydrate', 'Pharmaceutical grade lactose for tablet formulation', 450.00, 'lactose.jpg', 'Excipient', '64044-51-5', '99.8%'),
            (4, 'Microcrystalline Cellulose', 'High-quality MCC for tablet binding', 680.00, 'mcc.jpg', 'Excipient', '9004-34-6', '99.0%'),
            (5, 'Magnesium Stearate', 'Pharmaceutical lubricant for tablet manufacturing', 920.00, 'mg-stearate.jpg', 'Excipient', '557-04-0', '98.5%'),
            (6, 'Sodium Starch Glycolate', 'Super disintegrant for immediate release tablets', 1150.00, 'ssg.jpg', 'Excipient', '9063-38-1', '99.2%')");
    }

    echo "Database setup completed successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>