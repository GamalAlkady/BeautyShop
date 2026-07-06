<?php
require_once __DIR__ . '/../DataAccess/ProductDAL.php';

class ProductBL {
    private $productDAL;

    public function __construct() {
        $this->productDAL = new ProductDAL();
    }

    // دالة تستقبل البيانات من النموذج، تتحقق منها، ثم ترسلها للـ DAL
    public function addNewProduct($name, $desc, $price, $img,$category) {
        
        // --- Server-Side Validation  ---
        
        // 1. التحقق من الحقول الفارغة
        if (empty($name) || empty($price)) {
            return "Error: Name and Price are required.";
        }

        // 2. التحقق من أن السعر رقم وأكبر من صفر
        if (!is_numeric($price) || $price <= 0) {
            return "Error: Price must be a positive number.";
        }

        // 3. التحقق من طول الاسم
        if (strlen($name) < 3) {
            return "Error: Product name is too short.";
        }

        // --- إذا اجتازت البيانات الفحص، نرسلها لطبقة البيانات ---
        return $this->productDAL->addProduct($name,$img, $desc, $price,$category);
      
    }

     public function updateProduct($id,$name, $desc, $price, $img) {
        
        // --- Server-Side Validation  ---
        
        // 1. التحقق من الحقول الفارغة
        if (empty($name) || empty($price)) {
            return "Error: Name and Price are required.";
        }

        // 2. التحقق من أن السعر رقم وأكبر من صفر
        if (!is_numeric($price) || $price <= 0) {
            return "Error: Price must be a positive number.";
        }

        // 3. التحقق من طول الاسم
        if (strlen($name) < 3) {
            return "Error: Product name is too short.";
        }

        // --- إذا اجتازت البيانات الفحص، نرسلها لطبقة البيانات ---
        return $this->productDAL->updateProduct($id,$name,$img, $desc, $price);
      
    }
    
    public function getAllProducts() {
        return $this->productDAL->getProducts();
    }

    public function getFeaturedProducts() {
        return $this->productDAL->getFeaturedProducts();
    }


    public function getProductById($id) {
        return $this->productDAL->getProductById($id);
    }


    public function deleteProduct($id) {
        $product = $this->getProductById($id);
        $img = $product['img'];
        unlink($img); // حذف الصورة من المجلد
      $this->productDAL->deleteProduct($id);
    }
}
?>