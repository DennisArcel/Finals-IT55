<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | My Account</title>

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
.profile-card {
  background: white;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  padding: 30px;
}
.profile-header {
  display: flex;
  align-items: center;
  gap: 20px;
  border-bottom: 2px solid #eee;
  padding-bottom: 20px;
}
.profile-pic {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--yellow);
}
.profile-info h4 {
  font-family: 'Baloo 2', cursive;
  color: var(--blue);
  margin-bottom: 5px;
}
.account-menu {
  margin-top: 30px;
}
.account-menu button {
  width: 100%;
  text-align: left;
  padding: 12px 15px;
  border: none;
  border-radius: 10px;
  background-color: #f7f7f7;
  margin-bottom: 10px;
  font-weight: 600;
  transition: 0.3s;
}
.account-menu button:hover {
  background-color: var(--yellow);
  color: var(--blue);
}
.btn-logout {
  background-color: var(--red) !important;
  color: white !important;
}
.btn-logout:hover {
  background-color: #b40e1e !important;
}
.modal-header {
  background: var(--blue);
  color: var(--white);
}
.modal-footer button {
  font-weight: 600;
}
</style>
</head>
<body>

<!-- Navbar -->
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
          <a class="nav-link" href="browse.php"> Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="btn btn-light dropdown-toggle fw-bold ms-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            👤 My Account
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="account.php">Profile</a></li>
            <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="login.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Profile Section -->
<div class="container my-5">
  <div class="profile-card mx-auto" style="max-width: 600px;">
    <div class="profile-header">
      <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="User Profile" class="profile-pic">
      <div class="profile-info">
        <h4>Hi, Maria Santos 👋</h4>
        <p class="text-muted mb-1">maria.santos@example.com</p>
        <span class="badge bg-primary">Verified Buyer</span>
      </div>
    </div>

    <div class="account-menu">
      <button data-bs-toggle="modal" data-bs-target="#ordersModal">📦 My Orders</button>
      <button data-bs-toggle="modal" data-bs-target="#addressModal">📍 My Address</button>
      <button data-bs-toggle="modal" data-bs-target="#paymentModal">💳 Payment Methods</button>
      <button data-bs-toggle="modal" data-bs-target="#settingsModal">⚙️ Account Settings</button>
      <button class="btn-logout" onclick="window.location.href='login.php'">🚪 Logout</button>
    </div>
  </div>
</div>

<!-- 📦 My Orders Modal -->
<div class="modal fade" id="ordersModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">📦 My Orders</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group">
          <li class="list-group-item">Kape Barako – ₱350.00 (Delivered)</li>
          <li class="list-group-item">Banana Chips – ₱170.00 (Shipping)</li>
          <li class="list-group-item">Dried Mangoes – ₱650.00 (Pending)</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- 📍 Address Modal -->
<div class="modal fade" id="addressModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">📍 My Address</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">Full Address</label>
            <textarea class="form-control" rows="3" placeholder="Enter your delivery address"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Zip Code</label>
            <input type="text" class="form-control" placeholder="e.g. 1000">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Save Address</button>
      </div>
    </div>
  </div>
</div>

<!-- 💳 Payment Method Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">💳 Payment Methods</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form>
          <label class="form-label fw-bold">Select Payment Option:</label>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="cod">
            <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="gcash">
            <label class="form-check-label" for="gcash">GCash</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="maya">
            <label class="form-check-label" for="maya">Maya</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Save Payment Method</button>
      </div>
    </div>
  </div>
</div>

<!-- ⚙️ Account Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">⚙️ Account Settings</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" placeholder="Maria Santos">
          </div>
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" placeholder="maria.santos@example.com">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="Enter new password">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<footer>
  © <?php echo date('Y'); ?> SukiKart — Proudly Made in the Philippines 🇵🇭
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
