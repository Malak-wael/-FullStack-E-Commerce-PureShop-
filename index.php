<?php include 'inc/header.php'; ?>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-text">
        <h1>Future is <span>Now</span></h1>
        <p>Experience shopping like never before. Premium quality products with a modern touch.</p>
        <a href="products.php" class="btn-neon">Explore Collection</a>
    </div>
    <div class="hero-img">
        <img src="assets/hero-img.webp" alt="Featured Product">
    </div>
</div>

<!-- Products Section -->
<div class="products-section">
    <h2 class="section-title">Top Trending</h2>

    <div class="products-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM products LIMIT 6");

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($products) {
            foreach ($products as $product) :
        ?>
                <!-- Product Card -->
                <div class="product-card">
                    <div class="product-img-container">
                        <img src="images/<?= htmlspecialchars($product['image']); ?>  " class="product-img" alt="Product">
                    </div>
                    <div class="product-info">
                        <h3 class="product-name text-light"><?= htmlspecialchars($product['name']); ?> </h3>
                        <div class="product-price">$<?= htmlspecialchars($product['price']); ?> </div>
                        <a href="cart.php?action=add&id=<?= $product['id'];   ?> " class="btn-add"><i class="fas fa-shopping-bag" style="color: #fff;"></i></a>
                        <a href="product.php?id=<?= $product['id'];   ?>" class="btn-details">Learn more</a>
                    </div>
                </div>
        <?php
            endforeach;
        } else {
            echo "<p style='text-align:center; color:#fff;'>No products found.</p>";
        }
        ?>
    </div>
</div>
<?php include 'inc/footer.php'; ?>