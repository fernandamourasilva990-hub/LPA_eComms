<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// Verifica login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

// Recebe JSON
$input = json_decode(file_get_contents('php://input'), true);

$product_id = isset($input['product_id']) ? (int)$input['product_id'] : 0;
$quantity = isset($input['quantity']) ? (int)$input['quantity'] : 1;

if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity.']);
    exit;
}

// Consulta o produto para verificar estoque e dados
$stmt = $pdo->prepare('SELECT quantity FROM lpa_products WHERE product_id = ?');
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

$stock = (int)$product['quantity'];

if ($quantity > $stock) {
    echo json_encode(['success' => false, 'message' => "Only $stock items available in stock."]);
    exit;
}

// Inicializa carrinho na sessão
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Atualiza a quantidade no carrinho
if (isset($_SESSION['cart'][$product_id])) {
    $newQty = $_SESSION['cart'][$product_id] + $quantity;
    if ($newQty > $stock) {
        echo json_encode(['success' => false, 'message' => "Cannot add more than $stock items for this product."]);
        exit;
    }
    $_SESSION['cart'][$product_id] = $newQty;
} else {
    $_SESSION['cart'][$product_id] = $quantity;
}

echo json_encode(['success' => true]);

