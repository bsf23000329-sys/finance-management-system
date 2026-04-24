<?php
include('include.php');
include('db.php');

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 1) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: manage_admin.php');
    exit();
}

$admin_id = $_GET['id'];

// Fetch admin details
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header('Location: manage_admin.php');
    exit();
}

$admin = $result->fetch_assoc();

// Update admin details
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $role = $_POST['role'];
    
    // Handle profile picture update
    if (!empty($_FILES['profile_pic']['name'])) {
        $profile_pic_name = time() . '_' . basename($_FILES['profile_pic']['name']);
        $target_file = 'uploads/' . $profile_pic_name;
        
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            // Successfully uploaded, now update the database
            $update_stmt = $conn->prepare("UPDATE accounts SET name = ?, email = ?, phone = ?, dob = ?, gender = ?, profile_pic = ?, role_id = ? WHERE id = ?");
            $update_stmt->bind_param("sssssssi", $name, $email, $phone, $dob, $gender, $profile_pic_name, $role, $admin_id);
        } else {
            echo "Error uploading the file.";
        }
    } else {
        // No file uploaded, keep the old profile picture
        $update_stmt = $conn->prepare("UPDATE accounts SET name = ?, email = ?, phone = ?, dob = ?, gender = ?, role_id = ? WHERE id = ?");
        $update_stmt->bind_param("ssssssi", $name, $email, $phone, $dob, $gender, $role, $admin_id);
    }
    
    
        if ($update_stmt->execute()) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Profile updated successfully.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'manage_admin.php';
                });
            </script>";
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to update profile.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'edit_admin.php';
                });
            </script>";
        }
}
?>

<div class="col-md-10 p-4">
<div class="container">
    <div class="bg-white p-4 rounded shadow-sm">
        <h3 class="mb-4 text-success text-center">Edit Admin</h3>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($admin['phone']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control" required>
                    <option value="Male" <?php echo $admin['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo $admin['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo $admin['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            <div class="form-group mb-3">
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control" value="<?php echo htmlspecialchars($admin['dob']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="profile_pic">Profile Picture</label>
                <input type="file" name="profile_pic" id="profile_pic" class="form-control">
                <small class="form-text text-muted">Leave blank if you don't want to change the picture.</small>
            </div>
            <div class="form-group mb-3">
                <label for="role_id">Role</label>
                <select name="role" id="role_id" class="form-control" required>
                    <option value= 1 <?php echo $admin['role_id'] == 1 ? 'selected' : ''; ?>>Admin</option>
                   
                </select>
            </div>
            <button type="submit" name="update" class="btn btn-success">Update Admin</button>
            <a href="manage_admins.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
