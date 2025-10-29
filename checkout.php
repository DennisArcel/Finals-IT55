<?php
require_once 'auth_functions.php';
require_login();

$conn = getDB();
$user_id = $_SESSION['user_id'];

// Get user wallet balance
$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$wallet_result = $conn->query($wallet_query);
$wallet_balance = $wallet_result->fetch_assoc()['wallet_balance'] ?? 0;

// Fetch cart items
$cart_query = "SELECT c.*, p.name, p.price, p.discount, p.stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_query);

if ($cart_result->num_rows == 0) {
    header('Location: cart.php');
    exit();
}

// Calculate total
$total = 0;
$items = [];
while ($item = $cart_result->fetch_assoc()) {
    $final_price = $item['price'] * (1 - $item['discount'] / 100);
    $subtotal = $final_price * $item['quantity'];
    $total += $subtotal;
    $items[] = $item;
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $address = $conn->real_escape_string($_POST['address']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $paid_with_wallet = 0;
    
    // Check if paying with wallet
    if ($payment_method === 'Wallet') {
        if ($wallet_balance < $total) {
            $_SESSION['error'] = 'Insufficient wallet balance! You have ₱' . number_format($wallet_balance, 2) . ' but need ₱' . number_format($total, 2);
            header('Location: checkout.php');
            exit();
        }
        $paid_with_wallet = 1;
    }
    
    // Check stock availability
    $stock_error = false;
    foreach ($items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $_SESSION['error'] = 'Insufficient stock for ' . $item['name'] . '! Only ' . $item['stock'] . ' available.';
            $stock_error = true;
            break;
        }
    }
    
    if ($stock_error) {
        header('Location: checkout.php');
        exit();
    }
    
    // Create order
    $insert_order = "INSERT INTO orders (user_id, total_amount, final_amount, status, shipping_address, payment_method, paid_with_wallet) 
                     VALUES ($user_id, $total, $total, 'Pending', '$address', '$payment_method', $paid_with_wallet)";
    
    if ($conn->query($insert_order)) {
        $order_id = $conn->insert_id;
        
        // Deduct from wallet if paid with wallet
        if ($paid_with_wallet) {
            $new_balance = $wallet_balance - $total;
            $conn->query("UPDATE users SET wallet_balance = $new_balance WHERE id = $user_id");
        }
        
        // Insert order items and reduce stock
        foreach ($items as $item) {
            $product_id = $item['product_id'];
            $product_name = $conn->real_escape_string($item['name']);
            $quantity = $item['quantity'];
            $price = $item['price'] * (1 - $item['discount'] / 100);
            
            // Insert order item
            $insert_item = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                           VALUES ($order_id, $product_id, '$product_name', $quantity, $price)";
            $conn->query($insert_item);
            
            // REDUCE PRODUCT STOCK
            $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
        }
        
        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id = $user_id");
        
        $_SESSION['success'] = 'Order placed successfully!' . ($paid_with_wallet ? ' Paid with wallet: ₱' . number_format($total, 2) : '');
        header('Location: orders.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Checkout</title>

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

.checkout-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 30px;
  margin-bottom: 20px;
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
          <span class="nav-link" style="background: rgba(255,255,255,0.2); border-radius: 20px; padding: 8px 15px;">
            💰 ₱<?php echo number_format($wallet_balance, 2); ?>
          </span>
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
            <li><a class="dropdown-item" href="wallet.php">💰 My Wallet</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
  <?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <h2 class="mb-4" style="font-family: 'Baloo 2', cursive; color: var(--blue);">📦 Checkout</h2>
  
  <form method="POST">
    <div class="row">
      <div class="col-lg-8">
        <div class="checkout-card">
          <h4 class="mb-4">Shipping Information</h4>
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Shipping Address *</label>
            <textarea name="address" class="form-control" rows="3" placeholder="Enter your complete delivery address" required></textarea>
          </div>
        </div>

        <div class="checkout-card">
          <h4 class="mb-4">Payment Method</h4>
          
          <!-- Wallet Payment Option -->
          <div class="alert alert-info mb-3">
            <strong>💰 Your Wallet Balance: ₱<?php echo number_format($wallet_balance, 2); ?></strong>
            <br>
            <?php if ($wallet_balance >= $total): ?>
              <small class="text-success">✅ You have enough balance to pay with wallet!</small>
            <?php else: ?>
              <small class="text-danger">❌ Insufficient balance. Need ₱<?php echo number_format($total - $wallet_balance, 2); ?> more.</small>
            <?php endif; ?>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="payment_method" id="wallet" value="Wallet" 
              <?php echo $wallet_balance >= $total ? '' : 'disabled'; ?>>
            <label class="form-check-label" for="wallet">
              <strong>💰 Pay with Wallet</strong>
              <?php if ($wallet_balance < $total): ?>
                <span class="text-danger">(Insufficient Balance)</span>
              <?php endif; ?>
            </label>
          </div>
          
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="Cash on Delivery" 
              <?php echo $wallet_balance >= $total ? '' : 'checked'; ?>>
            <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
          </div>
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="payment_method" id="gcash" value="GCash">
            <label class="form-check-label" for="gcash">GCash</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_method" id="maya" value="Maya">
            <label class="form-check-label" for="maya">Maya</label>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="checkout-card" style="position: sticky; top: 20px;">
          <h4 class="mb-4">Order Summary</h4>
          <?php foreach ($items as $item): 
            $final_price = $item['price'] * (1 - $item['discount'] / 100);
            $subtotal = $final_price * $item['quantity'];
          ?>
          <div class="d-flex justify-content-between mb-2">
            <small><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></small>
            <small>₱<?php echo number_format($subtotal, 2); ?></small>
          </div>
          <?php endforeach; ?>
          <hr>
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal:</span>
            <strong>₱<?php echo number_format($total, 2); ?></strong>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span>Shipping:</span>
            <strong class="text-success">Free</strong>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-4">
            <h5>Total:</h5>
            <h4 style="color: var(--red);">₱<?php echo number_format($total, 2); ?></h4>
          </div>
          <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">Place Order</button>
        </div>
      </div>
    </div>
  </form>
</div>

<footer>
  © 2025 SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>