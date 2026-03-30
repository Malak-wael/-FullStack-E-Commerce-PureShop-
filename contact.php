<?php 
include 'inc/header.php'; 

 $msg_sent = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // هنا كود الإرسال (PHPMailer أو mail)
    $msg_sent = true;
}
?>

<style>
    .contact-container {
        display: flex;
        flex-wrap: wrap;
        gap: 50px;
        padding: 80px 5%;
    }
    
    .contact-form-box {
        flex: 1;
        min-width: 300px;
        background: rgba(255, 255, 255, 0.05);
        padding: 40px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .contact-info-box {
        flex: 1;
        min-width: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 30px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .info-item i {
        font-size: 30px;
        color: #00d9ff;
        width: 60px;
        height: 60px;
        background: rgba(0, 217, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .info-item h4 { color: #fff; margin-bottom: 5px; }
    .info-item p { color: #888; }

    .form-group { margin-bottom: 20px; }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 15px;
        background: #16213e;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: #00ff88;
        outline: none;
    }

    .success-msg {
        background: rgba(0, 255, 136, 0.1);
        border: 1px solid #00ff88;
        padding: 20px;
        border-radius: 10px;
        color: #00ff88;
        text-align: center;
        margin-bottom: 20px;
    }
</style>

<div class="contact-container">
    
    <div class="contact-form-box">
        <h2 style="color:#00d9ff; margin-bottom: 30px;">Get in Touch</h2>

        <?php if($msg_sent): ?>
            <div class="success-msg">
                <i class="fas fa-check-circle"></i> Thank you! Your message has been sent.
            </div>
        <?php else: ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <input type="text" name="subject" placeholder="Subject">
            </div>
            <div class="form-group">
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="btn-neon" style="width: 100%; border: none;">Send Message</button>
        </form>
        
        <?php endif; ?>
    </div>

    <div class="contact-info-box">
        <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h4>Location</h4>
                <p>123 New Assiut, Assiut, Egypt</p>
            </div>
        </div>
        <div class="info-item">
            <i class="fas fa-envelope"></i>
            <div>
                <h4>Email Us</h4>
                <p>support@pureshop.com</p>
            </div>
        </div>
        <div class="info-item">
            <i class="fas fa-phone-alt"></i>
            <div>
                <h4>Call Us</h4>
                <p>+20 100 123 4567</p>
            </div>
        </div>
        
        <!-- Social Icons -->
        <div style="margin-top: 20px;">
            <a href="#" style="color: #fff; font-size: 24px; margin-right: 15px;"><i class="fab fa-facebook"></i></a>
            <a href="#" style="color: #fff; font-size: 24px; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="color: #fff; font-size: 24px; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
        </div>
    </div>

</div>

<?php include 'inc/footer.php'; ?>