<?php
include('includes.php');
include('db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete query
    $stmt = $conn->prepare("DELETE FROM budgets WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) 

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Budget record deleted successfully.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'view_budgets.php';
            });
        </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to delete budget record.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'view_budgets.php';
            });
        </script>";
    }
} else {
    header('Location: view_budgets.php');
    exit();
}
  
?>
