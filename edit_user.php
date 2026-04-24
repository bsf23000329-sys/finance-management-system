<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('includes.php');
include('db.php');

// Check if user ID is provided
if (!isset($_GET['id'])) {
    header("Location: manage_user.php");
    exit();
}

$user_id = $_GET['id'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: manage_user.php");
    exit();
}

// UPDATE USER
if (isset($_POST['update'])) {

    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $password    = $_POST['password'];
    $phone       = $_POST['phone'];
    $gender      = $_POST['gender'];
    $dob         = $_POST['dob'];

    // Profile picture
    $profile_pic = $user['profile_pic'];

    if (!empty($_FILES['profile_pic']['name'])) {
        $profile_pic_name = basename($_FILES['profile_pic']['name']);
        $target_file = "uploads/" . $profile_pic_name;

        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file);

        $profile_pic = $profile_pic_name;
    }

    // PASSWORD UPDATE LOGIC
    if (!empty($password)) {

        $update_stmt = $conn->prepare("UPDATE accounts 
            SET name=?, email=?, password=?, phone=?, gender=?, dob=?, profile_pic=? 
            WHERE id=?");

        $update_stmt->bind_param(
            "sssssssi",
            $name,
            $email,
            $password,
            $phone,
            $gender,
            $dob,
            $profile_pic,
            $user_id
        );

    } else {

        $update_stmt = $conn->prepare("UPDATE accounts 
            SET name=?, email=?, phone=?, gender=?, dob=?, profile_pic=? 
            WHERE id=?");

        $update_stmt->bind_param(
            "ssssssi",
            $name,
            $email,
            $phone,
            $gender,
            $dob,
            $profile_pic,
            $user_id
        );
    }

    if ($update_stmt->execute()) {

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'User updated successfully',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location = 'manage_user.php';
            });
        </script>";

    } else {

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Update failed'
            });
        </script>";
    }

    $update_stmt->close();
}
?>

<div class="col-md-10 p-4">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg p-4">
                <h2 class="text-center text-primary mb-4">Edit User</h2>

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Password (optional)</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Leave blank to keep same">
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="male" <?= $user['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= $user['gender'] == 'female' ? 'selected' : '' ?>>Female</option>
                            <option value="other" <?= $user['gender'] == 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>DOB</label>
                        <input type="date" name="dob" class="form-control"
                            value="<?= htmlspecialchars($user['dob']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Profile Picture</label>
                        <input type="file" name="profile_pic" class="form-control">

                        <img src="uploads/<?= $user['profile_pic'] ?>"
                             width="80" class="mt-2 rounded">
                    </div>

                    <button type="submit" name="update" class="btn btn-primary w-100">
                        Update User
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

</div>

<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>