<?php
include('include.php');
include('db.php');
// session_start();

// Form submission
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];  // Assuming user is logged in
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    // $month_year = $_POST['month_year'];

    // Insert budget into database
    $stmt = $conn->prepare("INSERT INTO budgets (user_id, amount, description, created_at) VALUES (?, ?, ?, CURRENT_TIMESTAMP)");
    
    if ($stmt === false) {
        die('MySQL prepare error: ' . $conn->error);
    }

    $stmt->bind_param("ids", $user_id, $amount, $description);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Budget Set Successfully!',
                    text: 'Your budget has been successfully set.',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location = 'set_budget.php'; // Redirect after success
                });
              </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to Set Budget',
                    text: 'There was an error while setting your budget. Please try again.',
                    confirmButtonText: 'OK'
                });
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Budget - Personal Finance Management</title>
    
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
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

<!-- Set Budget Form -->
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h3 class="text-center mb-4 text-primary">Set Your Budget</h3>
        <form method="POST" action="">
            <div class="form-group mb-3">
                <label for="amount" class="form-label">Budget Amount (₹)</label>
                <input type="number" name="amount" id="amount" class="form-control" step="0.01" required>
            </div>

            <div class="form-group mb-3">
                <label for="description" class="form-label">Budget Description</label>
                <textarea name="description" id="description" class="form-control" rows="3" placeholder="e.g., April month budget, yearly savings plan"></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="created_at" class="form-label">Date</label>
                <input type="date" name="created_at" id="created_at" class="form-control" placeholder="e.g., April-2025" required>
            </div>

            <button type="submit" name="submit" class="btn btn-success w-100">Set Budget</button>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

<!-- SweetAlert2 and Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$conn->close();
?>
