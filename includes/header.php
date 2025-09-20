<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Інтернет-магазин</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Інтернет-магазин</h1>
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <a href="admin_panel.php" class="admin-link">Панель адміністратора</a>
            <a href="logout.php" class="logout-link">Вийти</a>
        <?php else: ?>
            <a href="admin.php" class="admin-link">Вхід</a>
        <?php endif; ?>
    </header>