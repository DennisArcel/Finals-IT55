<?php
require_once 'auth_functions.php';
require_admin(); // Require admin/seller access

$conn = getDB();

// Get dashboard statistics
$total_orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = $conn->query($total_orders_query)->fetch_assoc()['total'];

$pending_orders_query = "SELECT COUNT(*) as total FROM orders WHERE status = 'Pending'";
$pending_orders = $conn->query($pending_orders_query)->fetch_assoc()['total'];

$total_revenue_query = "SELECT SUM(final_amount) as total FROM orders WHERE status = 'Delivered'";
$total_revenue = $conn->query($total_revenue_query)->fetch_assoc()['total'] ?? 0;

$total_products_query = "SELECT COUNT(*) as total FROM products";
$total_products = $conn->query($total_products_query)->fetch_assoc()['total'];

// Get recent orders
$recent_orders_query = "SELECT o.*, u.name as customer_name 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5";
$recent_orders = $conn->query($recent_orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

<style>
:root {
  --blue: #0038A8;
  --red: #CE1126;
  --yellow: #FCD116;
  --white: #FFFFFF;
}

html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  font-family: 'Inter', sans-serif;
  background-color: #f7f7f7;
}

body {
  display: flex;
  flex-direction: column;
}

.navbar {
  background: linear-gradient(90deg, var(--blue), var(--red));
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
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
.nav-link { color: var(--white) !important; font-weight: 600; margin-left: 15px; transition: 0.3s; }
.nav-link:hover { color: var(--yellow) !important; }

.sidebar {
  height: calc(100vh - 56px);
  background-color: var(--blue);
  padding-top: 20px;
  position: fixed;
  width: 220px;
  top: 56px;
}
.sidebar a {
  color: var(--white);
  display: block;
  padding: 15px 20px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.sidebar a:hover, .sidebar a.active { background-color: var(--red); color: var(--yellow); }

.main-content {
  margin-left: 240px;
  padding: 30px;
  padding-top: 60px;
  flex: 1 0 auto;
}

footer {
  background-color: var(--blue);
  color: var(--white);
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  flex-shrink: 0;
}

.stat-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: 0.3s;
}
.stat-card:hover {
  transform: translateY(-5px);
}
.stat-value {
  font-size: 2.5rem;
  font-weight: bold;
  color: var(--blue);
}
.stat-label {
  color: #666;
  font-size: 1.1rem;
}

.table-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  margin-top: 30px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="admin_dashboard.php">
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
      SukiKart Admin
    </a>

    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link me-2" href="browse.php">View Store</a>
        </li>
        <li class="nav-item dropdown">
          <a class="btn btn-light dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown">
            👤 <?php echo htmlspecialchars($_SESSION['name']); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="account.php">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="d-flex">
  <div class="sidebar">
    <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
    <a href="manage_products.php">📦 Manage Products</a>
    <a href="customer_orders.php">🛒 Customer Orders</a>
    <a href="sales_reports.php">📈 Sales Reports</a>
    <a href="promotions.php">🎉 Promotions</a>
  </div>

  <div class="main-content">
    <h2 class="text-primary fw-bold mb-4">📊 Dashboard Overview</h2>
    
    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="stat-card">
          <div class="stat-value"><?php echo $total_orders; ?></div>
          <div class="stat-label">Total Orders</div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="stat-card">
          <div class="stat-value"><?php echo $pending_orders; ?></div>
          <div class="stat-label">Pending Orders</div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="stat-card">
          <div class="stat-value">₱<?php echo number_format($total_revenue, 0); ?></div>
          <div class="stat-label">Total Revenue</div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="stat-card">
          <div class="stat-value"><?php echo $total_products; ?></div>
          <div class="stat-label">Total Products</div>
        </div>
      </div>
    </div>

    <div class="table-card">
      <h4 class="mb-3">Recent Orders</h4>
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Customer</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($order = $recent_orders->fetch_assoc()): ?>
            <tr>
              <td>#<?php echo $order['id']; ?></td>
              <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
              <td>₱<?php echo number_format($order['final_amount'], 2); ?></td>
              <td>
                <span class="badge bg-<?php 
                  echo $order['status'] == 'Delivered' ? 'success' : 
                      ($order['status'] == 'Shipping' ? 'primary' : 
                      ($order['status'] == 'Cancelled' ? 'secondary' : 'warning')); 
                ?>">
                  <?php echo $order['status']; ?>
                </span>
              </td>
              <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<footer>
  © 2025 SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>