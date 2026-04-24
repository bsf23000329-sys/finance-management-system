<?php
include('includes.php');
include('db.php');

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 1) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];

    // Check if admin exists
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Proceed with delete operation
        $delete_stmt = $conn->prepare("DELETE FROM accounts WHERE id = ?");
        $delete_stmt->bind_param("i", $admin_id);
        
        if ($delete_stmt->execute()) {
            // Successful delete, redirect with message
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'Admin deleted successfully.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'manage_admin.php'; // Redirect to admin list page
                });
            </script>";
        } else {
            // Deletion failed
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to delete admin.',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>";
        }
    } else {
        // If admin not found
        header('Location: manage_admin.php');
        exit();
    }
} else {
    // Redirect if no ID provided
    header('Location: manage_admin.php');
    exit();
}
