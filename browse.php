<?php
require_once 'auth_functions.php';
require_login();

$conn = getDB();
$user_id = $_SESSION['user_id'];

// Get user wallet balance
$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$wallet_result = $conn->query($wallet_query);
$wallet_balance = $wallet_result->fetch_assoc()['wallet_balance'] ?? 0;

// Fetch categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

// Fetch products with reviews
$selected_category = isset($_GET['category']) ? intval($_GET['category']) : 0;
$products_query = "SELECT p.*, c.name as category_name,
    COALESCE(AVG(r.rating), 0) as avg_rating,
    COUNT(DISTINCT r.id) as review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN reviews r ON p.id = r.product_id";

if ($selected_category > 0) {
    $products_query .= " WHERE p.category_id = $selected_category";
}

$products_query .= " GROUP BY p.id ORDER BY p.created_at DESC";
$products_result = $conn->query($products_query);

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    // Check if already in cart
    $check_cart = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $cart_result = $conn->query($check_cart);
    
    if ($cart_result->num_rows > 0) {
        // Update quantity
        $update = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($update);
    } else {
        // Insert new
        $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        $conn->query($insert);
    }
    
    $_SESSION['success'] = 'Product added to cart!';
    header('Location: browse.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Browse Products</title>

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
.sun-icon {
  width: 40px;
  height: 40px;
}
.nav-link {
  color: var(--white) !important;
  font-weight: 600;
}
footer {
  background-color: var(--blue);
  color: var(--white);
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  margin-top: auto;
}

.product-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform 0.3s;
  height: 100%;
}
.product-card:hover {
  transform: translateY(-5px);
}
.product-image {
  width: 100%;
  height: 200px;
  object-fit: cover;
}
.product-body {
  padding: 20px;
}
.product-title {
  font-family: 'Baloo 2', cursive;
  color: var(--blue);
  font-size: 1.3rem;
  margin-bottom: 10px;
}
.product-price {
  font-size: 1.5rem;
  font-weight: bold;
  color: var(--red);
  margin-bottom: 15px;
}

.star-rating {
  display: inline-flex;
  gap: 3px;
  font-size: 1.2rem;
}
.star {
  color: #ddd;
}
.star.filled {
  color: var(--yellow);
}
.rating-summary {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 15px;
}
.rating-score {
  font-size: 1.8rem;
  font-weight: bold;
  color: var(--blue);
}
.rating-count {
  color: #666;
  font-size: 0.9rem;
}

.category-filter {
  background: white;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}

.cart-badge {
  position: relative;
}
.cart-badge .badge {
  position: absolute;
  top: -8px;
  right: -8px;
  background: var(--red);
}

.modal-product-image {
  width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: 15px;
  margin-bottom: 20px;
}

.discount-badge {
  position: absolute;
  top: 10px;
  right: 10px;
  background: var(--red);
  color: white;
  padding: 5px 10px;
  border-radius: 5px;
  font-weight: bold;
}

.alert {
  border-radius: 10px;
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
          <a class="nav-link cart-badge" href="cart.php">
            🛒 Cart
            <?php
            $cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
            $cart_count_result = $conn->query($cart_count_query);
            $cart_count = $cart_count_result->fetch_assoc()['total'] ?? 0;
            if ($cart_count > 0):
            ?>
            <span class="badge"><?php echo $cart_count; ?></span>
            <?php endif; ?>
          </a>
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
  <?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- Category Filter -->
  <div class="category-filter">
    <h5 class="mb-3">Browse by Category</h5>
    <div class="btn-group flex-wrap" role="group">
      <a href="browse.php" class="btn <?php echo $selected_category == 0 ? 'btn-primary' : 'btn-outline-primary'; ?>">All Products</a>
      <?php while ($cat = $categories_result->fetch_assoc()): ?>
      <a href="browse.php?category=<?php echo $cat['id']; ?>" class="btn <?php echo $selected_category == $cat['id'] ? 'btn-primary' : 'btn-outline-primary'; ?>">
        <?php echo htmlspecialchars($cat['name']); ?>
      </a>
      <?php endwhile; ?>
    </div>
  </div>

  <h2 class="mb-4" style="font-family: 'Baloo 2', cursive; color: var(--blue);">
    <?php 
    if ($selected_category > 0) {
      // Get category name for selected category
      $cat_name_query = "SELECT name FROM categories WHERE id = $selected_category";
      $cat_name_result = $conn->query($cat_name_query);
      if ($cat_name_result && $cat_name_result->num_rows > 0) {
        $cat_name = $cat_name_result->fetch_assoc()['name'];
        echo htmlspecialchars($cat_name);
      } else {
        echo "Products";
      }
    } else {
      echo "All Products";
    }
    ?>
  </h2>
  
  <div class="row">
    <?php while ($product = $products_result->fetch_assoc()): 
      $final_price = $product['price'] * (1 - $product['discount'] / 100);
    ?>
    <div class="col-md-4 mb-4">
      <div class="product-card">
        <div style="position: relative;">
          <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
          <?php if ($product['discount'] > 0): ?>
          <span class="discount-badge"><?php echo $product['discount']; ?>% OFF</span>
          <?php endif; ?>
        </div>
        <div class="product-body">
          <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
          <small class="text-muted d-block mb-2"><?php echo htmlspecialchars($product['category_name']); ?></small>
          <div class="rating-summary">
            <div class="star-rating">
              <?php 
              $avg_rating = round($product['avg_rating'] * 2) / 2;
              for ($i = 1; $i <= 5; $i++):
                if ($i <= floor($avg_rating)): ?>
                  <span class="star filled">★</span>
                <?php else: ?>
                  <span class="star">★</span>
                <?php endif;
              endfor; ?>
            </div>
            <span class="rating-score"><?php echo number_format($product['avg_rating'], 1); ?></span>
            <span class="rating-count">(<?php echo $product['review_count']; ?> reviews)</span>
          </div>
          <div class="product-price">
            <?php if ($product['discount'] > 0): ?>
              <small class="text-muted text-decoration-line-through d-block">₱<?php echo number_format($product['price'], 2); ?></small>
            <?php endif; ?>
            ₱<?php echo number_format($final_price, 2); ?>
          </div>
          <button class="btn btn-primary w-100" onclick='viewProduct(<?php echo json_encode($product); ?>)'>View Details</button>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(90deg, var(--blue), var(--red)); color: white;">
        <h5 class="modal-title" id="modalProductTitle" style="font-family: 'Baloo 2', cursive; font-size: 1.8rem;"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="">
          <div class="row">
            <div class="col-md-6">
              <img id="modalProductImage" src="" alt="Product" class="modal-product-image">
              <p id="modalProductDesc"></p>
              <p><strong>Origin:</strong> <span id="modalProductOrigin"></span></p>
              <p><strong>Stock:</strong> <span id="modalProductStock"></span></p>
            </div>
            <div class="col-md-6">
              <div class="rating-summary mb-3">
                <div class="star-rating" id="modalStarRating"></div>
                <span class="rating-score" id="modalRatingScore">0</span>
                <span class="rating-count" id="modalRatingCount">(0 reviews)</span>
              </div>
              <div class="product-price mb-3" id="modalPrice"></div>
              
              <input type="hidden" name="product_id" id="modalProductId">
              <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" value="1" min="1" max="10">
              </div>
              <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg w-100">🛒 Add to Cart</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<footer>
  © 2025 SukiKart – Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function viewProduct(product) {
  document.getElementById('modalProductTitle').textContent = product.name;
  document.getElementById('modalProductImage').src = product.image_url;
  document.getElementById('modalProductDesc').textContent = product.description || 'High quality product from ' + product.origin;
  document.getElementById('modalProductOrigin').textContent = product.origin;
  document.getElementById('modalProductStock').textContent = product.stock + ' available';
  document.getElementById('modalProductId').value = product.id;
  
  const finalPrice = product.price * (1 - product.discount / 100);
  let priceHTML = '';
  if (product.discount > 0) {
    priceHTML = `<small class="text-muted text-decoration-line-through d-block">₱${parseFloat(product.price).toFixed(2)}</small>`;
  }
  priceHTML += `₱${finalPrice.toFixed(2)}`;
  document.getElementById('modalPrice').innerHTML = priceHTML;
  
  document.getElementById('modalRatingScore').textContent = parseFloat(product.avg_rating).toFixed(1);
  document.getElementById('modalRatingCount').textContent = `(${product.review_count} reviews)`;
  
  const starContainer = document.getElementById('modalStarRating');
  starContainer.innerHTML = '';
  const rating = parseFloat(product.avg_rating);
  for (let i = 1; i <= 5; i++) {
    starContainer.innerHTML += i <= Math.floor(rating) ? '<span class="star filled">★</span>' : '<span class="star">★</span>';
  }
  
  const modal = new bootstrap.Modal(document.getElementById('productModal'));
  modal.show();
}
</script>

</body>
</html>

<?php $conn->close(); ?>