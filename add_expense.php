<?php
include('include.php');
include('db.php');
// session_start();

// Process form submission
if (isset($_POST['submit'])) {
    $category = $_POST['category_id'];       // Category of expense
    $amount = $_POST['amount'];           // Amount of expense
    $description = $_POST['description']; // Description of the expense
    $date = $_POST['date'];               // Date of expense
    $user_id = $_SESSION['user_id'];      // Assuming user_id is stored in session

    // Insert the expense data into the database
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, category_id, amount, description, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iidss", $user_id, $category, $amount, $description, $date);

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Expense Added!',
                    text: 'Your Expense was successfully added.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(function() {
                    window.location = 'add_expense.php'; // Redirect to view transactions page
                });
            </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to add Expense. Please try again.',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>"; 
          
    }
}
?>

<div class="col-md-10 p-4">

<!-- Add Expense Form -->
<div class="container mt-5">
    <h3 class="text-center mb-4">Add New Expense</h3>
    <form method="POST" action="">
    <div class="form-group mb-3">
    <label for="category_id">Income Category</label>
    <select name="category_id" id="category_id" class="form-control" required>
        <option value="" disabled selected>Select Category</option>
        <?php
        $categories = mysqli_query($conn, "SELECT * FROM expense_categories");
        while ($row = mysqli_fetch_assoc($categories)) {
            echo "<option value='" . $row['id'] . "'>" . $row['category_name'] . "</option>";
        }
        ?>
    </select>
</div>

        <div class="form-group">
            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
              <label for="date" class="form-label">Expense Date</label>
               <input type="date" class="form-control" id="date" name="date" required>
               </div>
        <button type="submit" name="submit" class="btn btn-danger mt-3">Add Expense</button>
    </form>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>



