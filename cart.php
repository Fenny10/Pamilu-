<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Pamilu Chemical Industries</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .header { background: #0066cc; color: white; padding: 1rem 0; margin-bottom: 2rem; }
        .cart-item { background: white; padding: 1.5rem; margin-bottom: 1rem; border-radius: 10px; display: flex; align-items: center; gap: 1rem; }
        .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .item-details { flex: 1; }
        .item-name { font-weight: 600; margin-bottom: 0.5rem; }
        .item-price { color: #0066cc; font-weight: 600; }
        .quantity-controls { display: flex; align-items: center; gap: 0.5rem; }
        .quantity-controls button { padding: 0.5rem; border: none; background: #0066cc; color: white; border-radius: 5px; cursor: pointer; }
        .checkout-section { background: white; padding: 2rem; border-radius: 10px; margin-top: 2rem; }
        .btn { padding: 1rem 2rem; background: #0066cc; color: white; border: none; border-radius: 50px; cursor: pointer; font-size: 1rem; }
        .total { font-size: 1.5rem; font-weight: 700; color: #0066cc; margin: 1rem 0; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><img src="assets/logo.png" alt="Pamilu Chemical" style="width: 32px; height: 32px; object-fit: contain; margin-right: 8px; vertical-align: middle;"><svg width="24" height="24" viewBox="0 0 24 24" fill="white" style="margin-right: 8px; vertical-align: middle;"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg> Shopping Cart</h1>
        </div>
    </div>
    
    <div class="container">
        <div id="cart-items"></div>
        
        <div class="checkout-section">
            <div class="total" id="cart-total">Total: ₹0</div>
            <button class="btn" onclick="proceedToCheckout()" id="checkout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;"><path d="M20 4H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h4v-2H4V8l8 5 8-5v9h-8v2h8c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg> Proceed to Checkout
            </button>
            <a href="index.php" style="margin-left: 1rem; text-decoration: none; color: #666;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#666" style="margin-right: 8px; vertical-align: middle;"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg> Continue Shopping
            </a>
        </div>
    </div>

    <script>
        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const cartItemsDiv = document.getElementById('cart-items');
            const totalDiv = document.getElementById('cart-total');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<div style="text-align: center; padding: 2rem;"><h3>Your cart is empty</h3></div>';
                totalDiv.textContent = 'Total: ₹0';
                return;
            }
            
            let total = 0;
            cartItemsDiv.innerHTML = '';
            
            cart.forEach((item, index) => {
                const price = parseFloat(item.price.replace('₹', '').replace('/kg', '')) || 0;
                const itemTotal = price * item.quantity;
                total += itemTotal;
                
                cartItemsDiv.innerHTML += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="item-details">
                            <div class="item-name">${item.name}</div>
                            <div class="item-price">${item.price}</div>
                        </div>
                        <div class="quantity-controls">
                            <button onclick="updateQuantity(${index}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <button onclick="removeItem(${index})" style="background: #dc3545; margin-left: 1rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="white"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        </button>
                    </div>
                `;
            });
            
            totalDiv.textContent = `Total: ₹${total.toFixed(2)}`;
        }
        
        function updateQuantity(index, change) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            cart[index].quantity += change;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCart();
        }
        
        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCart();
        }
        
        function proceedToCheckout() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }
            window.location.href = 'checkout.php';
        }
        
        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
</body>
</html>