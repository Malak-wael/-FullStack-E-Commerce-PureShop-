<?php
include 'inc/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

 $total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

 $errors = [];
 $success = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $payment = trim($_POST['payment_method']);
    $trans_ref = isset($_POST['transaction_ref']) ? trim($_POST['transaction_ref']) : NULL;
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    if (empty($address) || empty($phone) || empty($payment)) {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, address, phone, payment_method, transaction_ref) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $total_price, $address, $phone, $payment, $trans_ref]);
        
        unset($_SESSION['cart']);
        $success = "Order placed successfully!";
    }
}
?>

<div class="container" style="padding: 50px 5%; max-width: 800px; margin: auto;">
    <h2 class="section-title">Checkout</h2>

    <div class="glass-card" style="padding: 40px; border-radius: 20px; background: rgba(255,255,255,0.05);">
        
        <?php if ($success): ?>
            <div style="background: rgba(0,255,136,0.1); border: 1px solid #00ff88; padding: 20px; border-radius: 10px; text-align: center;">
                <h3 style="color: #00ff88;"><?=  $success; ?></h3>
                <a href="my_orders.php" class="btn-neon" style="margin-top: 20px;">View My Orders</a>
            </div>
        <?php else: ?>

            <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 10px; margin-bottom: 30px;">
                <h4 style="color: #ccc;">Total Amount: <span style="color: #00ff88; float: right;">$<?=  number_format($total_price, 2); ?></span></h4>
            </div>

            <?php if ($errors): ?>
                <div style="color: #ff0055; margin-bottom: 20px;"><?=  implode('<br>', $errors); ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group mb-3">
                    <label style="color: #ccc;">Full Address</label>
                    <input type="text" name="address" required style="width: 100%; padding: 15px; background: #16213e; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 8px; margin-top: 5px;" placeholder="Enter your delivery address">
                </div>

                <div class="form-group mb-3">
                    <label style="color: #ccc;">Phone Number</label>
                    <input type="text" name="phone" required style="width: 100%; padding: 15px; background: #16213e; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 8px; margin-top: 5px;" placeholder="Enter your phone">
                </div>

                <div class="form-group mb-3">
                    <label style="color: #ccc;">Payment Method</label>
                    <select name="payment_method" id="payment_method" required onchange="togglePaymentDetails()" style="width: 100%; padding: 15px; background: #16213e; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 8px; margin-top: 5px;">
                        <option value="" disabled selected>-- Select Payment Method --</option>
                        <option value="Cash on Delivery">Cash on Delivery </option>
                        <option value="InstaPay">InstaPay</option>
                        <option value="Vodafone Cash">Vodafone Cash</option>
                    </select>
                </div>
                <div id="payment_details_box" style="display:none; background: rgba(0, 217, 255, 0.1); padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #00d9ff;">
                    <div id="payment_info" style="color: #00d9ff; margin-bottom: 15px;"></div>
                    <label style="color: #ccc; font-size: 14px;">Transaction Reference Number (رقم العملية)</label>
                    <input type="text" name="transaction_ref" placeholder="Enter Transaction ID" style="width: 100%; padding: 10px; background: #16213e; border: 1px solid #333; color: #fff; border-radius: 5px; margin-top: 5px;">
                </div>
                
                <button type="submit" class="btn-neon" style="width: 100%; padding: 15px; font-size: 18px; border: none;">
                    Place Order
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    function togglePaymentDetails() {
        var method = document.getElementById('payment_method').value;
        var box = document.getElementById('payment_details_box');
        var info = document.getElementById('payment_info');
        
        if (method === 'Vodafone Cash') {
            box.style.display = 'block';
            info.innerHTML = '<strong>Send Money to:</strong> 01223572094 (Vodafone Wallet)';
        } else if (method === 'InstaPay') {
            box.style.display = 'block';
            info.innerHTML = '<strong>Send Money to:</strong> pureshop@instapay (InstaPay Link)';
        } else {
            box.style.display = 'none';
        }
    }
</script>

<?php include 'inc/footer.php'; ?>