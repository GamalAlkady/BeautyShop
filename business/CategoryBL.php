<?php
require_once __DIR__ . '/../DataAccess/CategoryDAL.php';

class CategoryBL {
    private $categoryDAL;

    public function __construct() {
        $this->categoryDAL = new CategoryDAL();
    }

    // دالة تستقبل البيانات من النموذج، تتحقق منها، ثم ترسلها للـ DAL
    public function AddNewCategory($name) {
        
        // --- Server-Side Validation  ---
        
        // 1. التحقق من الحقول الفارغة
        if (empty($name)) {
            return "Error: Name is required.";
        }

        // 3. التحقق من طول الاسم
        if (strlen($name) < 3) {
            return "Error: Product name is too short.";
        }

        // --- إذا اجتازت البيانات الفحص، نرسلها لطبقة البيانات ---
        return  $this->categoryDAL->addCategory($name);
    }

    // Update Category
    public function updateCategory($id, $name) {
        if (empty($name)) {
            return "Error: Name is required.";
        }
        if(strlen($name) < 3) {
            return "Error: Product name is too short.";
        }
        return $this->categoryDAL->updateCategory($id, $name);
    }
 
    // Get Categories
    public function getCategories() {
        return $this->categoryDAL->getCategories();
    }

    // Delete Category
    public function deleteCategory($id) {
        return $this->categoryDAL->deleteCategory($id);
    }
}
?>