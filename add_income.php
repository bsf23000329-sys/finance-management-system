<?php
   include('db.php'); 
include('include.php');
 ?>
<div class="col-md-10 p-4">
<div class="container">
  <!-- Income Form -->
  <div class="bg-white p-4 rounded shadow-sm">
    <h3 class="mb-4 text-primary text-center">Add New Income</h3>
    <form method="POST" action="add_income.php" enctype="multipart/form-data">
      <div class="row">
        <!-- Income Source -->
        <div class="col-md-6 mb-3">
          <label for="source_id">Income Source</label>
          <select name="source_id" id="source_id" class="form-control" required>
              <option value="" disabled selected>Select Source</option>
              <?php
              $sources = mysqli_query($conn, "SELECT * FROM income_sources");
              while ($row = mysqli_fetch_assoc($sources)) {
                echo "<option value='" . $row['id'] . "'>" . $row['source_name'] . "</option>";
              }
              ?>
          </select>
        </div>

        <!-- Amount -->
        <div class="col-md-6 mb-3">
          <label>Amount</label>
          <input type="number" name="amount" class="form-control" required>
        </div>

        <!-- Category -->
        <div class="col-md-6 mb-3">
          <label for="category_id">Category</label>
          <select name="category_id" id="category_id" class="form-control" required>
            <option value="" disabled selected>Select Category</option>
            <?php
            $categories = mysqli_query($conn, "SELECT * FROM income_categories");
            while ($row = mysqli_fetch_assoc($categories)) {
              echo "<option value='" . $row['id'] . "'>" . $row['category_name'] . "</option>";
            }
            ?>
          </select>
        </div>

        <!-- Date -->
        <div class="col-md-6 mb-3">
          <label>Date</label>
          <input type="date" name="income_date" class="form-control" required>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" name="submit" class="btn btn-success px-4">Add Income</button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

<?php
if (isset($_POST['submit'])) {
  // Only if not already included
    // session_start(); // if needed
    $source_id = $_POST['source_id'];
    $amount = $_POST['amount'];
    $category_id = $_POST['category_id'];
    $income_date = $_POST['income_date'];
    $user_id = $_SESSION['user_id']; // make sure session is active

    $stmt = $conn->prepare("INSERT INTO income (user_id, source_id, amount, category_id, income_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdss", $user_id, $source_id, $amount, $category_id, $income_date);

    if ($stmt->execute()) {
      echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
      echo "<script>
              Swal.fire({
                  icon: 'success',
                  title: 'Income Added!',
                  text: 'Your Income was successfully added.',
                  timer: 2000,
                  showConfirmButton: false
              }).then(function() {
                  window.location = 'add_income.php';
              });
          </script>";
  } else {
      echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
      echo "<script>
              Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: 'Failed to add Income. Please try again.',
                  timer: 2000,
                  showConfirmButton: false
              });
          </script>";
  }
}
?>