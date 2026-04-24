<?php
include('include.php');
include('db.php');
session_start();

if (isset($_GET['id'])) {
    $budget_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM budgets WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $budget_id, $user_id);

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
                window.location = 'view_budget.php';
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
                window.location = 'view_budget.php';
            });
        </script>";
    }
} else {
    header('Location: view_budget.php');
    exit();
}
?>
