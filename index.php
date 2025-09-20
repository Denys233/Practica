<?php
session_start();
require_once 'functions.php';
require_once 'includes/header.php';

$products = getAllProducts();
?>

<section class="catalog">
    <h2>Каталог</h2>
    
   <div class="product-grid">
    <?php foreach ($products as $product): ?>
    <div class="product-card">
        <?php if (!empty($product['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                 class="product-image">
        <?php endif; ?>
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p class="price"><?php echo htmlspecialchars($product['price']); ?> грн</p>
        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
        <button class="buy-btn">Купити</button>
    </div>
    <?php endforeach; ?>
</div>
</section>
<?php require_once 'includes/footer.php'; ?>