<?php
require_once 'config.php';

function getAllProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM products");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addProduct($name, $price, $description, $image_path) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image_path) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$name, $price, $description, $image_path]);
}

function deleteProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    return $stmt->execute([$id]);
}

function checkAdminLogin($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin && password_verify($password, $admin['password'])) {
        return true;
    }
    return false;
}
?>