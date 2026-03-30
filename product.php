<?php 
    include 'inc/header.php'; 
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        header("Location: index.php");
        exit();
    }
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo "<div style='text-align:center; padding:50px; color:white;'>Product not found!</div>";
        include 'inc/footer.php';
        exit();
    }
?>


<div class="details-container">
    
    <div class="details-image">
        <img src="images/<?=  htmlspecialchars($product['image']); ?>" alt="<?=  htmlspecialchars($product['name']); ?>">
    </div>

    <div class="details-info">
        <span class="product-category">Product Details</span>
        <h1 class="product-title"><?=  htmlspecialchars($product['name']); ?></h1>
        
        <div class="product-price-detail">$<?=  htmlspecialchars($product['price']); ?></div>
        
        <p class="product-desc">
            <?php echo htmlspecialchars($product['description']); ?>
        </p>

        <div class="quantity-box">
            <label>Quantity:</label>
            <input type="number" value="1" min="1" id="quantity">
        </div>

        <div class="action-buttons">
            <a href="cart.php?action=add&id=<?=  $product['id']; ?>" class="btn-add"><i class="fas fa-shopping-bag" style="color: #fff;"></i></a>
            <a href="index.php" class="btn-details">Back to Shop</a>
        </div>
    </div>

</div>

<?php include 'inc/footer.php'; ?>