<?php
session_start();
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<!-- Image banner -->
<div class="home-banner">
    <img src="images/lpa-home.jpg" alt="LPA Home Banner">
</div>

<main style="padding: 20px; max-width: 900px; margin: 0 auto; text-align: center;">
    <h1>Welcome to LPA eComms Store</h1>

    <?php if (isset($_SESSION['username'])): ?>
        <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>! You are logged in.</p>
    <?php endif; ?>

     <p class="hero-subtitle">Cutting-edge technology at your fingertips. Discover top products and exclusive deals.</p>
 

    <div class="cta-buttons">
        <a href="catalog.php" class="cta-button cta-primary">Shop Now</a>
    </div>
</main>

<style>
.home-banner img {
    width: 100%;
    height: auto;
    display: block;
    margin: 0 auto 30px auto;
    border-radius: 8px;
}

.cta-buttons {
    margin-top: 30px;
    text-align: center;
}

.cta-button {
    display: inline-block;
    padding: 14px 28px;
    font-size: 18px;
    border-radius: 6px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.cta-primary {
    background-color: #007BFF;
    color: #fff;
}

.cta-primary:hover {
    background-color: #0056b3;
}
</style>

<?php include 'footer.php'; ?>

