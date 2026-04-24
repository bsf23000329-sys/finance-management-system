<?php
// session_start(); 
include('includes.php');
include('db.php');

// $user_id = $_SESSION['user_id']; // Logged-in user ID

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role_id = 2; // Assuming role_id 2 is for 'user'. Modify this as per your system.
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    // Handle profile picture upload
    if ($_FILES['profile_pic']['error'] == 0) {
        $profile_pic = 'uploads/' . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    } else {
        $profile_pic = 'uploads/default.jpg'; // Default profile picture
    }

    // Prepare statement for inserting data into accounts table
    // Ensure that the order of parameters in bind_param matches the table columns
    // Use 'i' for integer (role_id) and 's' for string fields
    $stmt = $conn->prepare("INSERT INTO accounts (name, email, password, phone, gender, dob, profile_pic, role_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissssi", $name, $email, $password, $phone, $gender, $dob, $profile_pic, $role_id);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'User Added!',
                    text: 'New user was successfully added.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'add_user.php'; // Redirect to the add user page
                });
            </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to add user. Please try again.',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>";
    }
}
?>

<div class="col-md-10 p-4">
    <div class="container">
        <div class="bg-white p-4 rounded shadow-sm">
            <h3 class="mb-4 text-primary text-center">Add New User</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Profile Picture</label>
                        <input type="file" name="profile_pic" class="form-control">
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn btn-success px-4">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
