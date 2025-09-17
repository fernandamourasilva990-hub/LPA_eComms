<?php
session_start();
require_once 'logger.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['purchase_name'])) {
    // Se acessar direto sem fazer compra
    header("Location: home.php");
    exit;
}

$username = $_SESSION['username'];
$first_name = $_SESSION['purchase_name'];
writeLog("Usuário '$username' acessou página de confirmação de pagamento.");

include 'header.php';
include 'menu.php';
?>

<style>
.confirmation-container {
    font-family: Arial, sans-serif;
    font-size: 1rem;
    line-height: 1.5;
    padding: 20px 15px;
    max-width: 600px;
    margin: 40px auto;
    box-sizing: border-box;
    text-align: center;
}

.confirmation-container h1 {
    font-size: 1.75rem;
    font-weight: bold;
    margin-bottom: 1rem;
}

.confirmation-container p {
    font-size: 1.15rem;
    margin-bottom: 30px;
}

.confirmation-container .button-blue {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 14px 32px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 1.15rem;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.confirmation-container .button-blue:hover {
    background-color: #0056b3;
}
</style>

<div class="confirmation-container">
    <h1>Payment Success</h1>
    <p><?= htmlspecialchars($first_name) ?>, your payment was successful and your order has been completed.</p>
    <button class="button-blue" onclick="window.location.href='home.php'">Close</button>
</div>

<?php include 'footer.php'; ?>

<?php
// Remove o nome da sessão para não exibir a mensagem novamente
unset($_SESSION['purchase_name']);
?>
