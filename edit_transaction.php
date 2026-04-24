<?php
include('include.php');
include('db.php');

// session_start();
$user_id = $_SESSION['user_id'];  // Assuming user is logged in

// Get transaction ID from URL
if (isset($_GET['id'])) {
    $transaction_id = $_GET['id'];

    // Fetch transaction details
    $query = "SELECT * FROM transactions WHERE user_id = ? AND id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $transaction_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $transaction = $result->fetch_assoc();
} else {
    // Redirect if no transaction ID
    header("Location: view_transaction.php");
    exit();
}

// Handle form submission for editing transaction
if (isset($_POST['update'])) {
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $category_id = $_POST['category_id'];
    $transaction_date = $_POST['transaction_date'];

    // Update transaction in the database
    $update_query = "UPDATE transactions SET description = ?, amount = ?, category_id = ?, transaction_date = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssi", $description, $amount, $category_id, $transaction_date, $transaction_id);

    if ($stmt->execute()) {
        $message = 'Transaction Updated Successfully!';
        $message_type = 'success';
        $redirect = 'view_transaction.php'; // Redirect after successful update
    } else {
        $message = 'Failed to Update Transaction. Please try again.';
        $message_type = 'error';
        $redirect = ''; // No redirect on failure
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction - Personal Finance Management</title>
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.27/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border-radius: 20px;
        }
        .btn {
            border-radius: 20px;
            font-weight: bold;
        }
        footer {
            background-color: #f1f1f1;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="col-md-10 p-4">

<!-- Edit Transaction Form -->
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4 text-primary">Edit Transaction</h3>
        <form method="POST" action="">
            <div class="form-group mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="3"><?php echo htmlspecialchars($transaction['description']); ?></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="amount" class="form-label">Amount (₹)</label>
                <input type="number" name="amount" id="amount" class="form-control" value="<?php echo htmlspecialchars($transaction['amount']); ?>" step="0.01" required>
            </div>

            <div class="form-group mb-3">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="" disabled>Select Category</option>
                    <?php
                    // Query to fetch categories
                    $categories = mysqli_query($conn, "SELECT id, name, type FROM category ORDER BY type, name");

                    // Fetching current category_id from transaction
                    $current_category_id = $transaction['category_id'];  // Fetch category id from the transaction

                    // Loop through categories and mark the selected one
                    while ($row = mysqli_fetch_assoc($categories)) {
                        $selected = ($row['id'] == $current_category_id) ? 'selected' : '';  // Check if this category is the current one
                        echo "<option value='" . $row['id'] . "' $selected>" . $row['name'] . " (" . ucfirst($row['type']) . ")</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="transaction_date" class="form-label">Transaction Date</label>
                <input type="date" name="transaction_date" id="transaction_date" class="form-control" value="<?php echo htmlspecialchars($transaction['transaction_date']); ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-success w-100">Update Transaction</button>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

<!-- SweetAlert2 and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Full jQuery -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.27"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($message)): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $message_type; ?>',
            title: '<?php echo $message; ?>',
            confirmButtonText: 'OK'
        }).then(function() {
            <?php if ($redirect): ?>
                window.location = '<?php echo $redirect; ?>';
            <?php endif; ?>
        });
    </script>
<?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
