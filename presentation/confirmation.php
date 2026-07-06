<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$session_id = 'user'.$_SESSION['login'];
if (isset(($_GET['id']))) {
    $product_id = $_GET['id'];
    $_SESSION[$session_id]['cart'][$product_id] = $product_id;
    $_SESSION[$session_id]['cart_count'] = count($_SESSION[$session_id]['cart']); // update cart count in session]]['cart']);

} else if (isset(($_GET['remove']))) {
    $product_id = $_GET['remove'];
    unset($_SESSION[$session_id]['cart'][$product_id]);
    $_SESSION[$session_id]['cart_count'] = count($_SESSION[$session_id]['cart']);
}

include 'includes/header.php'; ?>
<style>
    .success-container {
        max-width: 510px;
        padding: 40px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin: auto;
        margin-bottom: 20px;
    }

    .success-icon {
        color: #10b981;
        /* Green checkmark */
        font-size: 60px;
        margin-bottom: 20px;
    }

    .success-title {
        font-size: 28px;
        color: #333;
        margin-bottom: 10px;
    }

    .success-message {
        font-size: 18px;
        color: #555;
        margin-bottom: 30px;
    }

    .back-btn {
        background-color: #FF69B4;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .back-btn:hover {
        background-color: #e7549c;
    }

    footer {
        margin-top: 186px;
    }
</style>

<div class="success-container">
    <!-- Icon: Checkmark -->
    <div class="success-icon">✓</div>
    <?php if (isset($_GET['register'])): ?>
        <h1 class="success-title">Registered successfully!</h1>
        <p class="success-message">You have successfully registered.</p>
        <a href="login.php" class="back-btn">
            Login
        </a>
    <?php elseif (isset($_GET['login'])): ?>
        <h1 class="success-title">Logged in successfully!</h1>
        <p class="success-message">You have successfully logged in.</p>
        <a href="index.php" class="back-btn">
            Home
        </a>
    <?php elseif (isset($_GET['logout'])): ?>
        <h1 class="success-title">Logged out successfully!</h1>
        <p class="success-message">You have successfully logged out.</p>
        <a href="index.php" class="back-btn">
            Home
        </a>
    <?php elseif (isset($_GET['newProduct'])): ?>
        <h1 class="success-title">Added successfully!</h1>
        <p class="success-message">The product has been added to the database.</p>
        <a href="products.php" class="back-btn">
            Go to Products
        </a>
    <?php elseif (isset($_GET['editProduct'])): ?>
        <h1 class="success-title">Edited successfully!</h1>
        <p class="success-message">The product has been edited.</p>
        <a href="products.php" class="back-btn">
            Go to Products
        </a>
    <?php elseif (isset($_GET['deleteProduct'])): ?>
        <h1 class="success-title">Deleted successfully!</h1>
        <p class="success-message">The product has been deleted.</p>
        <a href="products.php" class="back-btn">
            Go to Products
        </a>
    <?php else: ?>

        <?php if (isset($_GET['id'])): ?>
            <h1 class="success-title">Added successfully!</h1>

            <p class="success-message">The product has been added to your cart.</p>
        <?php else: ?>
            <h1 class="success-title">Removed successfully!</h1>

            <p class="success-message">The product has been removed from your cart.</p>
        <?php endif; ?>
        <!-- زر التراجع (العودة إلى صفحة المنتج) -->
        <a href="<?= $_SERVER['HTTP_REFERER'] ?>" class="back-btn">
            Back
        </a>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>