<?php
// session_start();
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CSRF check
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token mismatch. Please try again.";
    } else {

        $email = sanitizeInput($_POST["email"] ?? '');
        $password = $_POST["password"] ?? '';

        if (!validateEmail($email)) {
            $error = "Please enter a valid email.";
        } elseif (empty($password)) {
            $error = "Please enter password.";
        } else {

            $stmt = $conn->prepare("SELECT id, name, email, password, role_id, profile_pic FROM accounts WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // OLD + NEW password support
                if (
                    password_verify($password, $user['password']) || 
                    $password === $user['password']
                ) {

                    // auto upgrade old password to hash
                    if ($password === $user['password']) {
                        $newHash = hashPassword($password);

                        $update = $conn->prepare("UPDATE accounts SET password=? WHERE id=?");
                        $update->bind_param("si", $newHash, $user['id']);
                        $update->execute();
                        $update->close();
                    }

                    // session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role_id'] = $user['role_id'];
                    $_SESSION['user'] = $user;
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['name'] = $user['name'];

                    // redirect
                    if ($user['role_id'] == 1) {
                        header("Location: admin_dashboard.php");
                    } else {
                        header("Location: users_dashboard.php");
                    }
                    exit();

                } else {
                    $error = "Incorrect password.";
                }

            } else {
                $error = "No user found with this email.";
            }

            $stmt->close();
        }
    }
}
?>

<!-- 👇 IMPORTANT: YOUR ORIGINAL HTML/CSS IS KEPT EXACTLY SAME -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Personal Finance Management System</title>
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
        <h3>Personal Finance Management System</h3>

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
            Don't have an account? <a href="register.php">Register</a>
          </p>
        </form>

      </div>
    </div>
  </div>
</div>

</body>
</html>