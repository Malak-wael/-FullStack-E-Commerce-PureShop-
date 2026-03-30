<?php
include 'inc/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.php");
    exit();
}

$edit_mode = false;
$edit_product = ['name' => '', 'price' => '', 'description' => '', 'image' => '', 'id' => ''];

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$edit_id, $_SESSION['user_id']]);
    $product = $stmt->fetch();
    if ($product) {
        $edit_mode = true;
        $edit_product = $product;
    }
}

// ========== (Update Logic) ==========
if (isset($_POST['update_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $image_name = $_POST['old_image']; // افتراضياً الصورة القديمة

    if (!empty($_FILES['image']['name'])) {
        $new_img_name = time() . "_" . $_FILES['image']['name'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $new_img_name)) {
            if (file_exists("images/" . $_POST['old_image'])) {
                unlink("images/" . $_POST['old_image']);
            }
            $image_name = $new_img_name;
        }
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE id=? AND user_id=?");
    if ($stmt->execute([$name, $price, $desc, $image_name, $id, $_SESSION['user_id']])) {
        echo "<script>alert('Product Updated!'); window.location='sellerDashbourd.php';</script>";
    }
}

// ==========   (Add Logic) ==========
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image_name)) {
            $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $desc, $image_name, $_SESSION['user_id']]);
            echo "<script>alert('Product Added!');</script>";
        }
    }
}

// ==========   (Delete Logic) ==========
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete_id'], $_SESSION['user_id']]);
    $p = $stmt->fetch();
    if ($p) {
        if (file_exists("images/" . $p['image'])) unlink("images/" . $p['image']);
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        echo "<script>alert('Deleted!'); window.location='sellerDashbourd.php';</script>";
    }
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$_SESSION['user_id']]);
$my_products = $stmt->fetchAll();
?>


<div class="container">
    <div class="dashboard-container">
        <h1 style="color:#00d9ff;" class="mt-2">Seller Dashboard</h1>

        <div class="forms-wrapper">

            <div class="form-box">
                <h3>Add New Product</h3>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="text" name="name" placeholder="Name" required style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;">
                    <input type="number" name="price" placeholder="Price" step="0.01" required style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;">
                    <textarea name="description" placeholder="Description" style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;"></textarea>
                    <input type="file" name="image" required style="margin-bottom:15px; color:#fff;">
                    <button type="submit" name="add_product" class="btn-neon">Add Product</button>
                </form>
            </div>

            <?php if ($edit_mode): ?>
                <div class="form-box" style="border: 1px solid #00d9ff;">
                    <h3>Edit Product (ID: <?= $edit_product['id']; ?>)</h3>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= $edit_product['id']; ?>">
                        <input type="hidden" name="old_image" value="<?= $edit_product['image']; ?>">

                        <input type="text" name="name" value="<?= $edit_product['name']; ?>" required style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;">
                        <input type="number" name="price" value="<?= $edit_product['price']; ?>" step="0.01" required style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;">
                        <textarea name="description" style="width:100%; margin-bottom:10px; padding:10px; background:#16213e; border:none; color:#fff;"><?php echo $edit_product['description']; ?></textarea>

                        <label style="color:#aaa; font-size:12px;">Current Image: <?= $edit_product['image']; ?></label>
                        <input type="file" name="image" style="margin-bottom:15px; color:#fff;">

                        <button type="submit" name="update_product" class="btn-neon" style="background:linear-gradient(45deg, #6f88c5, #00fffb);">Save Changes</button>
                        <a href="sellerDashbourd.php" class="btn-cancel">Cancel</a>
                    </form>
                </div>
            <?php endif; ?>

        </div>

        <h2 style="color:#fff;">My Products</h2>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($my_products as $my_product): ?>
                    <tr>
                        <td><img src="images/<?= $my_product['image']; ?>" class="prod-img"></td>
                        <td><?= $my_product['name']; ?></td>
                        <td>$<?= $my_product['price']; ?></td>
                        <td>
                            <a href="sellerDashbourd.php?edit_id=<?= $my_product['id']; ?>" class="btn-edit"><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="sellerDashbourd.php?delete_id=<?= $my_product['id']; ?>" class="btn-delete" onclick="return confirm('Sure?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'inc/footer.php'; ?>