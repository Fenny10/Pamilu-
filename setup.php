<?php
// Database setup script
$host = 'localhost';
$dbname = 'pamilu_db';
$username = 'root';
$password = '';

try {
    // Create database connection
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    
    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price VARCHAR(50) NOT NULL,
            image VARCHAR(500),
            category VARCHAR(100),
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('new', 'read', 'replied') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(20),
            address TEXT,
            total_amount DECIMAL(10,2) NOT NULL,
            status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Insert sample products
    $pdo->exec("
        INSERT IGNORE INTO products (id, name, description, price, image, category) VALUES
        (1, 'Paracetamol (Acetaminophen)', 'High-purity paracetamol API for pharmaceutical formulations', '₹450/kg', 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop', 'pharmaceutical'),
        (2, 'Aspirin (Acetylsalicylic Acid)', 'Pharmaceutical grade aspirin for anti-inflammatory formulations', '₹380/kg', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=400&h=300&fit=crop', 'pharmaceutical'),
        (3, 'Lactose Monohydrate', 'Pharmaceutical excipient for tablet binding and filling', '₹120/kg', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop', 'pharmaceutical')
    ");
    
    echo "Database setup completed successfully!<br>";
    echo "You can now access:<br>";
    echo "- Main website: <a href='index.php'>index.php</a><br>";
    echo "- Admin panel: <a href='admin/index.php'>admin/index.php</a> (admin/admin123)<br>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>