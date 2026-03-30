
<?php 
include 'inc/header.php'; 
 
 if (isset($_POST['register'])) {
     $username = $_POST['username'];
     $password = $_POST['password'];
     $email = $_POST['email'];
     $role = $_POST['role'];
     $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
     $stmt->execute([$email]);
     $hashed_password = password_hash($password, PASSWORD_DEFAULT);
     
     if ($stmt->rowCount() > 0) {
         echo "<script>alert('Email already exists!');</script>";
     } else {
         $stmt = $pdo->prepare("INSERT INTO users (username,  password, email, role) VALUES (?, ?, ?, ?)");
         if ($stmt->execute([$username,  $hashed_password,$email, $role])) {
             echo "<script>alert('Registered Successfully! Please login.'); window.location='login.php';</script>";

         }
     }
 }
 ?>

<div class="form-container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div class="product-card" style="padding: 40px; width: 400px;">
        <h2 style="text-align: center; margin-bottom: 30px; color: #00d9ff;">Create Account</h2>

        <form action="register.php" method="POST">
            <div style="margin-bottom: 20px;">
                <input type="text" name="username" placeholder="Full Name" required
                    style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
            </div>
            <div style="margin-bottom: 20px;">
                <input type="email" name="email" placeholder="Email Address" required
                    style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
            </div>
            <div style="margin-bottom: 20px;">
                <input type="password" name="password" placeholder="Password" required
                    style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
            </div>

            <select name="role" style="width: 100%; padding: 15px; background: rgba(255,255,255,0.1); border: none; border-radius: 10px; color: #fff;">
                <option value="buyer">Buyer </option>
                <option value="seller">Seller </option>
            </select>

            <button type="submit" name="register" class="btn-add" style="width: 100%; border: none;">Register</button>

            <p style="text-align: center; margin-top: 20px; color: #aaa;">
                Already have an account? <a href="login.php" style="color: #00ff88;">Login</a>
            </p>
        </form>
    </div>
</div>

<?php include 'inc/footer.php'; ?>

