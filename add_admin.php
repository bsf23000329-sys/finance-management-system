<?php
include('db.php');
include('includes.php');

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role_id  = 1;
    $phone    = $_POST['phone'];
    $gender   = $_POST['gender'];
    $dob      = $_POST['dob'];

    // 🔐 PASSWORD SECURITY FIX
    $hashedPassword = hashPassword($password);

    // Profile picture upload
    $upload_dir = 'uploads/';
    $profile_pic = 'default.png';

    if ($_FILES['profile_pic']['error'] == 0) {

        $profile_pic_name = basename($_FILES['profile_pic']['name']);
        $target_file = $upload_dir . $profile_pic_name;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $profile_pic = $profile_pic_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO accounts 
    (name, email, password, role_id, phone, gender, dob, profile_pic, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $stmt->bind_param("sssissss", $name, $email, $hashedPassword, $role_id, $phone, $gender, $dob, $profile_pic);

    if ($stmt->execute()) {

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Admin Added!',
                text: 'Admin successfully added.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'add_admin.php';
            });
        </script>";

    } else {

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to add admin.',
                timer: 2000,
                showConfirmButton: false
            });
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="col-md-10 p-4">
<div class="container mt-5">
  <h3>Add New Admin</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="row">
      <div class="mb-3 col-md-6">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3 col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3 col-md-6">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3 col-md-6">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
      </div>
      <div class="mb-3 col-md-6">
        <label>Gender</label>
        <select name="gender" class="form-control" required>
          <option value="">Select</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>
      <div class="mb-3 col-md-6">
        <label>Date of Birth</label>
        <input type="date" name="dob" class="form-control" required>
      </div>
      <div class="mb-3 col-md-6">
        <label>Profile Picture</label>
        <input type="file" name="profile_pic" class="form-control" accept="image/*" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Add Admin</button>
  </form>
</div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

</body>
</html>
