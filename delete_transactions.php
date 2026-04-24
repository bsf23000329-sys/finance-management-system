<?php
include('includes.php');
include('db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // DELETE from unified transactions table
    $stmt = $conn->prepare("DELETE FROM transactions WHERE id = ?");
    $stmt->bind_param("i", $id);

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
                window.location = 'all_transaction.php';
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
                    window.location = 'all_transaction.php';
                });
              </script>";
    }
} else {
    // Redirect if no transaction ID
    header("Location: all_transaction.php");
    exit();
}

?>
