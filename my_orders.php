<?php
include 'inc/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

 $user_id = $_SESSION['user_id'];

if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$cancel_id, $user_id]);
    echo "<script>alert('Order Cancelled!'); window.location='my_orders.php';</script>";
}

 $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
 $stmt->execute([$user_id]);
 $orders = $stmt->fetchAll();
?>

<div class="container" style="padding: 50px 5%;">
    <h2 class="section-title">My Orders</h2>

    <?php if ($orders): ?>
        <?php foreach($orders as $order): 
            $current_step = $order['current_step'];             
            $is_cancelled = ($order['status'] == 'cancelled');
        ?>
            <div class="glass-card" style="padding: 30px; margin-bottom: 30px; border-radius: 15px; background: rgba(255,255,255,0.05);">
                
                <!-- Header -->
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #333; padding-bottom: 15px; margin-bottom: 20px;">
                    <h4 style="color: #00d9ff;">Order #<?= $order['id']; ?></h4>
                    <span style="color: #888;"><?= date("d M, Y", strtotime($order['created_at'])); ?></span>
                </div>
                
                <?php if ($is_cancelled): ?>
                    <div style="text-align: center; padding: 20px; background: rgba(255,0,85,0.1); border-radius: 10px;">
                        <h3 style="color: #ff0055;">Order Cancelled</h3>
                    </div>
                <?php else: ?>
                    <!-- Timeline Tracker -->
                    <div class="tracker-container">
                        <!-- Step 1 -->
                        <div class="tracker-step <?php if($current_step >= 1) echo 'completed'; if($current_step == 1) echo 'active'; ?>">
                            <div class="step-circle"><i class="fas fa-check"></i></div>
                            <div class="step-text">Placed</div>
                        </div>
                        <!-- Step 2 -->
                        <div class="tracker-step <?php if($current_step >= 2) echo 'completed'; if($current_step == 2) echo 'active'; ?>">
                            <div class="step-circle"><i class="fas fa-box"></i></div>
                            <div class="step-text">Processing</div>
                        </div>
                        <!-- Step 3 -->
                        <div class="tracker-step <?php if($current_step >= 3) echo 'completed'; if($current_step == 3) echo 'active'; ?>">
                            <div class="step-circle"><i class="fas fa-truck"></i></div>
                            <div class="step-text">Shipped</div>
                        </div>
                        <!-- Step 4 -->
                        <div class="tracker-step <?php if($current_step >= 4) echo 'completed active'; ?>">
                            <div class="step-circle"><i class="fas fa-home"></i></div>
                            <div class="step-text">Delivered</div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Details -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                    <div>
                        <p style="color: #ccc; font-size: 14px;">Payment: <?= $order['payment_method']; ?></p>
                        <span style="font-size: 22px; color: #00ff88; font-weight: bold;">$<?php echo $order['total_price']; ?></span>
                    </div>

                    <?php if ($order['status'] == 'pending'): ?>
                        <a href="my_orders.php?cancel_id=<?= $order['id']; ?>" 
                           onclick="return confirm('Are you sure?');"
                           style="background: transparent; border: 1px solid #ff0055; color: #ff0055; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-size: 13px;">
                           Cancel Order
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; color: #888;">No orders found.</p>
    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>