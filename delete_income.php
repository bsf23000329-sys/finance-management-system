<?php
include('include.php');
include('db.php');
// session_start();

if (isset($_GET['id'])) {
    $income_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM income WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $income_id, $user_id);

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
                window.location = 'view_income.php';
            });
        </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to delete income record.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'view_income.php';
            });
        </script>";
    }
} else {
    header('Location: view_income.php');
    exit();
}
?>
