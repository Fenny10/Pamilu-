<?php
session_start();
$productId = $_GET['id'] ?? 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chemical Product - Pamilu Chemical Industries</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <img src="assets/images/logo.svg" alt="Pamilu Chemical Logo">
                    <span>Pamilu Chemical</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#about">About</a></li>
                    <li><a href="index.php#products">Products</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <section class="product-details" style="padding: 120px 0 80px;">
        <div class="container">
            <div id="product-content">
                <div class="loading">Loading product details...</div>
            </div>
        </div>
    </section>

    <script>
        const productId = <?php echo $productId; ?>;
        
        async function loadProductDetails() {
            try {
                let product;
                try {
                    const response = await fetch(`api/products.php?id=${productId}`);
                    product = await response.json();
                } catch (error) {
                    // Fallback to static products
                    const products = [
                        { id: 1, name: 'Industrial Sulfuric Acid', description: 'High-purity sulfuric acid for industrial applications including metal processing, fertilizer production, and chemical synthesis.', price: '₹68/kg', image: 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=300&h=200&fit=crop', category: 'Industrial Acids' },
                        { id: 2, name: 'Sodium Hydroxide (Caustic Soda)', description: 'Premium grade sodium hydroxide for soap manufacturing, paper production, and water treatment applications.', price: '₹52/kg', image: 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=300&h=200&fit=crop', category: 'Alkalis' },
                        { id: 3, name: 'Methanol (Methyl Alcohol)', description: 'High-purity methanol for use as solvent, antifreeze, fuel additive, and chemical intermediate.', price: '₹34/kg', image: 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=300&h=200&fit=crop', category: 'Solvents' },
                        { id: 4, name: 'Polyethylene Glycol (PEG)', description: 'Various grades of PEG for pharmaceutical, cosmetic, and industrial applications with different molecular weights.', price: '₹96/kg', image: 'https://images.unsplash.com/photo-1576086213369-97a306d36557?w=300&h=200&fit=crop', category: 'Specialty Chemicals' },
                        { id: 5, name: 'Hydrochloric Acid', description: 'Technical and food grade hydrochloric acid for metal cleaning, pH control, and food processing.', price: '₹26/kg', image: 'https://images.unsplash.com/photo-1554475901-4538ddfbccc2?w=300&h=200&fit=crop', category: 'Industrial Acids' },
                        { id: 6, name: 'Acetone (Propanone)', description: 'High-purity acetone for use as solvent in paint, plastic, and pharmaceutical industries.', price: '₹71/kg', image: 'https://images.unsplash.com/photo-1628595351029-c2bf17511435?w=300&h=200&fit=crop', category: 'Solvents' }
                    ];
                    product = products.find(p => p.id == productId) || products[0];
                }
                
                document.getElementById('product-content').innerHTML = `
                    <div class="product-detail-card">
                        <div class="product-image">
                            <img src="${product.image}" alt="${product.name}">
                        </div>
                        <div class="product-info">
                            <h1>${product.name}</h1>
                            <p class="category">${product.category}</p>
                            <p class="description">${product.description}</p>
                            <div class="price">${product.price}</div>
                            <div class="purchase-section">
                                <div class="quantity-selector">
                                    <label>Quantity (kg):</label>
                                    <input type="number" id="quantity" value="1" min="1" max="1000">
                                </div>
                                <div class="total-price">
                                    <strong>Total: <span id="total-price">${product.price}</span></strong>
                                </div>
                                <button class="btn btn-primary" onclick="addToCart('${product.name}', ${product.price.replace(/[^0-9]/g, '')}, '${product.image}')">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                                <button class="btn btn-primary purchase-btn" onclick="purchaseProduct('${product.name}')">
                                    <i class="fas fa-shopping-cart"></i> Purchase Now
                                </button>
                                <button class="btn btn-secondary" onclick="getQuote('${product.name}')">
                                    <i class="fas fa-envelope"></i> Get Quote
                                </button>
                                <div class="purchase-info">
                                    <h4>Purchase Information:</h4>
                                    <ul>
                                        <li>Minimum order: 1 kg</li>
                                        <li>Bulk discounts available for orders above 100 kg</li>
                                        <li>Free delivery for orders above ₹10,000</li>
                                        <li>Payment: Cash on delivery or bank transfer</li>
                                        <li>Delivery time: 2-5 business days</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } catch (error) {
                document.getElementById('product-content').innerHTML = '<p>Product not found</p>';
            }
        }
        
        function purchaseProduct(productName) {
            const quantity = parseInt(document.getElementById('quantity').value);
            const priceText = document.querySelector('.price').textContent;
            const price = parseInt(priceText.replace(/[^0-9]/g, ''));
            const image = document.querySelector('.product-image img').src;
            
            // Add to cart and go to checkout
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const existingItem = cart.find(item => item.name === productName);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({ name: productName, price, image, quantity });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            window.location.href = 'checkout.php';
        }
        
        function getQuote(productName) {
            window.location.href = 'index.php#contact';
        }
        
        // Update total price when quantity changes
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const quantityInput = document.getElementById('quantity');
                if (quantityInput) {
                    quantityInput.addEventListener('input', updateTotalPrice);
                }
            }, 1000);
        });
        
        function updateTotalPrice() {
            const quantity = document.getElementById('quantity').value;
            const priceText = document.querySelector('.price').textContent;
            const pricePerKg = parseInt(priceText.replace(/[^0-9]/g, ''));
            const total = pricePerKg * quantity;
            document.getElementById('total-price').textContent = `₹${total.toLocaleString()}`;
        }
        
        function addToCart(name, price, image) {
            const quantity = parseInt(document.getElementById('quantity').value);
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            
            const existingItem = cart.find(item => item.name === name);
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({ name, price, image, quantity });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            alert(`${quantity} kg of ${name} added to cart!`);
            
            // Update cart count if on main page
            if (window.updateCartCount) {
                window.updateCartCount();
            }
        }
        
        loadProductDetails();
    </script>

    <style>
        .product-detail-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .product-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .product-info h1 {
            color: var(--dark-text);
            margin-bottom: 0.5rem;
        }
        
        .category {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .description {
            color: var(--light-text);
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2rem;
        }
        
        .purchase-section {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .quantity-selector input {
            padding: 8px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            width: 100px;
        }
        
        .purchase-btn {
            background: var(--primary-color);
        }
        
        .total-price {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin: 1rem 0;
        }
        
        .purchase-info {
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--steel-gray);
            border-radius: 10px;
        }
        
        .purchase-info h4 {
            color: var(--dark-text);
            margin-bottom: 1rem;
        }
        
        .purchase-info ul {
            list-style: none;
            padding: 0;
        }
        
        .purchase-info li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0e0e0;
            color: var(--light-text);
        }
        
        .purchase-info li:before {
            content: '✓';
            color: var(--primary-color);
            font-weight: bold;
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .product-detail-card {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>