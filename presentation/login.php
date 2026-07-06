<?php include 'includes/header.php'; ?>

<?php
require '../business/UserBL.php';
$userBL = new UserBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

  
    $result = $userBL->loginUser($email, $password);
    if(!is_string($result)){
        $_SESSION['login'] = $result['user_id'];
        $_SESSION['role'] = $result['role'];

        header("Location: confirmation.php?login=true");
        exit();
    }else{
        $error = $result;
    }
}

?>

    <style>
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-container h2 {
            color: #FF69B4;
            margin-bottom: 30px;
        }

        .login-container input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #FF69B4;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .login-container button:hover {
            background-color: #e7549c;
        }

        .login-container .create-account {
            margin-top: 20px;
            font-size: 14px;
        }

        .login-container .create-account a {
            color: #FF69B4;
            text-decoration: none;
            font-weight: bold;
        }

        .login-container .create-account a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: left;
        }
    </style>

  <div class="container" style="display:block">

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="login-container">
        <h2>Login</h2>
        <form id="loginForm" action="login.php" method="POST" novalidate>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <div class="error" id="emailError"></div>

            <input type="password" id="password" name="password" placeholder="Password" required minlength="6">
            <div class="error" id="passwordError"></div>

            <button type="submit">Login</button>
        </form>
        <div class="create-account">
            Don't have an account? <a href="register.php">Create Account</a>
        </div>
    </div>
    </div>

<?php include 'includes/footer.php'; ?>