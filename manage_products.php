<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Manage Products</title>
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

/* Navbar */
.navbar {
  background: linear-gradient(90deg, var(--blue), var(--red));
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
  position: relative;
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

/* Sidebar */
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
.sidebar a:hover { background-color: var(--red); color: var(--yellow); }

/* Main content */
.main-content {
  margin-left: 240px;
  padding: 30px;
  padding-top: 60px;
  flex: 1 0 auto;
}

/* Footer */
footer {
  background-color: var(--blue);
  color: var(--white);
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  flex-shrink: 0;
}

/* Cards & Forms */
.card-custom {
  background-color: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 20px;
  margin-bottom: 20px;
  transition: 0.3s;
}
.card-custom:hover { transform: scale(1.02); }

form label { font-weight: 600; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <!-- Brand aligned left -->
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

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item">
          <a class="nav-link me-2" href="browse.php">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="btn btn-light dropdown-toggle fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            👤 My Account
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="login.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar">
    <a href="manage_products.php">Manage Products</a>
    <a href="categories.php">Product Categories</a>
    <a href="orders.php">Customer Orders</a>
    <a href="sales_reports.php">Sales Reports</a>
    <a href="promotions.php">Promotions</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2 class="text-primary fw-bold">Manage Products</h2>

    <!-- Product Form -->
    <div class="card-custom p-4 mb-5">
      <h5 class="fw-bold mb-3">Add New Product</h5>
      <form action="#" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="productName" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="productName" name="productName" required>
        </div>

        <div class="mb-3">
          <label for="price" class="form-label">Price (₱)</label>
          <input type="number" class="form-control" id="price" name="price" step="0.01" required>
        </div>

        <div class="mb-3">
          <label for="origin" class="form-label">Origin / Where the product is from</label>
          <input type="text" class="form-control" id="origin" name="origin" required>
        </div>

        <div class="mb-3">
          <label for="discount" class="form-label">Discount (%)</label>
          <input type="number" class="form-control" id="discount" name="discount" min="0" max="100">
        </div>

        <div class="mb-3">
          <label for="productImage" class="form-label">Product Image</label>
          <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Product</button>
      </form>
    </div>

    <!-- Product List -->
    <h5 class="fw-bold mb-3">My Products</h5>
    <div class="row">
      <?php
        // Example products array
        $products = [
          ['id'=>1,'name'=>'Kape Barako','price'=>350,'origin'=>'Batangas','discount'=>10,'image'=>'https://via.placeholder.com/150'],
          ['id'=>2,'name'=>'Banana Chips','price'=>170,'origin'=>'Cebu','discount'=>5,'image'=>'https://via.placeholder.com/150'],
        ];

        foreach($products as $p):
      ?>
      <div class="col-md-4">
        <div class="card-custom text-center">
          <img src="<?php echo $p['image']; ?>" class="img-fluid rounded mb-3" alt="Product Image">
          <h6 class="fw-bold"><?php echo $p['name']; ?></h6>
          <p class="mb-1">₱<?php echo $p['price']; ?></p>
          <p class="mb-1 text-muted">Origin: <?php echo $p['origin']; ?></p>
          <p class="mb-1 text-success">Discount: <?php echo $p['discount']; ?>%</p>
          <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id']; ?>">Edit</button>
          <button class="btn btn-outline-danger btn-sm">Delete</button>
        </div>
      </div>

      <!-- Edit Modal -->
      <div class="modal fade" id="editModal<?php echo $p['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $p['id']; ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title fw-bold" id="editModalLabel<?php echo $p['id']; ?>">Edit Product</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="#" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                  <label class="form-label">Product Name</label>
                  <input type="text" class="form-control" name="productName" value="<?php echo $p['name']; ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Price (₱)</label>
                  <input type="number" class="form-control" name="price" value="<?php echo $p['price']; ?>" step="0.01" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Origin</label>
                  <input type="text" class="form-control" name="origin" value="<?php echo $p['origin']; ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label">Discount (%)</label>
                  <input type="number" class="form-control" name="discount" value="<?php echo $p['discount']; ?>" min="0" max="100">
                </div>

                <div class="mb-3">
                  <label class="form-label">Product Image</label>
                  <input type="file" class="form-control" name="productImage" accept="image/*">
                  <small class="text-muted">Leave blank to keep existing image.</small>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php endforeach; ?>
    </div>
  </div>
</div>

<footer>
  © 2025 SukiKart — Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
