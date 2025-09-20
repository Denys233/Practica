<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin.php');
    exit;
}

require_once 'functions.php';
require_once 'includes/header.php';

// Обробка додавання товару
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $image_path = $target_path;
        }
    }
    
    if (addProduct($name, $price, $description, $image_path)) {
        $success = "Товар успішно додано";
    } else {
        $error = "Помилка при додаванні товару";
    }
}

// Обробка видалення товару
if (isset($_GET['delete_id'])) {
    if (deleteProduct($_GET['delete_id'])) {
        $success = "Товар успішно видалено";
    } else {
        $error = "Помилка при видаленні товару";
    }
}

$products = getAllProducts();
?>

<section class="admin-panel">
    <h2>Панель адміністратора</h2>
    
    <?php if (isset($success)): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <div class="admin-sections">
        <div class="add-product">
            <h3>Додавання товару</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Назва:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Ціна:</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Опис:</label>
                    <textarea id="description" name="description" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Зображення:</label>
                    <input type="file" id="image" name="image">
                </div>
                
                <button type="submit" name="add_product" class="add-btn">Додати</button>
            </form>
        </div>
        
        <div class="product-list">
            <h3>Список товарів</h3>
            
            <?php foreach ($products as $product): ?>
            <div class="admin-product-item">
                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                <p>Ціна: <?php echo htmlspecialchars($product['price']); ?> грн</p>
                <?php if ($product['image_path']): ?>
                    <img src="<?php echo $product['image_path']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="100">
                <?php endif; ?>
                <a href="admin_panel.php?delete_id=<?php echo $product['id']; ?>" class="delete-btn" onclick="return confirm('Ви впевнені, що хочете видалити цей товар?')">Видалити</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>