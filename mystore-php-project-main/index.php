<?php
session_start();
require_once "db.php";

// LOGOUT
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// FETCH PRODUCTS
$products = [];
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Store | Full Portal</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="main-header">
      <div class="nav-container">
        <div class="logo">MY<span>STORE</span></div>
        <nav class="nav-menu">
          <a href="#">Home</a>
          <a href="#products">Products</a>
          <a href="javascript:void(0)" onclick="checkLoginBeforeAdd()">
            Add Product
          </a>

          <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="javascript:void(0)" id="loginNav" onclick="openModal('login')">Login</a>
            <a href="javascript:void(0)" id="regNav" class="register-pill" onclick="openModal('register')">Register</a>
            <span id="userStatus" class="user-welcome" style="display:none">Welcome, User!</span>
          <?php else: ?>
            <span class="user-welcome">
              Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
            </span>
            <a href="index.php?action=logout" class="register-pill" style="background:#2c3e50;">Logout</a>
          <?php endif; ?>
        </nav>
      </div>
    </header>

    <section class="container" id="products">
      <h2 class="section-title">Shop Collection</h2>
      <div class="product-grid" id="productGrid">
        <?php if (count($products) > 0): ?>
          <?php foreach ($products as $p): ?>
            <div class="product-card">
              <div class="img-circle"></div>
              <h3><?php echo htmlspecialchars($p['name']); ?></h3>
              <p>$<?php echo number_format($p['price'], 2); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No products yet. Be the first to add one!</p>
        <?php endif; ?>
      </div>
    </section>

    <div id="modalOverlay" class="modal-overlay">
      <div class="modal-box">
        <span class="close-btn" onclick="closeModal()">&times;</span>

        <div id="loginForm" class="form-content">
          <h2>Login</h2>
          <form method="post" action="login.php">
            <input type="email" name="email" placeholder="Email Address" required />
            <input type="password" name="password" placeholder="Password" required />
            <button class="btn btn-dark" type="submit">Login</button>
          </form>
          <p class="switch-text">
            New? <a href="#" onclick="openModal('register')">Register</a>
          </p>
        </div>

        <div id="registerForm" class="form-content" style="display: none">
          <h2>Register</h2>
          <form method="post" action="register.php">
            <input type="text" name="full_name" placeholder="Full Name" required />
            <input type="email" name="email" placeholder="Email Address" required />
            <input type="password" name="password" placeholder="Create Password" required />
            <button class="btn btn-red" type="submit">Create Account</button>
          </form>
          <p class="switch-text">
            Have an account? <a href="#" onclick="openModal('login')">Login</a>
          </p>
        </div>

        <div id="addForm" class="form-content" style="display: none">
          <h2>Add New Item</h2>
          <form method="post" action="add_product.php">
            <input type="text" name="pName" id="pName" placeholder="Product Name" required />
            <input type="number" step="0.01" name="pPrice" id="pPrice" placeholder="Price (e.g. 50.00)" required />
            <button class="btn btn-red" type="submit">Post Product</button>
          </form>
        </div>
      </div>
    </div>

    <script>
      let isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

      function openModal(type) {
        document.getElementById("modalOverlay").style.display = "flex";
        document.getElementById("loginForm").style.display =
          type === "login" ? "block" : "none";
        document.getElementById("registerForm").style.display =
          type === "register" ? "block" : "none";
        document.getElementById("addForm").style.display =
          type === "add" ? "block" : "none";
      }

      function closeModal() {
        document.getElementById("modalOverlay").style.display = "none";
      }

      function checkLoginBeforeAdd() {
        if (isLoggedIn) {
          openModal("add");
        } else {
          alert("Login first to add products!");
          openModal("login");
        }
      }

      window.onclick = (e) => {
        if (e.target.id == "modalOverlay") closeModal();
      };
    </script>
  </body>
</html>
