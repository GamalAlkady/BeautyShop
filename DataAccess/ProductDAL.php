<?php
require_once 'Database.php'; // ملف الاتصال الذي أنشأناه في المرحلة 2

class ProductDAL
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // دالة استدعاء إجراء الإضافة
    public function addProduct($name,$img, $desc, $price, $category_id)
    {
        // نستخدم CALL لاستدعاء الإجراء المخزن
        $stmt = $this->conn->prepare("CALL sp_AddProduct(?,?,?,?,?)");
        $stmt->bind_param("sssii",$name,$img, $desc, $price, $category_id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $error = $stmt->error;
            $stmt->close();
            return $error; // لإرجاع الخطأ إلى الـ BL لمعالجته
        }
    }

      // دالة استدعاء إجراء الإضافة
    public function updateProduct($id,$name,$img, $desc, $price)
    {
        // نستخدم CALL لاستدعاء الإجراء المخزن
        $stmt = $this->conn->prepare("CALL sp_UpdateProduct(?,?,?,?,?)");
        $stmt->bind_param("isssi",$id,$name,$img, $desc, $price);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $error = $stmt->error;
            $stmt->close();
            return $error; // لإرجاع الخطأ إلى الـ BL لمعالجته
        }
    }

    // دالة استدعاء إجراء القراءة
    public function getProducts()
    {
        $stmt = $this->conn->prepare("CALL sp_GetAllProducts()");
        $stmt->execute();
        $products = array();

        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        $stmt->close();
        return $products;
    }

    public function getFeaturedProducts()
    {
        $stmt = $this->conn->prepare("CALL sp_GetFeaturedProducts()");
        $stmt->execute();
        $products = array();

        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        $stmt->close();
        return $products;
    }

    public function getProductById($id)
    {
        $stmt = $this->conn->prepare("CALL sp_GetProductById(?)");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
        return $product;
    }

    public function deleteProduct($id)
    {
        $stmt = $this->conn->prepare("CALL sp_DeleteProduct(?)");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }}
?>