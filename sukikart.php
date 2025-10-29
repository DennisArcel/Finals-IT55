<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SukiKart | Pinoy Login & Sign Up</title>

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
  background: linear-gradient(135deg, var(--blue) 50%, var(--red) 50%);
  font-family: 'Inter', sans-serif;
  color: var(--white);
  height: 100vh;
  margin: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card {
  background: var(--white);
  border-radius: 16px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  overflow: hidden;
  width: 100%;
  max-width: 850px;
}
.left-pane {
  background: linear-gradient(180deg, var(--blue), var(--red));
  color: var(--white);
  padding: 2.5rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
.left-pane h1 {
  font-family: 'Baloo 2', cursive;
  font-size: 2.5rem;
  color: var(--yellow);
  margin-bottom: 1rem;
}
.left-pane p {
  font-size: 1.1rem;
  text-align: center;
  max-width: 300px;
}
.sun-icon {
  width: 90px;
  height: 90px;
  margin-bottom: 15px;
}
.right-pane {
  padding: 2.5rem;
  color: var(--blue);
}
.form-control {
  border-radius: 8px;
}
.form-control:focus {
  border-color: var(--yellow);
  box-shadow: 0 0 0 0.25rem rgba(252,209,22,0.4);
}
.btn-brand {
  background-color: var(--yellow);
  color: var(--blue);
  font-weight: 700;
  border: none;
  border-radius: 8px;
}
.btn-brand:hover {
  background-color: #e6c000;
}
.switch-link {
  color: var(--red);
  font-weight: 600;
  cursor: pointer;
}
footer {
  text-align: center;
  margin-top: 1rem;
  font-size: 0.9rem;
  color: var(--white);
}
</style>
</head>
<body>

<div class="card">
  <div class="row g-0">
    <div class="col-md-5 left-pane">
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
      <h1>SukiKart</h1>
      <p>Para sa mga <strong>suki ng bayan</strong> — iyong paboritong online palengke na tunay na Pinoy 🇵🇭</p>
    </div>

    <div class="col-md-7 right-pane">
      <div id="loginForm">
        <h3 class="fw-bold mb-3 text-center">Welcome, Suki!</h3>
        <p class="text-center text-muted mb-4">Login to continue your shopping</p>

        <form>
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="Enter your password">
          </div>
          <div class="mb-3">
            <label class="form-label">Login as</label>
            <select class="form-select">
              <option>Buyer</option>
              <option>Seller</option>
            </select>
          </div>
          <button type="button" class="btn btn-brand w-100 mb-3">Login</button>
        </form>

        <p class="text-center text-muted mb-0">
          Wala ka pang account?
          <span class="switch-link" onclick="toggleForms('signup')">Mag-sign up dito</span>
        </p>
      </div>

      <div id="signupForm" style="display:none;">
        <h3 class="fw-bold mb-3 text-center">Maging Suki na!</h3>
        <p class="text-center text-muted mb-4">Create your account below</p>

        <form>
          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" class="form-control" placeholder="Juan Dela Cruz">
          </div>
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="Enter your password">
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" class="form-control" placeholder="Confirm your password">
          </div>
          <div class="mb-3">
            <label class="form-label">Sign up as</label>
            <select class="form-select">
              <option>Buyer</option>
              <option>Seller</option>
            </select>
          </div>
          <button type="button" class="btn btn-brand w-100 mb-3">Create Account</button>
        </form>

        <p class="text-center text-muted mb-0">
          May account ka na?
          <span class="switch-link" onclick="toggleForms('login')">Mag-login dito</span>
        </p>
      </div>
    </div>
  </div>
</div>

<footer>
  © <?php echo date("Y"); ?> SukiKart — Proudly Made in the Philippines 🇵🇭
</footer>

<script>
function toggleForms(form) {
  document.getElementById('loginForm').style.display = (form === 'login') ? 'block' : 'none';
  document.getElementById('signupForm').style.display = (form === 'signup') ? 'block' : 'none';
}
</script>

</body>
</html>
