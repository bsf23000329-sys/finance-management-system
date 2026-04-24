<?php
include('include.php');
// session_start();
include('db.php');



if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current profile data
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile submission
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

   // Check if a new profile picture is uploaded
if (!empty($_FILES['profile_pic']['name'])) {
    $profile_pic_name = time() . '_' . basename($_FILES['profile_pic']['name']);
    $target_file = 'uploads/' . $profile_pic_name;
    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
        // Successfully uploaded, now update the database
        $update_stmt = $conn->prepare("UPDATE accounts SET name = ?, email = ?, phone = ?, dob = ?, gender = ?, profile_pic = ? WHERE id = ?");
        $update_stmt->bind_param("ssssssi", $name, $email, $phone, $dob, $gender, $profile_pic_name, $user_id);
    } else {
        echo "Error uploading the file.";
    }
} else {
    // No file uploaded, keep the old profile picture
    $update_stmt = $conn->prepare("UPDATE accounts SET name = ?, email = ?, phone = ?, dob = ?, gender = ? WHERE id = ?");
    $update_stmt->bind_param("sssssi", $name, $email, $phone, $dob, $gender, $user_id);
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
                window.location = 'view_profile.php';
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
                window.location = 'edit_profile.php';
            });
        </script>";
    }
}
?>

<div class="col-md-10 p-4">
    <div class="container">
        <div class="bg-white p-4 rounded shadow-sm">
            <h3 class="mb-4 text-success text-center">Edit Profile</h3>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="dob" id="dob" class="form-control" value="<?php echo htmlspecialchars($user['dob']); ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="gender">Gender</label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="Male" <?php echo ($user['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($user['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="profile_pic">Profile Picture</label>
                    <input type="file" name="profile_pic" id="profile_pic" class="form-control">
                </div>
                <button type="submit" name="update" class="btn btn-success">Update Profile</button>
                <a href="view_profile.php" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
