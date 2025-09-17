<?php
session_start();
require_once 'logger.php';
require_once 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['quantities'] as $productId => $qty) {
            $qty = max(0, (int)$qty);
            if ($qty == 0) {
                unset($_SESSION['cart'][$productId]);
                writeLog("Removed product ID $productId from cart");
            } else {
                $_SESSION['cart'][$productId] = $qty;
                writeLog("Updated product ID $productId quantity to $qty");
            }
        }
    }
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$total = 0;
?>

<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<style>
main {
  font-family: Arial, sans-serif;
  font-size: 1rem;
  line-height: 1.5;
  padding: 20px 15px;
  width: 100%;
  box-sizing: border-box;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  box-sizing: border-box;
}

h1 {
  font-size: 1.5rem;
  font-weight: bold;
  margin-bottom: 1rem;
}

table {
  border-collapse: collapse;
  width: 100%;
  margin-top: 20px;
}

table th,
table td {
  border: 1px solid #ccc;
  padding: 10px;
  font-size: 1rem;
}

table input[type="number"] {
  width: 60px;
  padding: 5px;
  font-size: 1rem;
}

.button-blue {
  background-color: #007bff;
  color: #fff;
  border: none;
  padding: 10px 20px;
  cursor: pointer;
  border-radius: 4px;
  font-size: 1rem;
  transition: background-color 0.3s ease;
}

.button-blue:hover {
  background-color: #0056b3;
}

.button-green {
  background-color: #28a745;
  color: #fff;
  border: none;
  padding: 10px 20px;
  cursor: pointer;
  border-radius: 4px;
  font-size: 1rem;
  transition: background-color 0.3s ease;
}

.button-green:hover {
  background-color: #1e7e34;
}

.actions {
  text-align: center;
  margin-top: 20px;
}

.actions button,
.actions a.button-blue {
  margin: 0 5px;
  min-width: 120px;
}
</style>

<main>
  <div class="container">
    <h1>Your Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <form method="post" action="cart.php">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Description</th>
                        <th style="text-align: right;">Price</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ids = array_keys($cart);
                    if (!empty($ids)) {
                        $placeholders = implode(',', array_fill(0, count($ids), '?'));
                        $stmt = $pdo->prepare("SELECT product_id, product_name, product_desc, price FROM lpa_products WHERE product_id IN ($placeholders)");
                        $stmt->execute($ids);
                        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($products as $row):
                            $pid = $row['product_id'];
                            $qty = $cart[$pid];
                            $subtotal = $row['price'] * $qty;
                            $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['product_desc']) ?></td>
                        <td style="text-align: right;">$<?= number_format($row['price'], 2) ?></td>
                        <td style="text-align: center;">
                            <input type="number" name="quantities[<?= $pid ?>]" value="<?= $qty ?>" min="0" />
                        </td>
                        <td style="text-align: right;">$<?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <?php
                        endforeach;
                    } else {
                        echo '<tr><td colspan="5" style="text-align:center;">Your cart is empty.</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                        <td style="text-align: right;"><strong>$<?= number_format($total, 2) ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <div class="actions">
                <button type="submit" name="update" class="button-blue">Update Cart</button>
                <button type="button" onclick="window.location.href='checkout.php'" class="button-green">Finalize Purchase</button>
            </div>
        </form>
    <?php endif; ?>

    <div class="actions">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="catalog.php" class="button-blue">Continue Shopping</a>
        <?php else: ?>
            <a href="login.php" class="button-blue">Login</a>
        <?php endif; ?>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

