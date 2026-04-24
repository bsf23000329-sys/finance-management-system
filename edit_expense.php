<?php
include('include.php');
include('db.php');
// session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_expense.php');
    exit();
}

$expense_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch record
$stmt = $conn->prepare("SELECT * FROM expenses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $expense_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header('Location: view_expense.php');
    exit();
}

$expense = $result->fetch_assoc();

// Update submission
if (isset($_POST['update'])) {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $category = $_POST['category_id'];
    $expense_date = $_POST['expense_date'];

    $update_stmt = $conn->prepare("UPDATE expenses SET description = ?, amount = ?, category_id = ?, date = ? WHERE id = ? AND user_id = ?");
    $update_stmt->bind_param("sdisii", $description, $amount, $category, $expense_date, $expense_id, $user_id);

    if ($update_stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Expense updated successfully.',
                timer: 2000,
                showConfirmButton: false
            }).then(function() {
                window.location = 'view_expense.php';
            });
        </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to update expense.',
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
        <h3 class="mb-4 text-success text-center">Edit Expense</h3>

        <form method="POST" action="">
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <!-- Updated field to use 'description' from the database -->
                <input type="text" name="description" id="description" class="form-control" value="<?php echo htmlspecialchars($expense['description']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="amount">Amount (₹)</label>
                <!-- Updated field to use 'amount' from the database -->
                <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="<?php echo htmlspecialchars($expense['amount']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="category_id">Category</label>
                <!-- Updated field to use 'category' from the database -->
                <input type="text" name="category_id" id="category_id" class="form-control" value="<?php echo htmlspecialchars($expense['category_id']); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="expense_date">Expense Date</label>
                <!-- Updated field to use 'date' from the database -->
                <input type="date" name="expense_date" id="expense_date" class="form-control" value="<?php echo htmlspecialchars($expense['date']); ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-success">Update Expense</button>
            <a href="view_expense.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
