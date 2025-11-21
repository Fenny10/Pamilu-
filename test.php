<?php
// Simple test page without database dependency
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pamilu Chemical Industries - Test Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .hero { text-align: center; padding: 40px 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; margin-bottom: 30px; }
        .products { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 30px 0; }
        .product-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 8px; }
        .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn:hover { background: #5a67d8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1><i class="fas fa-vials"></i> Pamilu Chemical Industries</h1>
            <p>Advanced Chemical Manufacturing Solutions</p>
            <a href="#" class="btn"><i class="fas fa-flask"></i> Explore Products</a>
        </div>
        
        <h2><i class="fas fa-industry"></i> Our Chemical Products</h2>
        <div class="products">
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=300&h=200&fit=crop" alt="Paracetamol">
                <h3>Paracetamol (Acetaminophen)</h3>
                <p>High-purity paracetamol API for pharmaceutical formulations</p>
                <div style="font-weight: bold; color: #667eea;">₹450/kg</div>
                <button class="btn"><i class="fas fa-plus"></i> Add to Cart</button>
                <a href="#" class="btn"><i class="fas fa-eye"></i> View Details</a>
            </div>
            
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=300&h=200&fit=crop" alt="Aspirin">
                <h3>Aspirin (Acetylsalicylic Acid)</h3>
                <p>Pharmaceutical grade aspirin for anti-inflammatory formulations</p>
                <div style="font-weight: bold; color: #667eea;">₹380/kg</div>
                <button class="btn"><i class="fas fa-plus"></i> Add to Cart</button>
                <a href="#" class="btn"><i class="fas fa-eye"></i> View Details</a>
            </div>
            
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=300&h=200&fit=crop" alt="Lactose">
                <h3>Lactose Monohydrate</h3>
                <p>Pharmaceutical excipient for tablet binding and filling</p>
                <div style="font-weight: bold; color: #667eea;">₹120/kg</div>
                <button class="btn"><i class="fas fa-plus"></i> Add to Cart</button>
                <a href="#" class="btn"><i class="fas fa-eye"></i> View Details</a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <h3><i class="fas fa-check-circle"></i> Website is Working!</h3>
            <p>All icons and styling are loading correctly.</p>
            <a href="index.php" class="btn"><i class="fas fa-home"></i> Go to Main Site</a>
        </div>
    </div>
</body>
</html>