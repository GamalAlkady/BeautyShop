<?php
include '../business/ProductBL.php';
$productBL = new ProductBL();
$product = $productBL->getProductById($_GET['id']);
?>

<?php include "includes/header.php"; ?>

<style>
    /* CUSTOM STYLES PROVIDED BY USER */
    .cart-section {
        max-width: 1000px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .cart-section h2 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 32px;
        color: #FF69B4;
        /* Hot Pink */
    }

    .cart-item {
        display: flex;
        flex-wrap: wrap;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        padding: 20px;
        gap: 20px;
    }

    .cart-item img {
        width: 300px;
        height: 300px;
        /* Added height for better object-fit */
        border-radius: 15px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .cart-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        /* Aligned to start for better flow */
        gap: 15px;
    }

    .cart-details h3 {
        font-size: 28px;
        color: #333;
        margin: 0;
    }

    .cart-details p {
        font-size: 16px;
        line-height: 1.5;
        color: #555;
        margin: 0;
    }

    .cart-details .price {
        font-size: 24px;
        font-weight: bold;
        color: #FF69B4;
    }

    .checkout-btn {
        background-color: #FF69B4;
        color: #fff;
        border: none;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        cursor: pointer;
        transition: background 0.3s;
        width: fit-content;
        margin-top: 10px;
    }

    .checkout-btn:hover {
        background-color: #e7549c;
    }

    /* ADDITIONS FOR MISSING FIELDS AND RESPONSIVENESS */

    /* Category Tag Styling (to match pink theme) */
    .category-tag {
        display: inline-block;
        padding: 6px 15px;
        background-color: #fce4ec;
        /* Light pink background */
        color: #FF69B4;
        /* Hot pink text */
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        width: fit-content;
    }

    /* Confirmation Message Styling */
    .confirmation-message {
        margin-top: 15px;
        padding: 12px;
        text-align: center;
        background-color: #fce4ec;
        /* Lightest pink background */
        color: #FF69B4;
        /* Hot pink text */
        border: 1px solid #FF69B4;
        border-radius: 8px;
        font-weight: 600;
        display: none;
        /* Initially hidden, controlled by JS */
    }

    /* Responsive adjustments for mobile view */
    @media (max-width: 600px) {
        .cart-item img {
            width: 100%;
            /* Full width on mobile */
            height: 250px;
        }

        .checkout-btn {
            width: 100%;
            /* Full width button on mobile */
        }
    }
</style>


<section class="cart-section">
    <!-- Changed title to reflect Product Detail View -->
    <h2>Product Detail View</h2>

    <div class="cart-item">
        <!-- Product Image -->
        <img id="product-img" src="<?= $product['img'] ?>" alt="Product Image">

        <div class="cart-details">
            <!-- 1. Product Name (using h3) -->
            <h3 id="product-title"><?= $product['name'] ?></h3>

            <!-- 2. Category -->
            <span id="product-category" class="category-tag"><?= $product['category_name'] ?></span>

            <!-- 3. Price -->
            <p id="product-price" class="price"><?= $product['price'] ?> <strong>SAR</strong></p>

            <!-- 4. Description (using the cart-desc class) -->
            <p id="product-description" class="cart-desc"><?= $product['description'] ?></p>

            
            <?php if (isset($_SESSION['login'])): ?>
                <?php if ($_SESSION['role'] == 'user'): ?>
                    <div>
                        <?php $session_id = 'user'.$_SESSION['login'];?>
                        <?php if (!isset($_SESSION[$session_id]['cart']) || empty($_SESSION[$session_id]['cart'][$product['product_id']])): ?>
                        <a href="cart-confirmation.php?id=<?= $product['product_id'] ?>" class="btn btn-primary add-to-cart">Add
                                to Cart</a>
                        <?php else: ?>
                            <a href="cart-confirmation.php?remove=<?= $product['product_id'] ?>" class="btn btn-danger">Remove from
                                Cart</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                                <button type="submit" name="remove" class="btn btn-danger add-to-cart">Delete</button>
                            </form>

                            <a href="update-product.php?id=<?= $product['product_id'] ?>" class="btn btn-primary"
                                style="display:block;"> Update </a>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</section>


<?php include "includes/footer.php"; ?>