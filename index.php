<?php
session_start();
require_once 'logger.php';
writeLog("Acessou a Home");
include 'includes/header.php';
?>

<main>
    <?php if (isset($_SESSION['username'])): ?>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        <p><a href="logout.php">Logout</a></p>
    <?php else: ?>
        <?php include 'includes/login.php'; ?>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
