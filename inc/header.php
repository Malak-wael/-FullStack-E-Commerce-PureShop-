<?php include 'inc/database.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Glass Shop</title>
    <!-- Font Awesome Icons -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
    <link rel="stylesheet" href="css/all.min.css">
    <!--  Custom CSS -->
    <link rel="stylesheet" href="assets/style.css">
    <!--  Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

</head>

<body>

    <!-- Navbar -->
    <nav>
    <!-- اللوجو -->
    <div class="logo">PURE<span>SHOP</span></div>

    <!-- زرار الموبايل -->
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- اللينكات -->
    <div class="nav-links" id="nav-links">
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'seller'): ?>
            <a href="sellerDashbourd.php">Dashboard</a>
        <?php endif; ?>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>

    <!-- البحث (نظيف بدون ستايل) -->
    <div class="search-wrapper">
        <form action="products.php" method="GET">
            <input type="text" name="search" id="searchInput" placeholder="Search for products...">
            <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
            <button type="button" id="voiceBtn" class="voice-btn"><i class="fas fa-microphone"></i></button>
        </form>
    </div>

    <!-- الأيقونات -->
    <div class="nav-icons" id="nav-icons">
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="user-greet">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
        <?php else: ?>
            <a href="login.php"><i class="fas fa-user"></i></a>
        <?php endif; ?>
        
        <a href="cart.php"><i class="fas fa-shopping-bag"></i></a>
    </div>
</nav>
    <script>
        const hamburger = document.getElementById("hamburger");
        const navLinks = document.getElementById("nav-links");
        const navIcons = document.getElementById("nav-icons");

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            navIcons.classList.toggle('active');
        });
    </script>

    <script>
        const voiceBtn = document.getElementById('voiceBtn');
        const searchInput = document.getElementById('searchInput');
        // نجيب الفورم اللي لافين الكل
        const searchForm = document.querySelector('form');

        if ('webkitSpeechRecognition' in window) {
            const recognition = new webkitSpeechRecognition();
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'en-US'; // أو 'ar-SA' لو عايز عربي

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;

                // 1. اكتب الكلام في الخانة عشان المستخدم يشوفه
                searchInput.value = transcript;

                // 2. امنح المستخدم ثانية يشوف الكلام وبعدين اعمل Search
                setTimeout(() => {
                    searchForm.submit(); // ده بيماثل انك داست على زرار البحث
                }, 500);
            };

            recognition.onstart = function() {
                // لما يبدأ يسمع، غير شكل الزرار
                voiceBtn.innerHTML = '<i class="fas fa-circle" style="color: red; animation: blink 1s infinite;"></i>';
            }

            recognition.onend = function() {
                // رجع الزرار لطبيعته
                voiceBtn.innerHTML = '<i class="fas fa-microphone" style="color: #00d9ff;"></i>';
            }

            voiceBtn.addEventListener('click', function() {
                recognition.start();
            });

        } else {
            voiceBtn.style.display = 'none'; // اخفي الزرار لو المتصفح مش دايم
        }
    </script>