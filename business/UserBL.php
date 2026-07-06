<?php
require_once '../DataAccess/UserDAL.php';
class UserBL {
    private $userDAL;

    public function __construct() {
        $this->userDAL = new UserDAL();
    }

    // ---------------------- getAllUsers ----------------------
    public function getAllUsers() {
        $result = $this->userDAL->getAllUsers();
        $users = [];
        
        // معالجة النتيجة القادمة من DAL
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        $result->close(); // إغلاق النتيجة مهم جداً
        return $users;
    }

    // ---------------------- registerUser (مع Validation) ----------------------
    public function registerUser($name, $email, $password, $phone) {
        // *****************************************************************
        // * هذا هو الجزء الأساسي لمتطلب Server-Side Validation في المرحلة الثالثة *
        // *****************************************************************
        
        // 1. التحقق من صحة البيانات (Core Validation Logic)
        if (empty(trim($name)) || strlen(trim($name)) < 2) {
            return "Error: The name must be at least 2 characters";
        }
        if (empty(trim($email)) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Error: The email is not valid";
        }
        if (empty(trim($password)) || strlen($password) < 6) {
            return "Error: The password must be at least 6 characters";
        }
        if (empty(trim($phone)) || strlen($phone) < 10) {
            return "Error: The phone number is not valid";
        }

        // 2. التحقق من عدم تكرار البريد الإلكتروني (باستخدام DAL)
        if ($this->userDAL->isEmailRegistered($email)) {
             return  "Error: The email is already registered";
        }

        // 3. تشفير كلمة المرور (Security Logic)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // 4. استدعاء DAL للتسجيل (بدون أي SQL هنا)
        $registrationResult = $this->userDAL->registerUser($name, $email, $hashedPassword, $phone);
        
        if ($registrationResult === true) {
            return "success";
        } else {
            return  "Error: Registration failed: " . $registrationResult;
        }
    }

    // ---------------------- loginUser ----------------------
    public function loginUser($email, $password) {
        if (empty($email) || empty($password)) {
            return "Error: Please provide both email and password";
        }

        // 1. جلب بيانات المستخدم من DAL
        $user = $this->userDAL->loginUser($email);
        
        if (!$user) {
            return "Error: User not found";
        }
        
        // 2. التحقق من كلمة المرور (Security Logic)
        if (password_verify($password, $user['password'])) {
             // إزالة كلمة المرور المشفرة قبل إرسال البيانات للـ Presentation Layer
             unset($user['password']); 
            return $user;
        } else {
            return "Error: Invalid email or password";
        }
    }
}
?>