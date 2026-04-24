<?php
include('include.php');
include('db.php');

$user_id = $_SESSION['user_id'] ?? 1; // Fallback for test

if (isset($_POST['add_transaction'])) {
    $amount = $_POST['amount'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $transaction_date = $_POST['transaction_date'];

    $sql = "INSERT INTO transactions (user_id, category_id, amount, description, transaction_date) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iidss", $user_id, $category_id, $amount, $description, $transaction_date);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Transaction Added!',
                    text: 'Your transaction was successfully added.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'add_transaction.php';
                });
            </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to add transaction. Please try again.',
                    timer: 3000,
                    showConfirmButton: false
                });
            </script>";
    }
}
?>

<!-- HTML FORM START -->
<div class="col-md-10 p-4">
    <div class="container">
        <div class="bg-white p-4 rounded shadow-sm">
            <h3 class="mb-4 text-primary text-center">Add Transaction</h3>
            <form method="POST" action="">
                <div class="form-group mb-3">
                    <label for="amount">Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="" disabled selected>Select Category</option>
                        <?php
                        $categories = mysqli_query($conn, "SELECT id, name, type FROM category ORDER BY type, name");
                        while ($row = mysqli_fetch_assoc($categories)) {
                            echo "<option value='" . $row['id'] . "'>" . $row['name'] . " (" . ucfirst($row['type']) . ")</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <input type="text" name="description" id="description" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label for="transaction_date">Transaction Date</label>
                    <input type="date" name="transaction_date" id="transaction_date" class="form-control" required>
                </div>

                <button type="submit" name="add_transaction" class="btn btn-primary">Add Transaction</button>
                <a href="add_transactions.php" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
