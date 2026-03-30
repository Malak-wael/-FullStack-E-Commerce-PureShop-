<?php
include 'inc/header.php';

// 1. جلب كلمة البحث من الرابط (URL)
 $search = isset($_GET['search']) ? $_GET['search'] : '';

// 2. بناء الاستعلام حسب وجود كلمة بحث ولا لأ
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $search_param = "%" . $search . "%"; 
    $stmt->execute([$search_param, $search_param]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-3">
    <div class="row">
        <h1 style="color:#00d9ff;" class="section-title mt-2 text-center">
            <?php 
            if (!empty($search)) {
                echo "Search Results for: <span style='color:#00ff88;'>" . htmlspecialchars($search) . "</span>";
            } else {
                echo "Products";
            }
            ?>
        </h1>

        <?php 
        if (count($products) > 0) {
            foreach ($products as $product) :
        ?>
                <div class="col-md-3 mt-4">
                    <div class="product-card">
                        <div class="product-img-container">
                            <img src="images/<?= htmlspecialchars($product["image"]) ?>" class="product-img" alt="Product">
                        </div>
                        <div class="product-info">
                            <h3 class="product-name text-light"><?= htmlspecialchars($product["name"]) ?></h3>
                            <div class="product-price">$<?= htmlspecialchars($product["price"]) ?></div>
                            <a href="cart.php?action=add&id=<?= $product["id"] ?>" class="btn-add"><i class="fas fa-shopping-bag" style="color: #fff;"></i></a>
                            <a href="product.php?id=<?= $product['id']; ?>" class="btn-details">Learn more</a>
                        </div>
                    </div>
                </div>
        <?php 
            endforeach;
        } else {
            echo "<div class='col-12 text-center' style='margin-top: 50px; color: #888;'>";
            echo "<h3>No products found matching your search.</h3>";
            echo "<a href='products.php' class='btn-neon' style='margin-top: 15px;'>View All Products</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<?php include 'inc/footer.php'; ?>