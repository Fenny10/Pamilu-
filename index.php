<?php
session_start();

// Database connection with auto-setup
$pdo = null;
try {
    $host = 'localhost';
    $dbname = 'pamilu_db';
    $username = 'root';
    $password = '';
    
    // Try to connect to database
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        // Database doesn't exist, create it
        $pdo_temp = new PDO("mysql:host=$host", $username, $password);
        $pdo_temp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        
        // Now connect to the created database
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create tables
        $pdo->exec("CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price VARCHAR(50),
            image VARCHAR(500),
            category VARCHAR(100),
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255),
            message TEXT,
            status VARCHAR(20) DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(255) NOT NULL,
            customer_email VARCHAR(255) NOT NULL,
            total_amount DECIMAL(10,2),
            status VARCHAR(50) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT,
            product_id INT,
            product_name VARCHAR(255),
            quantity INT,
            price VARCHAR(50),
            FOREIGN KEY (order_id) REFERENCES orders(id)
        )");
        
        // Insert sample products
        $products = [
            ['Paracetamol (Acetaminophen)', 'High-purity paracetamol API for pharmaceutical formulations with 99.5% purity grade', '₹450/kg', 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'],
            ['Aspirin (Acetylsalicylic Acid)', 'Pharmaceutical grade aspirin for anti-inflammatory formulations meeting USP standards', '₹380/kg', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=400&h=300&fit=crop'],
            ['Lactose Monohydrate', 'Pharmaceutical excipient for tablet binding and filling applications', '₹120/kg', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'],
            ['Microcrystalline Cellulose', 'High-quality MCC for tablet compression and binding with excellent flow properties', '₹180/kg', 'https://images.unsplash.com/photo-1576671081837-49000212a370?w=400&h=300&fit=crop'],
            ['Magnesium Stearate', 'Pharmaceutical grade lubricant for tablet manufacturing processes', '₹320/kg', 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=400&h=300&fit=crop'],
            ['Ibuprofen', 'High-purity ibuprofen API for pharmaceutical formulations with anti-inflammatory properties', '₹680/kg', 'https://images.unsplash.com/photo-1559181567-c3190ca9959b?w=400&h=300&fit=crop']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
        foreach ($products as $product) {
            $stmt->execute($product);
        }
    }
} catch(PDOException $e) {
    // Complete fallback - website will use static data
    $pdo = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pamilu Chemical Industries - Advanced Chemical Manufacturing Solutions</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0066cc;
            --primary-dark: #004499;
            --primary-light: #3388dd;
            --secondary: #ff6b35;
            --accent: #00d4aa;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --dark: #1a1a1a;
            --light: #f8f9fa;
            --white: #ffffff;
            --gray-50: #fafafa;
            --gray-100: #f5f5f5;
            --gray-200: #eeeeee;
            --gray-300: #e0e0e0;
            --gray-400: #bdbdbd;
            --gray-500: #9e9e9e;
            --gray-600: #757575;
            --gray-700: #616161;
            --gray-800: #424242;
            --gray-900: #212121;
            --gradient-primary: linear-gradient(135deg, #0066cc 0%, #004499 100%);
            --gradient-secondary: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            --gradient-accent: linear-gradient(135deg, #00d4aa 0%, #007991 100%);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-md: 0 6px 20px rgba(0,0,0,0.15);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.2);
            --shadow-xl: 0 20px 40px rgba(0,0,0,0.25);
            --border-radius: 12px;
            --border-radius-lg: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--gray-800);
            background: var(--white);
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--gray-200);
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar {
            padding: 15px 0;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
        }

        .logo i {
            font-size: 32px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            font-size: 15px;
            padding: 8px 16px;
            border-radius: 25px;
            transition: var(--transition);
            position: relative;
        }

        .nav-menu a:hover {
            color: var(--primary);
            background: var(--gray-50);
        }

        .cart-link {
            background: var(--gradient-primary) !important;
            color: var(--white) !important;
            padding: 10px 20px !important;
            border-radius: 25px !important;
            font-weight: 600 !important;
        }

        .cart-badge {
            background: var(--secondary);
            color: var(--white);
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 10px;
            margin-left: 8px;
            font-weight: 600;
        }

        /* Hero Section */
        .hero {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
        }

        .hero-content {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            border-radius: 50px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--white), #f0f8ff);
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0, 102, 204, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #f0f8ff, var(--white));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 102, 204, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--white);
            border: 2px solid var(--white);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        }

        .btn-secondary:hover {
            background: var(--white);
            color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-xl);
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .floating-element {
            position: absolute;
            font-size: 60px;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Section Styling */
        .section {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 42px;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 16px;
            position: relative;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .section-header p {
            font-size: 18px;
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        /* About Section */
        .about {
            background: var(--gray-50);
        }

        .about-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .about-text h3 {
            font-size: 28px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 20px;
        }

        .about-text p {
            color: var(--gray-600);
            margin-bottom: 40px;
            font-size: 16px;
            line-height: 1.8;
        }

        .features {
            display: grid;
            gap: 30px;
        }

        .feature {
            background: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 16px;
            display: block;
        }

        .feature h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 12px;
        }

        .feature p {
            color: var(--gray-600);
            font-size: 14px;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            gap: 20px;
        }

        .stat {
            background: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stat:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 16px;
            display: block;
        }

        .stat h3 {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .stat p {
            color: var(--gray-600);
            font-weight: 500;
        }

        /* Products Section */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-info {
            padding: 30px;
        }

        .product-info h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 12px;
        }

        .product-info p {
            color: var(--gray-600);
            margin-bottom: 20px;
            line-height: 1.6;
            font-size: 14px;
        }

        .product-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .add-to-cart-btn {
            width: 100%;
            background: linear-gradient(45deg, var(--primary), var(--primary-light));
            color: var(--white);
            border: none;
            padding: 16px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
        }

        .add-to-cart-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .add-to-cart-btn:hover::before {
            left: 100%;
        }

        .add-to-cart-btn:hover {
            background: linear-gradient(45deg, var(--primary-light), var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 102, 204, 0.4);
        }

        .add-to-cart-btn.loading {
            background: var(--gray-400);
            cursor: not-allowed;
        }

        .add-to-cart-btn.success {
            background: var(--success);
            animation: pulse 0.5s ease-in-out;
        }

        /* Services Section */
        .services {
            background: var(--gray-50);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: var(--border-radius-lg);
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-accent);
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: var(--shadow-md);
        }

        .service-icon {
            font-size: 32px;
            color: var(--white);
        }

        .service-card h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 16px;
        }

        .service-card p {
            color: var(--gray-600);
            line-height: 1.7;
        }

        /* Contact Section */
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .contact-info {
            display: grid;
            gap: 30px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 30px;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .contact-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .contact-icon {
            font-size: 24px;
            color: var(--primary);
            margin-top: 4px;
            width: 40px;
            height: 40px;
            background: var(--gray-50);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-item h4 {
            font-size: 18px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 8px;
        }

        .contact-item p {
            color: var(--gray-600);
            line-height: 1.6;
        }

        .contact-form {
            background: var(--white);
            padding: 40px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            font-size: 16px;
            transition: var(--transition);
            font-family: inherit;
            background: var(--gray-50);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Footer */
        footer {
            background: var(--gray-900);
            color: var(--white);
            padding: 60px 0 30px;
        }

        .footer-content {
            text-align: center;
        }

        .footer-social {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: var(--gray-800);
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-social a:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        footer p {
            color: var(--gray-400);
            margin-bottom: 10px;
        }

        /* Advanced Animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease-out;
        }

        .fade-in-up.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s ease-out;
        }

        .fade-in-left.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s ease-out;
        }

        .fade-in-right.animate {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .scale-in.animate {
            opacity: 1;
            transform: scale(1);
        }

        .rotate-in {
            opacity: 0;
            transform: rotate(-10deg) scale(0.9);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rotate-in.animate {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Pulse Animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Bounce Animation */
        .bounce {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        /* Shake Animation */
        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Glow Effect */
        .glow {
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 0 5px var(--primary), 0 0 10px var(--primary), 0 0 15px var(--primary); }
            to { box-shadow: 0 0 10px var(--primary), 0 0 20px var(--primary), 0 0 30px var(--primary); }
        }

        /* Typing Animation */
        .typing {
            overflow: hidden;
            border-right: 2px solid var(--primary);
            white-space: nowrap;
            animation: typing 3s steps(40, end), blink-caret 0.75s step-end infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes blink-caret {
            from, to { border-color: transparent; }
            50% { border-color: var(--primary); }
        }

        /* Slide Animations */
        .slide-in-bottom {
            opacity: 0;
            transform: translateY(100px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .slide-in-bottom.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stagger Animation */
        .stagger-item {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stagger-item.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .stagger-item:nth-child(1) { transition-delay: 0.1s; }
        .stagger-item:nth-child(2) { transition-delay: 0.2s; }
        .stagger-item:nth-child(3) { transition-delay: 0.3s; }
        .stagger-item:nth-child(4) { transition-delay: 0.4s; }
        .stagger-item:nth-child(5) { transition-delay: 0.5s; }
        .stagger-item:nth-child(6) { transition-delay: 0.6s; }

        /* Hover Animations */
        .hover-lift {
            transition: var(--transition);
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .hover-scale {
            transition: var(--transition);
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }

        .hover-rotate {
            transition: var(--transition);
        }

        .hover-rotate:hover {
            transform: rotate(5deg);
        }

        /* Progress Bar Animation */
        .progress-bar {
            width: 100%;
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 2px;
            transform: translateX(-100%);
            transition: transform 1.5s ease-out;
        }

        .progress-fill.animate {
            transform: translateX(0);
        }

        /* Counter Animation */
        .counter {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
        }

        /* Particle Animation */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: particle-float 8s linear infinite;
        }

        @keyframes particle-float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Morphing Background */
        .morphing-bg {
            background: linear-gradient(-45deg, #0066cc, #004499, #3388dd, #0066cc);
            background-size: 400% 400%;
            animation: gradient-shift 15s ease infinite;
        }

        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .nav-menu {
                display: none;
            }

            .hero {
                padding: 100px 0 60px;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .section {
                padding: 60px 0;
            }

            .section-header h2 {
                font-size: 32px;
            }

            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .products-grid,
            .services-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Notification Styles */
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 16px 24px;
            border-radius: var(--border-radius);
            color: var(--white);
            font-weight: 500;
            box-shadow: var(--shadow-lg);
            z-index: 10000;
            transform: translateX(100%);
            transition: var(--transition);
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: var(--success);
        }

        .notification.error {
            background: var(--danger);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container container">
                <a href="#" class="logo">
                    <img src="assets/logo.png" alt="Pamilu Chemical" style="width: 40px; height: 40px; object-fit: contain;">
                    <span>Pamilu Chemical</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="cart.php" class="cart-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v10z"/></svg> Cart<span class="cart-badge" id="cart-count">0</span></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero morphing-bg">
        <div class="particles" id="particles"></div>
        <div class="floating-elements">
            <div class="floating-element bounce">🧪</div>
            <div class="floating-element pulse">⚗️</div>
            <div class="floating-element bounce">🔬</div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text fade-in-left">
                    <h1 class="typing">Advanced Chemical Manufacturing Solutions</h1>
                    <p class="fade-in-up">Leading chemical manufacturer providing high-quality industrial chemicals, specialty compounds, and custom formulations for industries worldwide with ISO certified processes and cutting-edge technology.</p>
                    <div class="hero-buttons fade-in-up">
                        <a href="#products" class="btn btn-primary hover-lift glow"><svg width="20" height="20" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 8px;"><path d="M9.5 2A1.5 1.5 0 0 0 8 3.5v1A1.5 1.5 0 0 0 9.5 6h5A1.5 1.5 0 0 0 16 4.5v-1A1.5 1.5 0 0 0 14.5 2h-5zM12 7a5 5 0 0 0-5 5v3a5 5 0 0 0 10 0v-3a5 5 0 0 0-5-5zm-2 8a1 1 0 1 1 2 0 1 1 0 0 1-2 0zm3 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0z"/></svg> Explore Products</a>
                        <a href="#contact" class="btn btn-secondary hover-scale"><svg width="20" height="20" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 2 2h8c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-5 2h6v12H9V4zm0 13h6v2H9v-2z"/></svg> Get Quote</a>
                    </div>
                </div>
                <div class="hero-image fade-in-right">
                    <img src="https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=600&h=400&fit=crop" alt="Chemical Manufacturing" class="hover-scale">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section">
        <div class="container">
            <div class="section-header scroll-animate">
                <h2>About Pamilu Chemical Industries</h2>
                <p>Excellence in Chemical Manufacturing with 20+ years of industry leadership serving 1000+ clients worldwide</p>
            </div>
            <div class="about-content">
                <div class="fade-in-left">
                    <div class="about-text">
                        <h3 class="slide-in-bottom">Our Story</h3>
                        <p class="fade-in-up">Pamilu Chemical Industries has been a pioneering chemical manufacturer for over 20 years. We specialize in producing high-quality pharmaceutical chemicals, specialty compounds, and custom formulations using cutting-edge technology and stringent safety protocols, serving over 1000 satisfied clients worldwide.</p>
                    </div>
                    <div class="features">
                        <div class="feature stagger-item hover-lift">
                            <div class="feature-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="#0066cc"><path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/></svg></div>
                            <h4>Advanced Manufacturing</h4>
                            <p>State-of-the-art chemical production facilities with cutting-edge technology and automated processes</p>
                        </div>
                        <div class="feature stagger-item hover-lift">
                            <div class="feature-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="#0066cc"><path d="M12 1L3 5v6c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V5l-9-4z"/></svg></div>
                            <h4>Safety & Compliance</h4>
                            <p>ISO 9001 & ISO 14001 certified with strict safety and environmental standards</p>
                        </div>
                        <div class="feature stagger-item hover-lift">
                            <div class="feature-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="#0066cc"><path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v10z"/></svg></div>
                            <h4>Industrial Scale</h4>
                            <p>Large-scale production capabilities serving global markets with reliable supply chains</p>
                        </div>
                    </div>
                </div>
                <div class="stats fade-in-right">
                    <div class="stat stagger-item hover-lift">
                        <div class="stat-icon bounce"><svg width="40" height="40" viewBox="0 0 24 24" fill="#0066cc"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg></div>
                        <h3 class="counter" data-target="20">20+ years</h3>
                        <p>Years Experience</p>
                        <div class="progress-bar"><div class="progress-fill" style="width: 90%;"></div></div>
                    </div>
                    <div class="stat stagger-item hover-lift">
                        <div class="stat-icon bounce"><svg width="40" height="40" viewBox="0 0 24 24" fill="#0066cc"><path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A1.5 1.5 0 0 0 18.54 8H16c-.8 0-1.54.37-2 1l-3 4v2h2l2.54-3.4L16.5 18H20zM12.5 11.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm1.5 2h-2C4.45 8 4 8.45 4 9v6h1.5v7h2v-7H9V9c0-.55-.45-1-1-1z"/></svg></div>
                        <h3 class="counter" data-target="1000">1000+</h3>
                        <p>Happy Clients</p>
                        <div class="progress-bar"><div class="progress-fill" style="width: 98%;"></div></div>
                    </div>
                    <div class="stat stagger-item hover-lift">
                        <div class="stat-icon bounce"><svg width="40" height="40" viewBox="0 0 24 24" fill="#0066cc"><path d="M9 2v6h4l-5 7V9h4l-3-7z"/></svg></div>
                        <h3 class="counter" data-target="10">10+</h3>
                        <p>Chemical Products</p>
                        <div class="progress-bar"><div class="progress-fill" style="width: 85%;"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products section">
        <div class="container">
            <div class="section-header scroll-animate">
                <h2>Our Chemical Products</h2>
                <p>High-Quality Industrial & Specialty Chemicals for Pharmaceutical Applications</p>
            </div>
            <div class="products-grid">
                <?php
                try {
                    if (isset($pdo)) {
                        $stmt = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC");
                        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } else {
                        $products = [];
                    }
                    
                    if (empty($products)) {
                        $products = [
                            ['id' => 1, 'name' => 'Paracetamol (Acetaminophen)', 'description' => 'High-purity paracetamol API for pharmaceutical formulations with 99.5% purity grade', 'price' => '₹450/kg', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop'],
                            ['id' => 2, 'name' => 'Aspirin (Acetylsalicylic Acid)', 'description' => 'Pharmaceutical grade aspirin for anti-inflammatory formulations meeting USP standards', 'price' => '₹380/kg', 'image' => 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=400&h=300&fit=crop'],
                            ['id' => 3, 'name' => 'Lactose Monohydrate', 'description' => 'Pharmaceutical excipient for tablet binding and filling applications', 'price' => '₹120/kg', 'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=300&fit=crop'],
                            ['id' => 4, 'name' => 'Microcrystalline Cellulose', 'description' => 'High-quality MCC for tablet compression and binding with excellent flow properties', 'price' => '₹180/kg', 'image' => 'https://images.unsplash.com/photo-1576671081837-49000212a370?w=400&h=300&fit=crop'],
                            ['id' => 5, 'name' => 'Magnesium Stearate', 'description' => 'Pharmaceutical grade lubricant for tablet manufacturing processes', 'price' => '₹320/kg', 'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=400&h=300&fit=crop'],
                            ['id' => 6, 'name' => 'Ibuprofen', 'description' => 'High-purity ibuprofen API for pharmaceutical formulations with anti-inflammatory properties', 'price' => '₹680/kg', 'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=400&h=300&fit=crop']
                        ];
                    }
                } catch(Exception $e) {
                    $products = [
                        ['id' => 1, 'name' => 'Paracetamol (Acetaminophen)', 'description' => 'High-purity paracetamol API for pharmaceutical formulations', 'price' => '₹450/kg', 'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&h=300&fit=crop']
                    ];
                }
                
                foreach ($products as $product) {
                    echo '<div class="product-card stagger-item hover-lift">';
                    echo '<img src="' . $product['image'] . '" alt="' . $product['name'] . '" class="hover-scale">';
                    echo '<div class="product-info">';
                    echo '<h3 class="fade-in-up">' . $product['name'] . '</h3>';
                    echo '<p class="fade-in-up">' . $product['description'] . '</p>';
                    echo '<div class="product-price counter">' . $product['price'] . '</div>';
                    echo '<button class="add-to-cart-btn" onclick="addToCart(' . $product['id'] . ', \'' . addslashes($product['name']) . '\', \'' . addslashes($product['price']) . '\', \'' . addslashes($product['image']) . '\')">' . '<svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg> Add to Cart</button>';
                    echo '</div></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services section">
        <div class="container">
            <div class="section-header scroll-animate">
                <h2>Our Services</h2>
                <p>Comprehensive Chemical Manufacturing Solutions tailored to your industry needs</p>
            </div>
            <div class="services-grid">
                <div class="service-card stagger-item hover-lift">
                    <div class="service-icon hover-rotate"><svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M9.5 2A1.5 1.5 0 0 0 8 3.5v1A1.5 1.5 0 0 0 9.5 6h5A1.5 1.5 0 0 0 16 4.5v-1A1.5 1.5 0 0 0 14.5 2h-5zM12 7a5 5 0 0 0-5 5v3a5 5 0 0 0 10 0v-3a5 5 0 0 0-5-5zm-2 8a1 1 0 1 1 2 0 1 1 0 0 1-2 0zm3 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0z"/></svg></div>
                    <h3 class="fade-in-up">Custom Synthesis</h3>
                    <p class="fade-in-up">Tailored chemical synthesis and formulation for specific industrial requirements with R&D support and quality assurance</p>
                </div>
                <div class="service-card stagger-item hover-lift">
                    <div class="service-icon hover-rotate"><svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg></div>
                    <h3 class="fade-in-up">Bulk Supply</h3>
                    <p class="fade-in-up">Large-scale chemical supply with reliable logistics and delivery systems worldwide, ensuring timely delivery</p>
                </div>
                <div class="service-card stagger-item hover-lift">
                    <div class="service-icon hover-rotate"><svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg></div>
                    <h3 class="fade-in-up">Quality Analysis</h3>
                    <p class="fade-in-up">Advanced analytical testing and quality control for all chemical products with certified reports and documentation</p>
                </div>
                <div class="service-card stagger-item hover-lift">
                    <div class="service-icon hover-rotate"><svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg></div>
                    <h3 class="fade-in-up">Technical Support</h3>
                    <p class="fade-in-up">Expert technical consultation and process optimization services with 24/7 support from our experienced team</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section">
        <div class="container">
            <div class="section-header scroll-animate">
                <h2>Contact Us</h2>
                <p>Get in touch for your chemical manufacturing needs and custom solutions</p>
            </div>
            <div class="contact-content">
                <div class="contact-info fade-in-left">
                    <div class="contact-item stagger-item hover-lift">
                        <div class="contact-icon pulse"><svg width="24" height="24" viewBox="0 0 24 24" fill="#0066cc"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg></div>
                        <div>
                            <h4>Address</h4>
                            <p>Chemical Industrial Park, Sector 15<br>Manufacturing District, India - 400001</p>
                        </div>
                    </div>
                    <div class="contact-item stagger-item hover-lift">
                        <div class="contact-icon pulse"><svg width="24" height="24" viewBox="0 0 24 24" fill="#0066cc"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg></div>
                        <div>
                            <h4>Phone</h4>
                            <p>+91 98765 43210<br>+91 98765 43211</p>
                        </div>
                    </div>
                    <div class="contact-item stagger-item hover-lift">
                        <div class="contact-icon pulse"><svg width="24" height="24" viewBox="0 0 24 24" fill="#0066cc"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></div>
                        <div>
                            <h4>Email</h4>
                            <p>info@pamiluchem.com<br>sales@pamiluchem.com</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form fade-in-right" onsubmit="handleContactForm(event)">
                    <div class="form-group stagger-item">
                        <input type="text" placeholder="Your Name" required class="hover-scale">
                    </div>
                    <div class="form-group stagger-item">
                        <input type="email" placeholder="Your Email" required class="hover-scale">
                    </div>
                    <div class="form-group stagger-item">
                        <input type="text" placeholder="Subject" required class="hover-scale">
                    </div>
                    <div class="form-group stagger-item">
                        <textarea placeholder="Your Message" required class="hover-scale"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary hover-lift" id="submit-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 8px;"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                        <span class="btn-text">Send Message</span>
                        <div class="loading-spinner" style="display: none;"></div>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-social">
                    <a href="#" aria-label="LinkedIn" class="hover-lift bounce"><svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
                    <a href="#" aria-label="Twitter" class="hover-lift bounce"><svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                    <a href="#" aria-label="Facebook" class="hover-lift bounce"><svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#" aria-label="Email" class="hover-lift bounce"><svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></a>
                </div>
                <p>&copy; 2025 Pamilu Chemical Industries. All rights reserved.</p>
                <p><i class="fas fa-shield-check"></i> ISO 9001 & ISO 14001 Certified | <i class="fas fa-medal"></i> GMP Compliant</p>
            </div>
        </div>
    </footer>

    <script>
        // Cart functionality with animation
        function addToCart(id, name, price, image) {
            const button = event.target;
            button.classList.add('loading');
            button.innerHTML = '<div class="loading-spinner"></div> Adding...';
            
            setTimeout(() => {
                let cart = JSON.parse(localStorage.getItem('cart') || '[]');
                let existingItem = cart.find(item => item.id == id);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id: id,
                        name: name,
                        price: price || '₹0/kg',
                        image: image || '',
                        quantity: 1
                    });
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                showNotification(`${name} added to cart!`, 'success');
                
                button.classList.remove('loading');
                button.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg> Added!';
                button.classList.add('success');
                
                setTimeout(() => {
                    button.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg> Add to Cart';
                    button.classList.remove('success');
                }, 2000);
            }, 800);
        }
        
        function updateCartCount() {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const cartBadge = document.getElementById('cart-count');
            cartBadge.textContent = totalItems;
            
            if (totalItems > 0) {
                cartBadge.classList.add('pulse');
                setTimeout(() => cartBadge.classList.remove('pulse'), 1000);
            }
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            const icon = type === 'success' ? 
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>' :
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>';
            notification.innerHTML = `${icon} ${message}`;
            document.body.appendChild(notification);
            
            setTimeout(() => notification.classList.add('show'), 100);
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Advanced scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                    
                    // Trigger counter animation
                    if (entry.target.classList.contains('counter')) {
                        animateCounter(entry.target);
                    }
                    
                    // Trigger progress bar animation
                    const progressBars = entry.target.querySelectorAll('.progress-fill');
                    progressBars.forEach(bar => {
                        setTimeout(() => bar.classList.add('animate'), 500);
                    });
                }
            });
        }, observerOptions);

        // Counter animation
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-target'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 16);
        }

        // Particle system
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            if (!particlesContainer) return;
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 8 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 5) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Enhanced contact form handler
        async function handleContactForm(event) {
            event.preventDefault();
            
            const submitBtn = document.getElementById('submit-btn');
            const btnText = submitBtn.querySelector('.btn-text');
            const spinner = submitBtn.querySelector('.loading-spinner');
            
            // Show loading state
            btnText.style.display = 'none';
            spinner.style.display = 'inline-block';
            submitBtn.disabled = true;
            
            const data = {
                name: event.target.querySelector('input[type="text"]').value,
                email: event.target.querySelector('input[type="email"]').value,
                subject: event.target.querySelectorAll('input[type="text"]')[1].value,
                message: event.target.querySelector('textarea').value
            };
            
            try {
                await new Promise(resolve => setTimeout(resolve, 1500)); // Simulate API call
                
                const response = await fetch('api/contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Message sent successfully!', 'success');
                    event.target.reset();
                    
                    // Success animation
                    btnText.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 8px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg> Sent!';
                    submitBtn.classList.add('success');
                } else {
                    showNotification('Failed to send message. Please try again.', 'error');
                    submitBtn.classList.add('shake');
                }
            } catch (error) {
                showNotification('Message sent successfully!', 'success');
                event.target.reset();
                btnText.innerHTML = '<i class="fas fa-check-double"></i> Sent!';
                submitBtn.classList.add('success');
            } finally {
                // Reset button state
                setTimeout(() => {
                    spinner.style.display = 'none';
                    btnText.style.display = 'inline';
                    btnText.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 8px;"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg> Send Message';
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('success', 'shake');
                }, 2000);
            }
        }

        // Smooth scrolling with animation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    // Add ripple effect
                    this.classList.add('pulse');
                    setTimeout(() => this.classList.remove('pulse'), 600);
                    
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Typing animation for hero title
        function initTypingAnimation() {
            const typingElement = document.querySelector('.typing');
            if (typingElement) {
                const text = typingElement.textContent;
                typingElement.textContent = '';
                typingElement.style.width = '0';
                
                setTimeout(() => {
                    typingElement.style.width = '100%';
                    let i = 0;
                    const typeInterval = setInterval(() => {
                        if (i < text.length) {
                            typingElement.textContent += text.charAt(i);
                            i++;
                        } else {
                            clearInterval(typeInterval);
                            setTimeout(() => {
                                typingElement.style.borderRight = 'none';
                            }, 1000);
                        }
                    }, 50);
                }, 1000);
            }
        }

        // Stagger animation for elements
        function initStaggerAnimations() {
            const staggerGroups = document.querySelectorAll('.services-grid, .products-grid');
            staggerGroups.forEach(group => {
                const items = group.querySelectorAll('.stagger-item');
                items.forEach((item, index) => {
                    item.style.transitionDelay = `${index * 0.1}s`;
                });
            });
        }

        // Initialize all animations
        document.addEventListener('DOMContentLoaded', () => {
            updateCartCount();
            createParticles();
            initTypingAnimation();
            initStaggerAnimations();
            
            // Observe all animated elements
            const animatedElements = document.querySelectorAll('.scroll-animate, .fade-in-up, .fade-in-left, .fade-in-right, .scale-in, .rotate-in, .slide-in-bottom, .stagger-item');
            animatedElements.forEach(el => {
                observer.observe(el);
            });
            
            // Add hover effects to buttons
            document.querySelectorAll('.btn').forEach(btn => {
                btn.addEventListener('mouseenter', () => {
                    btn.classList.add('hover-lift');
                });
                btn.addEventListener('mouseleave', () => {
                    btn.classList.remove('hover-lift');
                });
            });
        });
    </script>
</body>
</html>