<?php
session_start();
require_once 'config/db_connect.php';

// Get customer email from session or form
$customerEmail = $_SESSION['customer_email'] ?? '';

if ($_POST && isset($_POST['email'])) {
    $customerEmail = $_POST['email'];
    $_SESSION['customer_email'] = $customerEmail;
}

$orders = [];
if ($customerEmail) {
    try {
        $stmt = $pdo->prepare("SELECT o.*, COUNT(oi.id) as item_count FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id WHERE o.customer_email = ? GROUP BY o.id ORDER BY o.created_at DESC");
        $stmt->execute([$customerEmail]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $orders = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Pamilu Chemical Industries</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 1rem 0; position: fixed; width: 100%; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 2rem; }
        .logo { display: flex; align-items: center; gap: 12px; font-size: 1.5rem; font-weight: 700; color: #0066cc; text-decoration: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 8rem 2rem 2rem; }
        .page-header { text-align: center; margin-bottom: 3rem; }
        .page-header h1 { font-size: 2.5rem; color: white; margin-bottom: 0.5rem; }
        .page-header p { color: rgba(255,255,255,0.8); font-size: 1.1rem; }
        .email-form { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-group { display: flex; gap: 1rem; align-items: center; }
        .form-group input { flex: 1; padding: 1rem; border: 2px solid #e1e5e9; border-radius: 10px; font-size: 1rem; }
        .btn { padding: 1rem 2rem; background: #0066cc; color: white; border: none; border-radius: 10px; cursor: pointer; font-size: 1rem; display: flex; align-items: center; gap: 8px; }
        .btn:hover { background: #004499; }
        .orders-grid { display: grid; gap: 1.5rem; }
        .order-card { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .order-id { font-size: 1.2rem; font-weight: 600; color: #333; }
        .order-status { padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; font-weight: 500; }
        .status.pending { background: #fff3cd; color: #856404; }
        .status.processing { background: #cce5ff; color: #004085; }
        .status.shipped { background: #e2e3e5; color: #383d41; }
        .status.delivered { background: #d4edda; color: #155724; }
        .status.cancelled { background: #f8d7da; color: #721c24; }
        .order-details { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .detail-item { }
        .detail-label { font-size: 0.9rem; color: #666; margin-bottom: 0.25rem; }
        .detail-value { font-weight: 600; color: #333; }
        .no-orders { text-align: center; padding: 3rem; background: rgba(255,255,255,0.95); border-radius: 15px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: white; text-decoration: none; margin-bottom: 2rem; }
        .back-link:hover { color: rgba(255,255,255,0.8); }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="assets/logo.png" alt="Pamilu Chemical" style="width: 32px; height: 32px; object-fit: contain;">
                <span>Pamilu Chemical</span>
            </a>
            <div>
                <a href="index.php" style="color: #0066cc; text-decoration: none; margin-right: 1rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 6px; vertical-align: middle;"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Home
                </a>
                <a href="cart.php" style="color: #0066cc; text-decoration: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 6px; vertical-align: middle;"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg> Cart
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <a href="index.php" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Back to Home
        </a>

        <div class="page-header">
            <h1>
                <svg width="32" height="32" viewBox="0 0 24 24" fill="white" style="margin-right: 12px; vertical-align: middle;">
                    <path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                </svg>
                My Orders
            </h1>
            <p>Track your chemical orders and delivery status</p>
        </div>

        <div class="email-form">
            <form method="POST">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Enter your email to view orders" value="<?php echo htmlspecialchars($customerEmail); ?>" required>
                    <button type="submit" class="btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                        View Orders
                    </button>
                </div>
            </form>
        </div>

        <?php if ($customerEmail && !empty($orders)): ?>
            <div class="orders-grid">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">Order #<?php echo $order['id']; ?></div>
                            <div class="order-status status <?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>
                        <div class="order-details">
                            <div class="detail-item">
                                <div class="detail-label">Customer Name</div>
                                <div class="detail-value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Total Amount</div>
                                <div class="detail-value">₹<?php echo number_format($order['total_amount'], 2); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Items</div>
                                <div class="detail-value"><?php echo $order['item_count']; ?> items</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Order Date</div>
                                <div class="detail-value"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif ($customerEmail): ?>
            <div class="no-orders">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="#ccc" style="margin-bottom: 1rem;">
                    <path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                </svg>
                <h3>No Orders Found</h3>
                <p>You haven't placed any orders yet with this email address.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>