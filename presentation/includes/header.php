<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BeautyShop - Makeup & Skincare</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="CSS/style.css">

  <style>
    .cart-btn {
      position: relative;
      background: none;
      border: none;
      cursor: pointer;
      padding: 5px 10px;
      display: flex;
      align-items: center;
      gap: 5px;
      /* Added margin-left for LTR design */
      margin-left: 10px;
      transition: transform 0.2s;
    }

    .cart-btn:hover {
      transform: scale(1.05);
    }

    .cart-icon {
      font-size: 1.5rem;
      color: #FF69B4;
    }

    .cart-count {
      position: absolute;
      top: -5px;
      right: -5px;
      background: #FF69B4;
      color: #fff;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 0.8rem;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <!-- Popup message -->
  <div id="popup" class="popup">
    <div class="popup-content">
      <i class="fa-solid fa-check-circle"></i>
      <h3>Product Added Successfully!</h3>
    </div>
  </div>
  <header>
    <div class="container">
      <h1 class="logo"><i class="fa-solid fa-spa"></i> BeautyShop</h1>
      <nav>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="products.php">Products</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="contact.php">Contact</a></li>
          <?php if (!isset(($_SESSION['login']))): ?>
            <a href="login.php">Login</a>
            <li><a href="register.php">Register</a></li>
          <?php else: ?>
            <li><a href="logout.php">Logout</a></li>
          <?php endif; ?>
          <?php if (isset(($_SESSION['login']))): ?>
            <li class="nav-links">
              <!-- Cart Button and Count -->
              <button class="cart-btn" onclick="showCart()">
                <!-- Shopping Bag Icon (Lucide/Heroicons equivalent) -->
                <i class="cart-icon fa fa-cart-arrow-down"></i>
                <span class="cart-count" id="cart-count"><?= $_SESSION['user'.$_SESSION['login']]['cart_count'] ?? 0 ?></span>
              </button>
            </li>
          <?php endif; ?>
        </ul>

      </nav>
    </div>
  </header>
