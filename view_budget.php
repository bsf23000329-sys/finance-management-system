<?php
include('include.php');
include('db.php');

// session_start();
$user_id = $_SESSION['user_id'];

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$search_date = isset($_GET['search_date']) ? trim($_GET['search_date']) : "";

// Base query
$query = "SELECT * FROM budgets WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $query .= " AND (description LIKE ? OR amount LIKE ?)";
    $term = "%$search%";
    array_push($params, $term, $term);
    $types .= "ss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(created_at) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Alert Messages -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') { ?>
  <div class="alert alert-success text-center">Budget deleted successfully!</div>
<?php } elseif (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
  <div class="alert alert-danger text-center">Failed to delete budget.</div>
<?php } ?>

<div class="col-md-10 p-4">
  <div class="container mt-5">
    <div class="card shadow-lg p-4">
      <h2 class="text-center text-primary mb-4">My Budgets</h2>

      <!-- Search Form -->
      <form method="GET" action="" class="row g-2 mb-4">
        <div class="col-md-4">
          <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by description, amount..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-3">
          <input type="date" name="search_date" class="form-control form-control-sm" value="<?= htmlspecialchars($search_date); ?>">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
        </div>
        <?php if ($search || $search_date): ?>
        <div class="col-md-2">
          <a href="view_budget.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
        </div>
        <?php endif; ?>
      </form>

      <!-- Budget Table -->
      <?php if ($result->num_rows > 0) { ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="budgetTable">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Month/Year</th>
                <th>Created At</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                  <th scope="row"><?= $row['id']; ?></th>
                  <td><span class="badge bg-success">₹<?= htmlspecialchars($row['amount']); ?></span></td>
                  <td><?= htmlspecialchars($row['description']); ?></td>
                  <td><?= date('d-m-Y', strtotime($row['created_at']));?></td>
                  <td><span class="badge bg-light text-dark"><?= date('m-d-Y', strtotime($row['created_at'])); ?></span></td>
                  <td class="text-center">
                    <a href="update_budget.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>
                    <a href="delete_budget.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this budget?');"><i class="bi bi-trash"></i> Delete</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <div class="alert alert-info text-center">No budgets found. Start setting your budget now!</div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
