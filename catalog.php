<?php
session_start();
require_once 'db.php';

include 'header.php';
include 'menu.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if ($search !== '') {
        $stmt = $pdo->prepare("SELECT * FROM lpa_products WHERE product_name LIKE :search OR product_desc LIKE :search");
        $stmt->execute(['search' => '%' . $search . '%']);
    } else {
        $stmt = $pdo->query("SELECT * FROM lpa_products");
    }
} catch (PDOException $e) {
    echo "Error fetching products: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Catalog</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f6f6f6;
  margin: 0;
  padding: 0;
  color: #333;
  line-height: 1.5;
}

.container {
  max-width: 1200px;
  padding: 0 15px;
  margin: 0 auto;
  box-sizing: border-box;
}

main {
  padding: 1rem 0;
  background: none;
  box-shadow: none;
  border-radius: 0;
  width: 100%;
  box-sizing: border-box;
}

h2 {
  font-size: 1.5rem;
  font-weight: bold;
  margin-bottom: 1rem;
  color: #222;
}

.products-container {
  display: flex;
  flex-wrap: wrap;
  gap: 1.25rem;
  justify-content: center;
}

.product {
  background: #fff;
  padding: 1rem;
  border-radius: 8px;
  box-shadow: 0 0 5px rgba(0,0,0,0.1);
  text-align: center;
  max-width: 300px;
  flex: 1 1 280px;
  display: flex;
  flex-direction: column;
  align-items: center;
  transition: transform 0.2s ease;
}

.product:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.product img {
  width: 200px;
  height: 200px;
  object-fit: contain;
  border-radius: 5px;
  background: #fff;
  margin-bottom: 1rem;
  box-shadow: 0 0 6px rgba(0,0,0,0.05);
}

.product h3 {
  margin: 0.5rem 0;
  font-size: 1.25rem;
  color: #222;
}

.product p {
  margin: 0.25rem 0;
  font-size: 1rem;
  color: #555;
  flex-grow: 1;
}

.product input[type="number"] {
  width: 70px;
  font-size: 1rem;
  margin-top: 0.5rem;
  padding: 0.4rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  text-align: center;
}

button {
  background: #4CAF50;
  color: white;
  border: none;
  padding: 0.75rem 1.25rem;
  cursor: pointer;
  border-radius: 5px;
  margin-top: 1rem;
  font-size: 1rem;
  font-weight: 600;
  transition: background-color 0.3s ease;
  align-self: stretch;
}

button:hover {
  background: #45a049;
}

@media (max-width: 600px) {
  main {
    padding: 1rem 0;
    margin: 1rem 0;
  }
  .products-container {
    flex-direction: column;
    gap: 1rem;
  }
  .product {
    max-width: 100%;
    flex: 1 1 100%;
  }
  .product img {
    width: 100%;
    height: auto;
    max-height: 300px;
  }
  button {
    align-self: center;
    width: auto;
  }
}

/* Modal styles */
#customModal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.5);
  font-family: Arial, sans-serif;
}

#customModalContent {
  background-color: #fff;
  margin: 15% auto;
  padding: 20px;
  border-radius: 8px;
  width: 90%;
  max-width: 400px;
  text-align: center;
  box-shadow: 0 0 10px rgba(0,0,0,0.25);
}

#customModalContent p {
  font-size: 1.1rem;
  margin-bottom: 1.5rem;
  color: #333;
}

.modal-btn {
  padding: 0.5rem 1rem;
  margin: 0 0.5rem;
  font-weight: 600;
  font-size: 1rem;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  min-width: 100px;
  transition: background-color 0.3s ease;
}

#btnCloseModal {
  background-color: #888;
  color: white;
}

#btnCloseModal:hover {
  background-color: #555;
}

#btnGoLogin {
  background-color: #4CAF50;
  color: white;
}

#btnGoLogin:hover {
  background-color: #45a049;
}

#btnGoCart {
  background-color: #2196F3;
  color: white;
}

#btnGoCart:hover {
  background-color: #0b7dda;
}

#btnContinueShopping {
  background-color: #777;
  color: white;
}

#btnContinueShopping:hover {
  background-color: #555;
}
</style>
</head>
<body>

<main>
  <div class="container">

    <h2>Catalog</h2>

    <?php if ($search !== ''): ?>
      <p>Search results for: <strong><?= htmlspecialchars($search) ?></strong></p>
    <?php endif; ?>

    <div class="products-container">
      <?php while ($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="product">
          <?php 
          $imgFile = $product['image'];
          if ($imgFile && file_exists('images/' . $imgFile)): 
          ?>
            <img src="images/<?= htmlspecialchars($imgFile) . '?v=' . filemtime('images/' . $imgFile); ?>" 
                 alt="<?= htmlspecialchars($product['product_name']); ?>" />
          <?php else: ?>
            <p><em>No image available.</em></p>
          <?php endif; ?>

          <h3><?= htmlspecialchars($product['product_name']); ?></h3>
          <p><?= htmlspecialchars($product['product_desc']); ?></p>
          <p><strong>Price:</strong> $<?= number_format($product['price'], 2, '.', ','); ?></p>

          <label for="qty-<?= $product['product_id'] ?>">Qty:</label>
          <input type="number" 
                 id="qty-<?= $product['product_id'] ?>" 
                 min="1" 
                 max="<?= (int)$product['quantity']; ?>" 
                 value="1"
                 data-max="<?= (int)$product['quantity']; ?>" />

          <button onclick="addToCart(<?= (int)$product['product_id']; ?>)">Add to Cart</button>
        </div>
      <?php endwhile; ?>
    </div>

  </div>
</main>

<!-- Modal -->
<div id="customModal" role="dialog" aria-modal="true" aria-labelledby="modalMessage">
  <div id="customModalContent">
    <p id="modalMessage"></p>
    <button id="btnGoCart" class="modal-btn" style="display:none;">Go to Cart</button>
    <button id="btnContinueShopping" class="modal-btn" style="display:none;">Continue Shopping</button>
    <button id="btnGoLogin" class="modal-btn" style="display:none;">Login</button>
  </div>
</div>

<script>
const isLoggedIn = <?= (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) ? 'true' : 'false'; ?>;

const modal = document.getElementById('customModal');
const modalMessage = document.getElementById('modalMessage');
const btnGoCart = document.getElementById('btnGoCart');
const btnContinueShopping = document.getElementById('btnContinueShopping');
const btnGoLogin = document.getElementById('btnGoLogin');

btnGoCart.addEventListener('click', () => {
  modal.style.display = 'none';
  window.location.href = '/LPA_eComms/cart.php';
});

btnContinueShopping.addEventListener('click', () => {
  modal.style.display = 'none';
});

btnGoLogin.addEventListener('click', () => {
  modal.style.display = 'none';
  window.location.href = '/LPA_eComms/login.php';
});

function addToCart(productId) {
  if (!isLoggedIn) {
    modalMessage.textContent = 'Please login to add products to your cart.';
    btnGoLogin.style.display = 'inline-block';
    btnGoCart.style.display = 'none';
    btnContinueShopping.style.display = 'none';
    modal.style.display = 'block';
    return;
  }

  const qtyInput = document.getElementById('qty-' + productId);
  let quantity = parseInt(qtyInput.value);
  const maxQuantity = parseInt(qtyInput.dataset.max);

  if (isNaN(quantity) || quantity < 1) {
    quantity = 1;
  }

  if (quantity > maxQuantity) {
    modalMessage.textContent = `Only ${maxQuantity} available in stock.`;
    btnGoLogin.style.display = 'none';
    btnGoCart.style.display = 'none';
    btnContinueShopping.style.display = 'inline-block';
    modal.style.display = 'block';
    return;
  }

  fetch('add_to_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ product_id: productId, quantity: quantity })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      modalMessage.textContent = `Added ${quantity} item(s) to your cart!`;
      btnGoLogin.style.display = 'none';
      btnGoCart.style.display = 'inline-block';
      btnContinueShopping.style.display = 'inline-block';
      modal.style.display = 'block';
    } else {
      modalMessage.textContent = data.message || 'Error adding to cart.';
      btnGoLogin.style.display = 'none';
      btnGoCart.style.display = 'none';
      btnContinueShopping.style.display = 'inline-block';
      modal.style.display = 'block';
    }
  })
  .catch(() => {
    modalMessage.textContent = 'Network error. Please try again.';
    btnGoLogin.style.display = 'none';
    btnGoCart.style.display = 'none';
    btnContinueShopping.style.display = 'inline-block';
    modal.style.display = 'block';
  });
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>
