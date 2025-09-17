<?php
session_start();
require_once 'logger.php';
require_once 'db.php';

if (!isset($_SESSION['username'])) {
    writeLog("Acesso não autorizado à finalização de compra.");
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
writeLog("Usuário '$username' acessou a página de checkout.");

$stmt = $pdo->prepare("SELECT first_name, last_name, email, phone FROM lpa_customers WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    writeLog("Usuário '$username' não encontrado na tabela lpa_customers.");
    header("Location: login.php");
    exit;
}

// Calcular total do carrinho
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmtTotal = $pdo->prepare("SELECT product_id, price FROM lpa_products WHERE product_id IN ($placeholders)");
    $stmtTotal->execute($ids);
    $products = $stmtTotal->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as $prod) {
        $pid = $prod['product_id'];
        $qty = $_SESSION['cart'][$pid];
        $total += $prod['price'] * $qty;
    }
} else {
    $total = 0;
}

$paymentError = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $payment_method = $_POST['payment_method'] ?? '';

    if (!$payment_method) {
        $paymentError = "Please select a payment method.";
    } else {
        // Salvar pedido no banco
        $insert = $pdo->prepare("INSERT INTO purchase_orders (username, first_name, last_name, email, phone, payment_method, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->execute([
            $username,
            $user['first_name'],
            $user['last_name'],
            $user['email'],
            $user['phone'],
            $payment_method,
            $total
        ]);

        writeLog("Usuário '$username' finalizou uma compra.");

        // Limpar o carrinho
        unset($_SESSION['cart']);

        // Salvar nome do usuário na sessão para exibir na página de sucesso
        $_SESSION['purchase_name'] = $user['first_name'];

        // Redirecionar para página de sucesso
        header("Location: payment_success.php");
        exit;
    }
}

include 'header.php';
include 'menu.php';
?>

<style>
.checkout-container {
    font-family: Arial, sans-serif;
    font-size: 1rem;
    line-height: 1.5;
    padding: 20px 15px;
    width: 100%;
    box-sizing: border-box;
}

.checkout-container .container {
    max-width: 1200px; /* Aumentado ainda mais */
    margin: 0 auto;
    padding: 0 20px;
    box-sizing: border-box;
}

.checkout-container h1 {
    font-size: 1.75rem; /* Um pouco maior */
    font-weight: bold;
    margin-bottom: 1rem;
    text-align: left;
}

.checkout-container form {
    display: flex;
    flex-direction: column;
    gap: 18px;
    max-width: 1200px; /* Aumentado */
    margin: 20px auto 0 auto;
}

.checkout-container label {
    font-weight: bold;
    font-size: 1.1rem;
    color: #444;
}

.checkout-container input[type="text"],
.checkout-container input[type="email"],
.checkout-container select {
    padding: 16px; /* Maior */
    font-size: 1.15rem; /* Maior */
    border-radius: 4px;
    border: 1px solid #ccc;
    width: 100%;
    box-sizing: border-box;
}

.checkout-container input[readonly] {
    background-color: #f2f2f2;
}

.checkout-container .button-blue,
.checkout-container .button-green {
    padding: 14px 32px; /* Botões maiores */
    font-size: 1.15rem; /* Fonte maior */
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
    flex: none;
    min-width: 160px;
}

.checkout-container .button-blue {
    background-color: #007bff;
    color: #fff;
}

.checkout-container .button-blue:hover {
    background-color: #0056b3;
}

.checkout-container .button-green {
    background-color: #28a745;
    color: #fff;
}

.checkout-container .button-green:hover {
    background-color: #1e7e34;
}

.checkout-container .button-container {
    display: flex;
    gap: 20px;
    margin-top: 25px;
    justify-content: center;
}

.checkout-container .error-message {
    color: #d9534f;
    font-weight: bold;
    margin-bottom: 15px;
    text-align: center;
}

@media (max-width: 768px) {
    .checkout-container {
        padding: 20px 10px;
    }
    .checkout-container .button-container {
        flex-direction: column;
        align-items: center;
    }
    .checkout-container .button-blue,
    .checkout-container .button-green {
        width: 100%;
        min-width: unset;
    }
}
</style>

<div class="checkout-container">
    <div class="container">
        <h1>Checkout</h1>

        <?php if ($paymentError): ?>
            <p class="error-message"><?= htmlspecialchars($paymentError) ?></p>
        <?php endif; ?>

        <form method="post" action="checkout.php" novalidate>
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required value="<?= htmlspecialchars($user['first_name']) ?>" readonly>

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" required value="<?= htmlspecialchars($user['last_name']) ?>" readonly>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>" readonly>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone" required value="<?= htmlspecialchars($user['phone']) ?>" readonly>

            <label for="payment_method">Payment Method:</label>
            <select id="payment_method" name="payment_method" required>
                <option value="" disabled <?= $paymentError ? '' : 'selected' ?>>Select a payment method</option>
                <option value="PayPal" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'PayPal') ? 'selected' : '' ?>>PayPal</option>
                <option value="VISA" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'VISA') ? 'selected' : '' ?>>VISA</option>
                <option value="MasterCard" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'MasterCard') ? 'selected' : '' ?>>MasterCard</option>
                <option value="Direct Deposit" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Direct Deposit') ? 'selected' : '' ?>>Direct Deposit</option>
            </select>

            <div class="button-container">
                <button type="submit" class="button-green">Pay Now</button>
                <button type="button" class="button-blue" onclick="window.location.href='cart.php'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
