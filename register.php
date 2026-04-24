<?php
session_start();
include 'db.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token mismatch. Please try again.";
    } else {
        // Sanitize and validate inputs
        $name    = sanitizeInput($_POST["name"] ?? '');
        $email   = sanitizeInput($_POST["email"] ?? '');
        $password = $_POST['password'] ?? '';
        $phone   = sanitizeInput($_POST["phone"] ?? '');
        $dob     = sanitizeInput($_POST["dob"] ?? '');
        $gender  = sanitizeInput($_POST["gender"] ?? '');
        $role    = 2; // Regular user
        
        // Validate inputs
        if (empty($name) || strlen($name) < 2) {
            $error = "Name must be at least 2 characters.";
        } elseif (!validateEmail($email)) {
            $error = "Please enter a valid email.";
        } elseif (!validatePasswordStrength($password)) {
            $error = "Password must be at least 8 characters and contain uppercase, lowercase, and numbers.";
        } elseif (empty($phone) || !preg_match('/^[0-9\-\+\s]+$/', $phone)) {
            $error = "Please enter a valid phone number.";
        } elseif (empty($dob)) {
            $error = "Please select date of birth.";
        } elseif (empty($gender)) {
            $error = "Please select gender.";
        } else {
            $created_at  = date('Y-m-d H:i:s');

            // Handle profile picture securely
            $profile_pic = 'default.png';
            if (!empty($_FILES["profile_pic"]["name"])) {
                $file = $_FILES["profile_pic"];
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                if (!in_array($file['type'], $allowed_types)) {
                    $error = "Only JPG, PNG, and GIF files are allowed.";
                } elseif ($file['size'] > $max_size) {
                    $error = "File size must not exceed 5MB.";
                } else {
                    $filename = "user_" . uniqid() . "_" . basename($file["name"]);
                    $target_dir = "uploads/";
                    $target_file = $target_dir . $filename;
                    
                    if (move_uploaded_file($file["tmp_name"], $target_file)) {
                        $profile_pic = $filename;
                    }
                }
            }

            // Only proceed if no upload errors
            if (empty($error)) {
                // Hash password
                $hashed_password = hashPassword($password);

                // Check if email already exists
                $stmt = $conn->prepare("SELECT id FROM accounts WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $res = $stmt->get_result();

                if ($res->num_rows > 0) {
                    $error = "Email already registered.";
                } else {
                    // Insert data into accounts table
                    $stmt = $conn->prepare("INSERT INTO accounts (name, email, password, role_id, phone, dob, gender, profile_pic, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    if ($stmt === false) {
                        $error = "Database error: " . $conn->error;
                    } else {
                        $stmt->bind_param("sssisssss", $name, $email, $hashed_password, $role, $phone, $dob, $gender, $profile_pic, $created_at);

                        if ($stmt->execute()) {
                            $success = "User registered successfully! <a href='login.php'>Login here</a>";
                        } else {
                            $error = "Registration failed. Please try again.";
                        }
                        $stmt->close();
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e0eafc, #cfdef3);
      font-family: 'Segoe UI', sans-serif;
    }
    .register-box {
      background: #fff;
      padding: 40px;
      margin-top: 70px;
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
    <div class="col-md-6">
      <div class="register-box">
        <h3>Register as User</h3>

        <?php if ($error) echo "<div class='alert alert-danger'>" . htmlspecialchars($error) . "</div>"; ?>
        <?php if ($success) echo "<div class='alert alert-success'>" . $success . "</div>"; ?>

        <form method="POST" action="" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
          
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            <small class="text-muted">Min 8 chars, with uppercase, lowercase, and numbers.</small>
          </div>

          <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" name="dob" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Select Gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control" accept="image/*">
            <small class="text-muted">JPG, PNG, GIF (Max 5MB). If not uploaded, default picture will be used.</small>
          </div>

          <button type="submit" class="btn btn-primary w-100">Register as User</button>

          <p class="text-center mt-3">
            Already registered? <a href="login.php">Login here</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
