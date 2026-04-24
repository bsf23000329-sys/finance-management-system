<?php
include('includes.php');
include('db.php');

// Check if user ID is provided
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Delete query
    $stmt = $conn->prepare("DELETE FROM accounts WHERE id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Income record deleted successfully.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'manage_user.php';
            });
        </script>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to Delete Transaction',
                    text: 'There was an error while deleting your transaction. Please try again.',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location = 'manage_user.php';
                });
              </script>";
    }
   
} else {
    // Redirect if no user ID is provided
    header("Location: manage_users.php");
    exit();
}
