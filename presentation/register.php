<?php include 'includes/header.php'; ?>

<?php
require '../business/UserBL.php';
$userBL = new UserBL();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $error = $userBL->registerUser($_POST['fullName'], $_POST['email'], $_POST['password'], $_POST['phone']);
  if ($error === null) {
    header('Location: confirmation.php?register=true');
    exit();
  }

}
?>


<style>
  .register-container {
    max-width: 400px;
    margin: 80px auto;
    background: #fff;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  .register-container h2 {
    color: #FF69B4;
    margin-bottom: 30px;
  }

  .register-container input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 5px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 16px;
  }

  .register-container button {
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

  .register-container button:hover {
    background-color: #e7549c;
  }

  .error {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
    text-align: left;
  }
</style>

<?php if (isset($error)): ?>
  <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<!-- Register Form -->
<div class="register-container">
  <h2>Create Account</h2>
  <form id="registerForm" action="create-account.php" method="POST" novalidate>
    <input type="text" id="fullName" name="fullName" placeholder="Full Name" required>
    <div class="error" id="nameError"></div>

    <input type="tel" id="phone" name="phone" placeholder="Phone" required>
    <div class="error" id="phoneError"></div>

    <input type="email" id="email" name="email" placeholder="Email" required>
    <div class="error" id="emailError"></div>

    <input type="password" id="password" name="password" placeholder="Password" required minlength="6">
    <div class="error" id="passwordError"></div>

    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required
      minlength="6">
    <div class="error" id="confirmPasswordError"></div>

    <button type="submit">Create Account</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
<!-- Client-Side Validation Script -->
<script>
  document.getElementById('registerForm').addEventListener('submit', function (e) {
    let valid = true;

    // Full Name validation
    const fullName = document.getElementById('fullName').value.trim();
    const nameError = document.getElementById('nameError');
    if (fullName === "") {
      nameError.textContent = "Full Name is required.";
      valid = false;
    } else {
      nameError.textContent = "";
    }

    // Email validation
    const email = document.getElementById('email').value.trim();
    const emailError = document.getElementById('emailError');
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (email === "") {
      emailError.textContent = "Email is required.";
      valid = false;
    } else if (!emailPattern.test(email)) {
      emailError.textContent = "Enter a valid email address.";
      valid = false;
    } else {
      emailError.textContent = "";
    }
    // التحقق من رقم الهاتف
    const phone = document.getElementById('phone').value.trim();
    const phoenError = document.getElementById('phoneError');

    const phoneRegex = /^[0-9]{10,15}$/;
    if (!phoneRegex.test(phone)) {
      valid = false;
      phoenError.textContent = 'The phone number must be 10-15 numbers.';
    }

    // Password validation
    const password = document.getElementById('password').value.trim();
    const passwordError = document.getElementById('passwordError');
    if (password === "") {
      passwordError.textContent = "Password is required.";
      valid = false;
    } else if (password.length < 6) {
      passwordError.textContent = "Password must be at least 6 characters.";
      valid = false;
    } else {
      passwordError.textContent = "";
    }

    // Confirm Password validation
    const confirmPassword = document.getElementById('confirmPassword').value.trim();
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    if (confirmPassword === "") {
      confirmPasswordError.textContent = "Please confirm your password.";
      valid = false;
    } else if (confirmPassword !== password) {
      confirmPasswordError.textContent = "Passwords do not match.";
      valid = false;
    } else {
      confirmPasswordError.textContent = "";
    }

    if (!valid) {
      e.preventDefault(); // Prevent form submission if validation fails
    }
  });
</script>