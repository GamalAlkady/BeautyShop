<?php include 'includes/header.php'; ?>

<?php
require '../business/ProductBL.php';
require '../business/CategoryBL.php';
$productBL = new ProductBL();
$categoryBL = new CategoryBL();
$product = $productBL->getProductById($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Check if a file was actually uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $file = $_FILES['image'];
        $fileName = $file['name'];
        $fileTmpPath = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileType = $file['type'];

        // 2. Security: Validate the file type (allow only images)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($fileType, $allowedTypes)) {
            $error = "Error: Only JPG, PNG, and GIF files are allowed.";
        } else {

            // 3. Security: Sanitize the filename to prevent directory traversal attacks
            $fileName = preg_replace("/[^A-Z0-9._-]/i", "_", $fileName);

            // 4. Create a unique filename to prevent overwriting existing files
            $newFileName = uniqid('img_', true) . '_' . $fileName;

            // 5. Define the upload directory
            $uploadDir = 'image/';

            // Create the directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $dest_path = $uploadDir . $newFileName;

            // 6. Move the file from the temporary directory to the final destination
            if (move_uploaded_file($fileTmpPath, $dest_path)) {

                $result = $productBL->updateProduct($_POST['id'],$_POST['name'], $_POST['description'], $_POST['price'], $dest_path, $_POST['category']);
                if ($result === true) {
                    header('Location: confirmation.php?editProduct=true');
                    exit();
                }else{
                    $error = $result;
                }
            }
        }
    }
}
?>

<!-- Add Product -->
 <?php if (isset($error)): ?>
  <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<section class="add-product-section">
    <form action="" method="post" enctype="multipart/form-data" class="product-form">
        <input type="hidden" name="id" value="<?=$product['product_id']?>"/>
        <div class="form-group">
            <label for="name">Product Name:</label>
            <input type="text" name="name" value="<?=$product['name']?>" placeholder="Product Name" required>
        </div>
        <div class="form-group">
            <label for="name">Select Category:</label>
            <select name="category" required>
                <?php foreach ($categoryBL->getCategories() as $category): ?>
                    <option value="<?= $category['category_id'] ?>" <?php if ($category['category_id'] == $product['category_id']) echo 'selected'; ?>><?= $category['category_name'] ?></option>
                <?php endforeach; ?>
            </select>

        </div>
        <div class="form-group">
            <label for="description">Product Description:</label>
            <textarea name="description" placeholder="Product Description" required><?=$product['description']?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Product Price:</label>
            <input type="number" name="price"  value="<?=$product['price']?>" placeholder="Product Price" required>
        </div>
        <div class="form-group">
            <label for="image">Product Image:</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <button type="submit">Update Product</button>
    </form>
</section>
<?php include 'includes/footer.php'; ?>