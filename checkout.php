<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pamilu Chemical Industries</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 1rem 0; position: fixed; width: 100%; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 2rem; }
        .logo { font-size: 1.8rem; font-weight: 700; color: #0066cc; }
        .container { max-width: 800px; margin: 0 auto; padding: 8rem 2rem 2rem; }
        .checkout-header { text-align: center; margin-bottom: 3rem; }
        .checkout-header h1 { font-size: 2.5rem; color: white; margin-bottom: 0.5rem; }
        .checkout-header p { color: rgba(255,255,255,0.8); font-size: 1.1rem; }
        .form-section { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #0066cc; }
        .order-summary { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); padding: 2rem; border-radius: 20px; margin-bottom: 2rem; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .btn { padding: 1rem 2rem; background: linear-gradient(135deg, #0066cc 0%, #004499 100%); color: white; border: none; border-radius: 50px; cursor: pointer; font-size: 1.1rem; width: 100%; transition: all 0.3s ease; position: relative; overflow: hidden; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,102,204,0.3); }
        .btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s; }
        .btn:hover::before { left: 100%; }
        .total { font-size: 1.8rem; font-weight: 700; color: #0066cc; text-align: center; margin: 1rem 0; }
        .section-title { font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo"><img src="assets/logo.png" alt="Pamilu Chemical" style="width: 32px; height: 32px; object-fit: contain; margin-right: 8px;"> Pamilu Chemical Industries</div>
            <div>
                <a href="cart.php" style="color: #0066cc; text-decoration: none; margin-right: 1rem;"><svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 6px; vertical-align: middle;"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg> Back to Cart</a>
                <a href="index.php" style="color: #0066cc; text-decoration: none;"><svg width="16" height="16" viewBox="0 0 24 24" fill="#0066cc" style="margin-right: 6px; vertical-align: middle;"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Home</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div class="checkout-header">
            <h1><svg width="32" height="32" viewBox="0 0 24 24" fill="white" style="margin-right: 12px; vertical-align: middle;"><path d="M20 4H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 13H4V8h16v9zm-10-7h2v2h-2zm4 0h2v2h-2z"/></svg> Secure Checkout</h1>
            <p>Complete your order with confidence</p>
        </div>
        
        <div class="form-section">
            <h2 class="section-title"><svg width="20" height="20" viewBox="0 0 24 24" fill="#333" style="margin-right: 8px;"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg> Customer Information</h2>
            <form id="checkout-form">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="address">Delivery Address</label>
                    <textarea id="address" name="address" rows="3"></textarea>
                </div>
            </form>
        </div>
        
        <div class="order-summary">
            <h3 class="section-title"><svg width="20" height="20" viewBox="0 0 24 24" fill="#333" style="margin-right: 8px;"><path d="M18 17H6v-2h12v2zm0-4H6v-2h12v2zm0-4H6V7h12v2zM3 22l1.5-1.5L6 22l1.5-1.5L9 22l1.5-1.5L12 22l1.5-1.5L15 22l1.5-1.5L18 22l1.5-1.5L21 22V2l-1.5 1.5L18 2l-1.5 1.5L15 2l-1.5 1.5L12 2l-1.5 1.5L9 2L7.5 3.5L6 2L4.5 3.5L3 2v20z"/></svg> Order Summary</h3>
            <div id="order-items"></div>
            <div class="total" id="order-total">Total: ₹0</div>
        </div>
        
        <button class="btn" onclick="placeOrder()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg> Place Order
        </button>
    </div>

    <script>
        function loadOrderSummary() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const orderItemsDiv = document.getElementById('order-items');
            const totalDiv = document.getElementById('order-total');
            
            if (cart.length === 0) {
                window.location.href = 'cart.php';
                return;
            }
            
            let total = 0;
            orderItemsDiv.innerHTML = '';
            
            cart.forEach(item => {
                const price = parseFloat(item.price.replace('₹', '').replace('/kg', '')) || 0;
                const itemTotal = price * item.quantity;
                total += itemTotal;
                
                orderItemsDiv.innerHTML += `
                    <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #eee;">
                        <span>${item.name} x ${item.quantity}</span>
                        <span>₹${itemTotal.toFixed(2)}</span>
                    </div>
                `;
            });
            
            totalDiv.textContent = `Total: ₹${total.toFixed(2)}`;
        }
        
        async function placeOrder() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const form = document.getElementById('checkout-form');
            const formData = new FormData(form);
            
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const total = cart.reduce((sum, item) => {
                const price = parseFloat(item.price.replace('₹', '').replace('/kg', '')) || 0;
                return sum + (price * item.quantity);
            }, 0);
            
            const orderData = {
                name: formData.get('name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                items: cart.map(item => ({
                    id: item.id,
                    name: item.name,
                    quantity: item.quantity,
                    price: parseFloat(item.price.replace('₹', '').replace('/kg', '')) || 0
                })),
                total: total
            };
            
            try {
                const response = await fetch('api/process_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(orderData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    localStorage.removeItem('cart');
                    alert(`Order placed successfully! Order ID: ${result.order_id}`);
                    window.location.href = 'index.php';
                } else {
                    alert('Order failed: ' + result.message);
                }
            } catch (error) {
                alert('Order processing failed. Please try again.');
            }
        }
        
        document.addEventListener('DOMContentLoaded', loadOrderSummary);
    </script>
</body>
</html>