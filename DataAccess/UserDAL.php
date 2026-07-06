<?php
require_once 'Database.php'; // ملف الاتصال الذي أنشأناه في المرحلة 2

class UserDAL {
    private $conn;

     public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /** دالة جلب جميع المستخدمين (لعملية القراءة) */
    public function getAllUsers() {
        // CALL sp_GetAllUsers()
        $result = $this->conn->query("CALL sp_GetAllUsers()");
        return $result; // تعيد الـ mysqli_result إلى طبقة الـ BL
    }

    /** دالة التحقق من تكرار البريد الإلكتروني (READ) */
    public function isEmailRegistered($email) {
        $checkStmt = $this->conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();
        $num_rows = $checkStmt->num_rows;
        $checkStmt->close();
        return $num_rows > 0;
    }

    /** دالة تسجيل مستخدم جديد (لعملية الإضافة - CREATE) */
    public function registerUser($name, $email, $hashedPassword, $phone) {
        // CALL sp_RegisterUser()
        $stmt = $this->conn->prepare("CALL sp_RegisterUser(?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashedPassword, $phone);
        
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $error = $stmt->error;
            $stmt->close();
            return $error; // لإرجاع الخطأ إلى الـ BL لمعالجته
        }
    }

    /** دالة جلب بيانات المستخدم للدخول (لعملية القراءة - Read) */
    public function loginUser($email) {
        // CALL sp_LoginUser()
        $stmt = $this->conn->prepare("CALL sp_LoginUser(?)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user; // تعيد بيانات المستخدم أو null
    }
}
?>