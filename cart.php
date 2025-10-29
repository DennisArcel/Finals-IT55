<?php
require_once 'auth_functions.php';
require_login();

$conn = getDB();
$user_id = $_SESSION['user_id'];

// Get user wallet balance
$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$wallet_result = $conn->query($wallet_query);
$wallet_balance = $wallet_result->fetch_assoc()['wallet_balance'] ?? 0;

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $cart_id => $quantity) {
            $cart_id = intval($cart_id);
            $quantity = intval($quantity);
            if ($quantity > 0) {
                $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");
            }
        }
        $_SESSION['success'] = 'Cart updated!';
    }
    
    if (isset($_POST['remove_item'])) {
        $cart_id = intval($_POST['cart_id']);
        $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        $_SESSION['success'] = 'Item removed from cart!';
    }
    
    if (isset($_POST['checkout'])) {
        header('Location: checkout.php');
        exit();
    }
    
    header('Location: cart.php');
    exit();
}

// Fetch cart items
$cart_query = "SELECT c.*, p.name, p.price, p.discount, p.image_url, p.stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Shopping Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

<style>
:root {
  --blue: #0038A8;
  --red: #CE1126;
  --yellow: #FCD116;
  --white: #FFFFFF;
}
body {
  background-color: #f7f7f7;
  font-family: 'Inter', sans-serif;
  color: #333;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.navbar {
  background: linear-gradient(90deg, var(--blue), var(--red));
}
.navbar-brand {
  font-family: 'Baloo 2', cursive;
  color: var(--yellow) !important;
  font-size: 1.8rem;
  display: flex;
  align-items: center;
  gap: 10px;
}
.sun-icon { width: 40px; height: 40px; }
.nav-link { color: var(--white) !important; font-weight: 600; }
footer {
  background-color: var(--blue);
  color: var(--white);
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  margin-top: auto;
}

.cart-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 20px;
  margin-bottom: 20px;
}
.cart-item {
  display: flex;
  gap: 20px;
  padding: 20px 0;
  border-bottom: 1px solid #eee;
}
.cart-item:last-child {
  border-bottom: none;
}
.cart-item-image {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 10px;
}
.cart-item-details {
  flex: 1;
}
.cart-item-title {
  font-family: 'Baloo 2', cursive;
  color: var(--blue);
  font-size: 1.3rem;
  margin-bottom: 5px;
}
.cart-item-price {
  font-size: 1.3rem;
  font-weight: bold;
  color: var(--red);
}
.quantity-input {
  width: 80px;
  text-align: center;
}
.cart-summary {
  background: linear-gradient(135deg, var(--blue), var(--red));
  color: white;
  border-radius: 15px;
  padding: 30px;
  position: sticky;
  top: 20px;
}
.empty-cart {
  text-align: center;
  padding: 60px 20px;
}
.empty-cart img {
  width: 200px;
  margin-bottom: 20px;
  opacity: 0.5;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="browse.php">
      <svg class="sun-icon" viewBox="0 0 64 64" fill="none">
        <circle cx="32" cy="32" r="12" fill="#FCD116"/>
        <g stroke="#FCD116" stroke-width="3" stroke-linecap="round">
          <line x1="32" y1="2" x2="32" y2="14"/>
          <line x1="32" y1="50" x2="32" y2="62"/>
          <line x1="2" y1="32" x2="14" y2="32"/>
          <line x1="50" y1="32" x2="62" y2="32"/>
          <line x1="12" y1="12" x2="20" y2="20"/>
          <line x1="44" y1="44" x2="52" y2="52"/>
          <line x1="12" y1="52" x2="20" y2="44"/>
          <line x1="44" y1="20" x2="52" y2="12"/>
        </g>
      </svg>
      SukiKart
    </a>

    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="browse.php">🏠 Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php">🛒 Cart</a>
        </li>
        <li class="nav-item dropdown">
          <a class="btn btn-light dropdown-toggle fw-bold ms-2" href="#" role="button" data-bs-toggle="dropdown">
            👤 <?php echo htmlspecialchars($_SESSION['name']); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="account.php">Profile</a></li>
            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <h2 class="mb-4" style="font-family: 'Baloo 2', cursive; color: var(--blue);">🛒 Shopping Cart</h2>
  
  <?php if ($cart_result->num_rows == 0): ?>
  <div class="cart-card empty-cart">
    <h3>Your cart is empty</h3>
    <p class="text-muted">Start adding some amazing Filipino products!</p>
    <a href="browse.php" class="btn btn-primary btn-lg mt-3">Browse Products</a>
  </div>
  <?php else: ?>
  
  <form method="POST">
    <div class="row">
      <div class="col-lg-8">
        <div class="cart-card">
          <?php 
          $total = 0;
          while ($item = $cart_result->fetch_assoc()): 
            $final_price = $item['price'] * (1 - $item['discount'] / 100);
            $subtotal = $final_price * $item['quantity'];
            $total += $subtotal;
          ?>
          <div class="cart-item">
            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
            <div class="cart-item-details">
              <h5 class="cart-item-title"><?php echo htmlspecialchars($item['name']); ?></h5>
              <p class="cart-item-price">₱<?php echo number_format($final_price, 2); ?></p>
              <?php if ($item['discount'] > 0): ?>
              <small class="text-success">You save <?php echo $item['discount']; ?>%!</small>
              <?php endif; ?>
              <div class="mt-3 d-flex gap-3 align-items-center">
                <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" class="form-control quantity-input">
                <button type="submit" name="remove_item" value="<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="this.form.cart_id.value=<?php echo $item['id']; ?>">Remove</button>
              </div>
              <small class="text-muted">Stock: <?php echo $item['stock']; ?> available</small>
            </div>
            <div class="text-end">
              <strong>₱<?php echo number_format($subtotal, 2); ?></strong>
            </div>
          </div>
          <input type="hidden" name="cart_id">
          <?php endwhile; ?>
          
          <div class="mt-4">
            <button type="submit" name="update_cart" class="btn btn-outline-primary">Update Cart</button>
            <a href="browse.php" class="btn btn-outline-secondary">Continue Shopping</a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="cart-summary">
          <h4 class="mb-4">Order Summary</h4>
          <div class="d-flex justify-content-between mb-3">
            <span>Subtotal:</span>
            <strong>₱<?php echo number_format($total, 2); ?></strong>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span>Shipping:</span>
            <strong>Free</strong>
          </div>
          <hr style="border-color: rgba(255,255,255,0.3);">
          <div class="d-flex justify-content-between mb-4">
            <h5>Total:</h5>
            <h4>₱<?php echo number_format($total, 2); ?></h4>
          </div>
          <button type="submit" name="checkout" class="btn btn-light btn-lg w-100 fw-bold">Proceed to Checkout</button>
        </div>
      </div>
    </div>
  </form>
  
  <?php endif; ?>
</div>

<footer>
  © 2025 SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>