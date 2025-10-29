<?php
require_once 'auth_functions.php';
require_login();

$conn = getDB();
$user_id = $_SESSION['user_id'];

// Get user wallet balance
$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$wallet_result = $conn->query($wallet_query);
$wallet_balance = $wallet_result->fetch_assoc()['wallet_balance'] ?? 0;

// Handle order cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_id = intval($_POST['order_id']);
    $conn->query("UPDATE orders SET status = 'Cancelled' WHERE id = $order_id AND user_id = $user_id AND status = 'Pending'");
    $_SESSION['success'] = 'Order cancelled successfully!';
    header('Location: orders.php');
    exit();
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $order_id = intval($_POST['order_id']);
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);
    
    // Check if order is delivered and belongs to user
    $check = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id AND status = 'Delivered'");
    if ($check->num_rows > 0) {
        $insert_review = "INSERT INTO reviews (product_id, user_id, order_id, rating, comment) 
                         VALUES ($product_id, $user_id, $order_id, $rating, '$comment')
                         ON DUPLICATE KEY UPDATE rating = $rating, comment = '$comment'";
        $conn->query($insert_review);
        $_SESSION['success'] = 'Review submitted successfully!';
    }
    header('Location: orders.php');
    exit();
}

// Fetch orders
$orders_query = "SELECT o.*, 
    GROUP_CONCAT(oi.product_name SEPARATOR ', ') as products,
    GROUP_CONCAT(CONCAT(oi.product_id, ':', oi.quantity) SEPARATOR '|') as product_details
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.user_id = $user_id
    GROUP BY o.id
    ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | My Orders</title>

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
.sun-icon {
  width: 40px;
  height: 40px;
}
.nav-link {
  color: var(--white) !important;
  font-weight: 600;
  margin-left: 15px;
  transition: 0.3s;
}
.nav-link:hover {
  color: var(--yellow) !important;
}

footer {
  background-color: var(--blue);
  color: var(--white);
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  margin-top: auto;
}

.order-card {
  background-color: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 20px;
  margin-bottom: 20px;
  transition: 0.3s;
}
.order-card:hover {
  transform: scale(1.01);
}
.status {
  padding: 5px 12px;
  border-radius: 8px;
  color: white;
  font-weight: 600;
  font-size: 0.9rem;
}
.status-pending { background-color: var(--red); }
.status-shipping { background-color: var(--blue); }
.status-delivered { background-color: #28a745; }
.status-cancelled { background-color: #6c757d; }

.star-rating-input {
  display: flex;
  gap: 5px;
  font-size: 2rem;
  cursor: pointer;
}
.star-input {
  color: #ddd;
  transition: color 0.2s;
}
.star-input:hover,
.star-input.active {
  color: var(--yellow);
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
            <li><a class="dropdown-item active" href="orders.php">My Orders</a></li>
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

  <h2 class="fw-bold mb-4 text-center text-primary">📦 Order History</h2>

  <?php if ($orders_result->num_rows == 0): ?>
  <div class="order-card text-center py-5">
    <h4>No orders yet</h4>
    <p class="text-muted">Start shopping to see your orders here!</p>
    <a href="browse.php" class="btn btn-primary mt-3">Browse Products</a>
  </div>
  <?php else: ?>

  <?php while ($order = $orders_result->fetch_assoc()): 
    $status_class = 'status-' . strtolower($order['status']);
  ?>
  <div class="order-card">
    <div class="row">
      <div class="col-md-8">
        <h5 class="fw-bold mb-1">Order #<?php echo $order['id']; ?></h5>
        <p class="mb-1 text-muted"><?php echo htmlspecialchars($order['products']); ?></p>
        <p class="mb-1 fw-bold">Total: ₱<?php echo number_format($order['final_amount'], 2); ?></p>
        <p class="small text-secondary">Ordered on: <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
        <?php if ($order['shipping_address']): ?>
        <p class="small text-muted">📍 <?php echo htmlspecialchars($order['shipping_address']); ?></p>
        <?php endif; ?>
      </div>
      <div class="col-md-4 text-end">
        <span class="status <?php echo $status_class; ?>"><?php echo $order['status']; ?></span>
        <p class="small text-muted mt-2">
          <?php if ($order['status'] == 'Delivered'): ?>
            Delivered: <?php echo date('M d, Y', strtotime($order['updated_at'])); ?>
          <?php elseif ($order['status'] == 'Shipping'): ?>
            Expected: <?php echo date('M d, Y', strtotime('+3 days', strtotime($order['created_at']))); ?>
          <?php elseif ($order['status'] == 'Cancelled'): ?>
            Cancelled: <?php echo date('M d, Y', strtotime($order['updated_at'])); ?>
          <?php else: ?>
            Waiting for seller confirmation
          <?php endif; ?>
        </p>
        
        <div class="mt-3">
          <?php if ($order['status'] == 'Pending'): ?>
          <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
            <button type="submit" name="cancel_order" class="btn btn-sm btn-outline-danger">Cancel Order</button>
          </form>
          <?php endif; ?>
          
          <?php if ($order['status'] == 'Delivered'): ?>
          <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $order['id']; ?>">
            ⭐ Write Review
          </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Review Modal -->
  <?php if ($order['status'] == 'Delivered'): 
    // Get order items for review
    $order_items_query = "SELECT oi.*, 
        CASE WHEN r.id IS NOT NULL THEN 1 ELSE 0 END as has_review,
        r.rating as existing_rating,
        r.comment as existing_comment
        FROM order_items oi
        LEFT JOIN reviews r ON oi.product_id = r.product_id AND r.order_id = oi.order_id
        WHERE oi.order_id = " . $order['id'];
    $order_items_result = $conn->query($order_items_query);
  ?>
  <div class="modal fade" id="reviewModal<?php echo $order['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(90deg, var(--blue), var(--red)); color: white;">
          <h5 class="modal-title">⭐ Write a Review</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php while ($item = $order_items_result->fetch_assoc()): ?>
          <div class="mb-4 pb-4 border-bottom">
            <h6 class="fw-bold"><?php echo htmlspecialchars($item['product_name']); ?></h6>
            <?php if ($item['has_review']): ?>
            <div class="alert alert-info">
              <small>You already reviewed this product!</small>
              <div class="mt-2">
                <strong>Your Rating: </strong>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <span style="color: <?php echo $i <= $item['existing_rating'] ? 'var(--yellow)' : '#ddd'; ?>">★</span>
                <?php endfor; ?>
              </div>
              <div class="mt-1">
                <strong>Your Review: </strong><?php echo htmlspecialchars($item['existing_comment']); ?>
              </div>
            </div>
            <?php else: ?>
            <form method="POST">
              <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
              <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
              <input type="hidden" name="rating" id="rating<?php echo $item['product_id']; ?>" value="5">
              
              <div class="mb-3">
                <label class="form-label">Rating</label>
                <div class="star-rating-input" id="stars<?php echo $item['product_id']; ?>">
                  <span class="star-input active" data-rating="1" onclick="setRating(<?php echo $item['product_id']; ?>, 1)">★</span>
                  <span class="star-input active" data-rating="2" onclick="setRating(<?php echo $item['product_id']; ?>, 2)">★</span>
                  <span class="star-input active" data-rating="3" onclick="setRating(<?php echo $item['product_id']; ?>, 3)">★</span>
                  <span class="star-input active" data-rating="4" onclick="setRating(<?php echo $item['product_id']; ?>, 4)">★</span>
                  <span class="star-input active" data-rating="5" onclick="setRating(<?php echo $item['product_id']; ?>, 5)">★</span>
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Your Review</label>
                <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience with this product..." required></textarea>
              </div>
              
              <button type="submit" name="submit_review" class="btn btn-primary">Submit Review</button>
            </form>
            <?php endif; ?>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php endwhile; ?>
  <?php endif; ?>
</div>

<footer>
  © <?php echo date("Y"); ?> SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function setRating(productId, rating) {
  document.getElementById('rating' + productId).value = rating;
  const stars = document.querySelectorAll('#stars' + productId + ' .star-input');
  stars.forEach((star, index) => {
    if (index < rating) {
      star.classList.add('active');
    } else {
      star.classList.remove('active');
    }
  });
}
</script>

</body>
</html>

<?php $conn->close(); ?>