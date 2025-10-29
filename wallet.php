<?php
require_once 'auth_functions.php';
require_login();

$conn = getDB();
$user_id = $_SESSION['user_id'];

// Get wallet balance
$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$wallet_result = $conn->query($wallet_query);
$wallet_balance = $wallet_result->fetch_assoc()['wallet_balance'] ?? 0;

// Handle add money
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_money'])) {
    $amount = floatval($_POST['amount']);
    if ($amount > 0 && $amount <= 10000) {
        $new_balance = $wallet_balance + $amount;
        $conn->query("UPDATE users SET wallet_balance = $new_balance WHERE id = $user_id");
        $_SESSION['success'] = 'Added ₱' . number_format($amount, 2) . ' to your wallet!';
        header('Location: wallet.php');
        exit();
    } else {
        $_SESSION['error'] = 'Invalid amount! Must be between ₱1 and ₱10,000';
    }
}

// Get transaction history from orders
$transactions_query = "SELECT id, final_amount, payment_method, paid_with_wallet, status, created_at 
    FROM orders 
    WHERE user_id = $user_id AND paid_with_wallet = 1
    ORDER BY created_at DESC 
    LIMIT 10";
$transactions_result = $conn->query($transactions_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | My Wallet</title>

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

.wallet-card {
  background: linear-gradient(135deg, var(--blue), var(--red));
  border-radius: 20px;
  padding: 40px;
  color: white;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  margin-bottom: 30px;
}
.wallet-balance {
  font-size: 3rem;
  font-weight: bold;
  margin: 20px 0;
}
.add-money-card {
  background: white;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}
.quick-amount {
  display: inline-block;
  padding: 10px 20px;
  margin: 5px;
  border: 2px solid var(--blue);
  border-radius: 10px;
  cursor: pointer;
  transition: 0.3s;
}
.quick-amount:hover {
  background: var(--blue);
  color: white;
}
.transaction-card {
  background: white;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
            <li><a class="dropdown-item active" href="wallet.php">💰 My Wallet</a></li>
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

  <?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- Wallet Card -->
  <div class="wallet-card text-center">
    <h3>💰 My Wallet</h3>
    <div class="wallet-balance">₱<?php echo number_format($wallet_balance, 2); ?></div>
    <p class="mb-0">Available Balance</p>
  </div>

  <div class="row">
    <div class="col-md-6">
      <!-- Add Money Card -->
      <div class="add-money-card">
        <h4 class="mb-4">Add Money to Wallet</h4>
        <p class="text-muted mb-3">Quick add amounts (Simulated payment):</p>
        
        <div class="mb-4">
          <span class="quick-amount" onclick="setAmount(100)">+ ₱100</span>
          <span class="quick-amount" onclick="setAmount(500)">+ ₱500</span>
          <span class="quick-amount" onclick="setAmount(1000)">+ ₱1,000</span>
          <span class="quick-amount" onclick="setAmount(2000)">+ ₱2,000</span>
          <span class="quick-amount" onclick="setAmount(5000)">+ ₱5,000</span>
        </div>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Enter Amount</label>
            <input type="number" name="amount" id="amountInput" class="form-control" min="1" max="10000" step="0.01" required>
            <small class="text-muted">Max: ₱10,000 per transaction</small>
          </div>
          <button type="submit" name="add_money" class="btn btn-primary btn-lg w-100">
            💰 Add Money (Simulated)
          </button>
        </form>

        <div class="alert alert-info mt-3 mb-0">
          <small>ℹ️ This is simulated money for demo purposes. No real payment is processed.</small>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <!-- Transaction History -->
      <div class="transaction-card">
        <h4 class="mb-4">Recent Transactions</h4>
        <?php if ($transactions_result->num_rows > 0): ?>
        <div class="list-group">
          <?php while ($trans = $transactions_result->fetch_assoc()): ?>
          <div class="list-group-item">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <strong>Order #<?php echo $trans['id']; ?></strong>
                <br>
                <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($trans['created_at'])); ?></small>
              </div>
              <div class="text-end">
                <span class="text-danger fw-bold">- ₱<?php echo number_format($trans['final_amount'], 2); ?></span>
                <br>
                <small class="badge bg-<?php echo $trans['status'] == 'Delivered' ? 'success' : 'primary'; ?>">
                  <?php echo $trans['status']; ?>
                </small>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
        <?php else: ?>
        <p class="text-muted text-center py-4">No wallet transactions yet</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<footer>
  © 2025 SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function setAmount(amount) {
  document.getElementById('amountInput').value = amount;
}
</script>

</body>
</html>

<?php $conn->close(); ?>