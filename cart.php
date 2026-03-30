<?php
include 'inc/header.php'; 

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
        echo "<script>alert('Product added to cart!'); window.location='cart.php';</script>";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit();
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]); 
        } else {
            $_SESSION['cart'][$id]['quantity'] = $quantity; 
        }
    }
    header("Location: cart.php");
    exit();
}
?>

<div class="container" style="padding: 50px 5%;">
    <h2 class="section-title">Shopping Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
    <form action="" method="POST">
        <div class="cart-table" style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 20px;">
            <table style="width: 100%; color: #fff; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #333;">
                        <th style="padding: 15px; text-align: left;">Product</th>
                        <th style="padding: 15px;">Price</th>
                        <th style="padding: 15px;">Quantity</th>
                        <th style="padding: 15px;">Subtotal</th>
                        <th style="padding: 15px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_price = 0;
                    foreach ($_SESSION['cart'] as $id => $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total_price += $subtotal;
                    ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <td style="padding: 15px; display: flex; align-items: center;">
                            <img src="images/<?= $item['image']; ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; margin-right: 15px;">
                            <span><?= $item['name']; ?></span>
                        </td>
                        <td style="padding: 15px; text-align: center; color: #00ff88;">$<?= $item['price']; ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <input type="number" name="qty[<?= $id; ?>]" value="<?= $item['quantity']; ?>" min="1" style="width: 60px; padding: 5px; background: #16213e; border: 1px solid #333; color: #fff; text-align: center; border-radius: 5px;">
                        </td>
                        <td style="padding: 15px; text-align: center; font-weight: bold;">$<?= number_format($subtotal, 2); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="cart.php?action=remove&id=<?= $id; ?>" style="color: #ff0055; text-decoration: none;">
                                <i class="fas fa-trash"></i> Remove
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="text-align: right; margin-top: 20px;">
                <button type="submit" name="update_cart" class="btn-details" style="cursor: pointer;">Update Cart</button>
            </div>
        </div>
    </form>

    <div class="cart-summary" style="margin-top: 30px; text-align: right; background: rgba(255,255,255,0.05); padding: 30px; border-radius: 15px; float: right; width: 100%; max-width: 400px;">
        <h3 style="color: #fff; margin-bottom: 20px;">Cart Total: <span style="color: #00ff88;">$<?php echo number_format($total_price, 2); ?></span></h3>
        <a href="checkout.php" class="btn-neon" style="display: block; text-align: center; width: 100%;">Proceed to Checkout</a>
    </div>
    <div style="clear: both;"></div>

    <?php else: ?>
        <p style="text-align: center; color: #888; margin-top: 50px;">Your cart is empty. <a href="index.php" style="color: #00d9ff;">Go Shopping</a></p>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>