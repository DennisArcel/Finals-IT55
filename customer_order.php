<?php
require_once 'auth_functions.php';
require_admin();

$conn = getDB();

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    $_SESSION['success'] = 'Order status updated!';
    header('Location: customer_orders.php');
    exit();
}

// Fetch all orders
$orders_query = "SELECT o.*, u.name as customer_name, u.email,
    GROUP_CONCAT(oi.product_name SEPARATOR ', ') as products
    FROM orders o
    JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Customer Orders</title>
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
  min-height: 100vh;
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

.card-custom {
  background-color: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 20px;
  margin-bottom: 20px;
}

table th, table td { vertical-align: middle; }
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

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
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
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="manage_products.php">📦 Manage Products</a>
    <a href="customer_orders.php" class="active">🛒 Customer Orders</a>
    <a href="sales_reports.php">📈 Sales Reports</a>
    <a href="promotions.php">🎉 Promotions</a>
  </div>

  <div class="main-content">
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <h2 class="text-primary fw-bold mb-4">🛒 Customer Orders</h2>

    <div class="card-custom">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Customer</th>
              <th>Products</th>
              <th>Total (₱)</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($order = $orders_result->fetch_assoc()): ?>
            <tr>
              <td>#<?php echo $order['id']; ?></td>
              <td>
                <?php echo htmlspecialchars($order['customer_name']); ?><br>
                <small class="text-muted"><?php echo htmlspecialchars($order['email']); ?></small>
              </td>
              <td><?php echo htmlspecialchars($order['products']); ?></td>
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
              <td>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>">
                  Update
                </button>
              </td>
            </tr>

            <!-- Update Modal -->
            <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Update Order #<?php echo $order['id']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <form method="POST">
                      <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                      
                      <div class="mb-3">
                        <label class="form-label fw-bold">Customer:</label>
                        <p><?php echo htmlspecialchars($order['customer_name']); ?></p>
                      </div>
                      
                      <div class="mb-3">
                        <label class="form-label fw-bold">Products:</label>
                        <p><?php echo htmlspecialchars($order['products']); ?></p>
                      </div>
                      
                      <div class="mb-3">
                        <label class="form-label fw-bold">Shipping Address:</label>
                        <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                      </div>
                      
                      <div class="mb-3">
                        <label class="form-label fw-bold">Update Status:</label>
                        <select class="form-select" name="status" required>
                          <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                          <option value="Shipping" <?php echo $order['status'] == 'Shipping' ? 'selected' : ''; ?>>Shipping</option>
                          <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                          <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                      </div>
                      
                      <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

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