<?php
include '../business/ProductBL.php';
$productBL = new ProductBL();
$products = $productBL->getFeaturedProducts();
?>
<?php include "includes/header.php"; ?>

<!-- ===== Hero Slider ===== -->
<section class="hero">
    <div class="hero-slide">
        <img src="image/background.jpg" alt="Beauty Banner 1">
        <div class="hero-text">
            <h2>Discover Your True Glow ✨</h2>
            <p>Shop the best beauty & skincare products crafted just for you.</p>
            <a href="#" class="btn-shop">Shop Now</a>
        </div>
    </div>
</section>


<!-- ===== Products Section (3 per row) ===== -->
<section class="products">
    <h2>Our Featured Products</h2>

    <div class="container">
        <div class="product-grid">

            <?php if (empty($products)): ?>
                <p>No products available at the moment.</p>
            <?php else: ?>
                <?php foreach ($products as $product): ?>

                    <!-- Product 1 -->
                    <div class="product-card" data-id="1">
                        <img src="<?= $product['img'] ?>" alt="<?= $product['name'] ?>">
                        <div class="product-body">
                            <h3><?= $product['name'] ?></h3>
                            <p class="prod-desc"><?= $product['description'] ?></p>
                            <div class="prod-meta">
                                <span class="price"><?= $product['price'] ?> SAR</span>
                                <div class="prod-actions">
                                    <a href="cart.php?id=<?= $product['product_id'] ?>" class="btn btn-ghost">Details</a>
                                    <?php if (isset(($_SESSION['login']))): ?>
                                        <?php if ($_SESSION['role'] == 'user'): ?>

                                            <?php $session_id = 'user' . $_SESSION['login']; ?>
                                            <?php if (!isset($_SESSION[$session_id]['cart']) || empty($_SESSION[$session_id]['cart'][$product['product_id']])): ?>
                                                <a href="confirmation.php?id=<?= $product['product_id'] ?>"
                                                    class="btn btn-primary add-to-cart">Add to Cart</a>
                                            <?php else: ?>
                                                <a href="confirmation.php?remove=<?= $product['product_id'] ?>"
                                                    class="btn btn-danger">Remove from Cart</a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                                <form action="" method="post">
                                                    <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                                                    <button type="submit" name="remove"
                                                        class="btn btn-danger add-to-cart">Delete</button>
                                                </form>
                                            </div>
                                        <?php endif; ?>

                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div> <!-- /.product-grid -->
    </div> <!-- /.container -->
</section>


<?php include "includes/footer.php"; ?>


<script>
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            // الوصول للمنتج الأب بالكامل
            const card = btn.closest('.product-card');
            if (!card) return;

            const title = card.querySelector('h3').textContent;
            const price = card.querySelector('.price').textContent;
            const img = card.querySelector('img').src;

            // حفظ البيانات في localStorage
            const product = { title, price, img };
            localStorage.setItem('selectedProduct', JSON.stringify(product));

            // إظهار البوب آب
            const popup = document.getElementById('popup');
            popup.classList.add('show');

            // بعد ثانيتين، إزالة البوب آب والتحويل للصفحة
            setTimeout(() => {
                popup.classList.remove('show');
                window.location.href = "cart.php";
            }, 2000);
        });
    });

</script>