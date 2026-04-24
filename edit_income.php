<?php
include('include.php');
include('db.php');
// session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: view_income.php');
    exit();
}

$income_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch record
$stmt = $conn->prepare("SELECT * FROM income WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $income_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// if ($result->num_rows != 1) {
//     header('Location: view_income.php');
//     exit();
// }

// $income = $result->fetch_assoc();
$income = $result->fetch_assoc();
// var_dump($income);


// Update submission
if (isset($_POST['update'])) {
    $source_id = $_POST['source_id'];
    $amount = $_POST['amount'];
    $category_id = $_POST['category_id'];
    $income_date = $_POST['income_date'];

    $update_stmt = $conn->prepare("UPDATE income SET source_id = ?, amount = ?, category_id = ?, income_date = ? WHERE id = ? AND user_id = ?");
    $update_stmt->bind_param("idisii", $source_id, $amount, $category_id, $income_date, $income_id, $user_id);

    if ($update_stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Income updated successfully.',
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
                text: 'Failed to update income.',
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
        <h3 class="mb-4 text-success text-center">Edit Income</h3>

        <form method="POST" action="">
            
        <div class="form-group mb-3">
  <label for="source_id">Income Source</label>
  <select name="source_id" id="source_id" class="form-control" required>
    <option value="" disabled>Select Source</option>
    <?php
    $sources = mysqli_query($conn, "SELECT * FROM income_sources");

    // $income['source_id'] must be set (current value to compare for selected)
    while ($row = mysqli_fetch_assoc($sources)) {
      $selected = ($row['id'] == $income['source_id']) ? 'selected' : '';
      echo "<option value='" . $row['id'] . "' $selected>" . $row['source_name'] . "</option>";
    }
    ?>
  </select>
</div>

            <div class="form-group mb-3">
                <label for="amount">Amount (₹)</label>
                <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="<?php echo htmlspecialchars($income['amount']); ?>" required>
            </div>
            <div class="form-group mb-3">
  <label for="category_id">Category</label>
  <select name="category_id" id="category_id" class="form-control" required>
    <option value="" disabled>Select Category</option>
    <?php
    $categories = mysqli_query($conn, "SELECT * FROM income_categories");

    // $income['category_id'] must be set before this
    while ($row = mysqli_fetch_assoc($categories)) {
      $selected = ($row['id'] == $income['category_id']) ? 'selected' : '';
      echo "<option value='" . $row['id'] . "' $selected>" . $row['category_name'] . "</option>";
    }
    ?>
  </select>
</div>

            <div class="form-group mb-3">
                <label for="income_date">Income Date</label>
                <input type="date" name="income_date" id="income_date" class="form-control" value="<?php echo htmlspecialchars($income['income_date']); ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-success">Update Income</button>
            <a href="view_income.php" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
<!--  -->