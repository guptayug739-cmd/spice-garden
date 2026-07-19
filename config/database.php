<?php
$host = 'localhost';
$dbname = 'spice_garden';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function isKitchen() {
    return isset($_SESSION['role']) && ($_SESSION['role'] == 'chef' || $_SESSION['role'] == 'admin');
}

function isDelivery() {
    return isset($_SESSION['role']) && ($_SESSION['role'] == 'delivery_boy' || $_SESSION['role'] == 'admin');
}

function getSetting($pdo, $key) {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : '';
}

function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

function getCartItems() {
    global $pdo;
    $items = [];
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        while ($row = $stmt->fetch()) {
            $row['quantity'] = $_SESSION['cart'][$row['id']];
            $items[] = $row;
        }
    }
    return $items;
}

function generateOrderNo() {
    return 'ORD' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
}
