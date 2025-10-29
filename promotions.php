<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Promotions</title>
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

/* Navbar */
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
.sidebar a.active { background-color: var(--red); color: var(--yellow); }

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

/* Cards & Table */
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
table th, table td { vertical-align: middle; }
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
    <a href="customer_orders.php">Customer Orders</a>
    <a href="sales_reports.php">Sales Reports</a>
    <a href="promotions.php" class="active">Promotions</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2 class="text-primary fw-bold">Promotions & Price Updates</h2>

    <!-- Update Form -->
    <div class="card-custom p-4 mb-4">
      <h5 class="fw-bold mb-3">Update Product Price & Promotion</h5>
      <form action="#" method="POST">
        <div class="mb-3">
          <label for="productSelect" class="form-label">Select Product</label>
          <select class="form-select" id="productSelect" name="productSelect" required>
            <option value="" selected disabled>Select a product</option>
            <option value="Kape Barako">Kape Barako</option>
            <option value="Banana Chips">Banana Chips</option>
            <option value="Dried Mangoes">Dried Mangoes</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="newPrice" class="form-label">New Price (₱)</label>
          <input type="number" class="form-control" id="newPrice" name="newPrice" step="0.01" required>
        </div>

        <div class="mb-3">
          <label for="promo" class="form-label">Promotional Offer (%)</label>
          <input type="number" class="form-control" id="promo" name="promo" min="0" max="100">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>

    <!-- Current Promotions Table -->
    <div class="card-custom p-4">
      <h5 class="fw-bold mb-3">Current Promotions</h5>
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Product</th>
            <th>Original Price (₱)</th>
            <th>Promotional Discount (%)</th>
            <th>Final Price (₱)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $promotions = [
              ['id'=>1,'product'=>'Kape Barako','original'=>350,'promo'=>10,'final'=>315],
              ['id'=>2,'product'=>'Banana Chips','original'=>170,'promo'=>5,'final'=>161.5],
            ];

            foreach($promotions as $p):
          ?>
          <tr>
            <td><?php echo $p['product']; ?></td>
            <td>₱<?php echo $p['original']; ?></td>
            <td><?php echo $p['promo']; ?>%</td>
            <td>₱<?php echo $p['final']; ?></td>
            <td>
              <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id']; ?>">Edit</button>
            </td>
          </tr>

          <!-- Edit Modal -->
          <div class="modal fade" id="editModal<?php echo $p['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $p['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title fw-bold" id="editModalLabel<?php echo $p['id']; ?>">Edit Promotion</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form action="#" method="POST">
                    <div class="mb-3">
                      <label class="form-label">Product</label>
                      <input type="text" class="form-control" name="product" value="<?php echo $p['product']; ?>" readonly>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Price (₱)</label>
                      <input type="number" class="form-control" name="price" value="<?php echo $p['original']; ?>" step="0.01" required>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Promotional Discount (%)</label>
                      <input type="number" class="form-control" name="promo" value="<?php echo $p['promo']; ?>" min="0" max="100">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
