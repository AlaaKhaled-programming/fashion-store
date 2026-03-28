<?php 
// نحدد الفئة الحالية لو متضغطش حاجة يبقى الكل
$currentCategory = $_GET['category'] ?? 'all'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fashion Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-color:#0b0b0b; color:white;">
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// لو المستخدم مش مسجل دخول، اوديها على login.php
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!-- Main Navbar -->
<?php

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-black shadow">
  <div class="container">
    <a class="navbar-brand text-warning fw-bold" href="index.php">Fashion</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<li class="nav-item dropdown">
  <a class="nav-link text-warning fw-bold" href="#" id="cartDropdown" role="button" data-bs-toggle="dropdown">
    🛒 Cart <span id="cart-count" class="badge bg-warning text-dark">0</span>
  </a>
  <ul class="dropdown-menu dropdown-menu-end p-3" style="min-width:300px;">
    <div id="cart-items">Your cart is empty</div>
    <div class="mt-2">
      Total: $<span id="cart-total">0</span>
    </div>
    <a href="cart.php" class="btn btn-warning btn-sm mt-2 w-100">Go to Cart</a>
  </ul>
</li>

        <?php if(isset($_SESSION['username'])): ?>
            <!-- عرض اسم المستخدم + زر خروج -->
            <li class="nav-item">
                <a class="nav-link text-warning fw-bold" href="#">
                    Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>
        <?php else: ?>
            <!-- لو مش مسجل دخول -->
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Categories Navbar -->
<nav class="navbar navbar-expand-lg mt-3" style="background-color:#1a1a1a;">
  <div class="container justify-content-center">
    <ul class="navbar-nav">
      <?php
        $categories = ['men'=>'Men','women'=>'Women','kids'=>'Kids'];
        foreach($categories as $key=>$name){
            $active = ($currentCategory==$key)?'text-decoration-underline':''; // تمييز الفئة الحالية
            echo "<li class='nav-item mx-4'>
                    <a class='nav-link text-warning fw-bold $active' href='products.php?category=$key'>$name</a>
                  </li>";
        }
      ?>
    </ul>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center py-5">
  <div class="container">
    <h1 class="display-4 fw-bold">Welcome to Fashion Store 🖤</h1>
    <p class="lead">Elegant & Stylish Clothing for Everyone</p>
    <a href="products.php" class="btn btn-warning btn-lg mt-3">Shop Now</a>
  </div>
</section>