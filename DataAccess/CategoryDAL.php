<?php
require_once 'Database.php'; // ملف الاتصال الذي أنشأناه في المرحلة 2

class CategoryDAL
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getCategories()
    {
        $stmt = $this->conn->prepare("CALL sp_GetAllCategories()");
        $stmt->execute();
        $items = array();

        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }

        $stmt->close();
        return $items;
    }

    // Add Category
    public function addCategory($name)
    {
        $stmt = $this->conn->prepare("CALL sp_AddCategory(?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $error = $stmt->error;
            $stmt->close();
            return $error;
        }
    }

    // Update Category
    public function updateCategory($id, $name)
    {
        $stmt = $this->conn->prepare("CALL sp_UpdateCategory(?,?)");
        $stmt->bind_param("is", $id, $name);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $error = $stmt->error;
            $stmt->close();
            return $error;
        }
    }

    // Delete Category
    public function deleteCategory($id)
    {
        $stmt = $this->conn->prepare("CALL sp_DeleteCategory(?)");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
?>