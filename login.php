<?php 
include 'inc/header.php'; 

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'seller') {
            header("Location: sellerDashbourd.php"); 
        } else {
            header("Location: index.php"); 
        }
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
 ?>

<div class="form-container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div class="product-card" style="padding: 40px; width: 400px;">
        <h2 style="text-align: center; margin-bottom: 30px; color: #00d9ff;">Welcome Back</h2>
        
        <form action="login.php" method="POST">
            <div style="margin-bottom: 20px;">
                <input type="email" name="email" placeholder="Email Address" required 
                       style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
            </div>
            <div style="margin-bottom: 20px;">
                <input type="password" name="password" placeholder="Password" required 
                       style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
            </div>
            
            <button type="submit" name="login" class="btn-add" style="width: 100%; border: none;">Login</button>
            
            <p style="text-align: center; margin-top: 20px; color: #aaa;">
                Don't have an account? <a href="register.php" style="color: #00ff88;">Register</a>
            </p>
        </form>
    </div>
</div>

<?php include 'inc/footer.php'; ?>

