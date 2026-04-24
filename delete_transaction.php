<?php
include('include.php');
include('db.php');
// session_start();

$user_id = $_SESSION['user_id'];  // Assuming user is logged in

// Get transaction ID from URL
if (isset($_GET['id'])) {
    $transaction_id = $_GET['id'];

    // Delete transaction from database
    $query = "DELETE FROM transactions WHERE user_id = ? AND id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $transaction_id);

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
                window.location = 'view_transaction.php';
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
                    window.location = 'view_transaction.php';
                });
              </script>";
    }
} else {
    // Redirect if no transaction ID
    header("Location: view_transaction.php");
    exit();
}

$conn->close();
?>
