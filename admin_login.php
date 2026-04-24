<?php
// session_start();
include 'db.php'; // Database connection

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token mismatch. Please try again.";
    } else {
        // Sanitize inputs
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate inputs
        if (!validateEmail($email)) {
            $error = "Please enter a valid email.";
        } elseif (empty($password)) {
            $error = "Please enter password.";
        } else {
            // Use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("SELECT id, name, email, password, role_id FROM accounts WHERE email = ? AND role_id = 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows == 1) {
                $admin = $result->fetch_assoc();

                // Verify password using password_verify
                if (verifyPassword($password, $admin['password'])) {
                    $_SESSION['admin'] = $admin;
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['user_id'] = $admin['id'];
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    $error = "Invalid Password!";
                }
            } else {
                $error = "Admin not found!";
            }
            $stmt->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Personal Finance Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e0eafc, #cfdef3);
      font-family: 'Segoe UI', sans-serif;
    }
    .login-box {
      background: #fff;
      padding: 40px;
      margin-top: 100px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    h3 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="login-box">
        <h3>Admin Login</h3>

        <?php if (!empty($error)) echo "<div class='alert alert-danger'>" . htmlspecialchars($error) . "</div>"; ?>

        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
          
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>

          <p class="text-center mt-3">
            <a href="login.php">User Login</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>

