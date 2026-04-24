<?php
include('include.php');
include('db.php');
// session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_budget.php');
    exit();
}

$budget_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch record
$stmt = $conn->prepare("SELECT * FROM budgets WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $budget_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header('Location: view_budget.php');
    exit();
}

$budget = $result->fetch_assoc();

// Update submission
if (isset($_POST['update'])) {
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    // $month_year = $_POST['month_year'];

    $update_stmt = $conn->prepare("UPDATE budgets SET amount = ?, description = ?  WHERE id = ? AND user_id = ?");
if ($update_stmt === false) {
    // If prepare fails, print the error
    echo "Error in prepare: " . $conn->error;
    exit();
}
$update_stmt->bind_param("dsii", $amount, $description, $budget_id, $user_id);

    

    if ($update_stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Budget updated successfully.',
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
                text: 'Failed to update budget.',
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
        <h3 class="mb-4 text-success text-center">Edit Budget</h3>

        <form method="POST" action="">
            <div class="form-group mb-3">
                <label for="amount">Budget Amount (₹)</label>
                <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="<?php echo htmlspecialchars($budget['amount']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <input type="text" name="description" id="description" class="form-control" value="<?php echo htmlspecialchars($budget['description']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="month_year">Month & Year</label>
                <input type="month" name="month_year" id="month_year" class="form-control"
    value="<?php echo isset($budget['month_year']) ? date('Y-m', strtotime($budget['month_year'])) : ''; ?>" required>

            </div>
            <button type="submit" name="update" class="btn btn-success">Update Budget</button>
            <a href="view_budget.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
