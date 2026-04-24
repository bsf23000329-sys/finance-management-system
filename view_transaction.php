<?php
include('include.php');
include('db.php');

// session_start();
$user_id = $_SESSION['user_id'];

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$search_date = isset($_GET['search_date']) ? trim($_GET['search_date']) : "";

// Base query
$query = "SELECT * FROM transactions WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $query .= " AND (description LIKE ? OR amount LIKE ?)";
    $term = "%$search%";
    array_push($params, $term, $term);
    $types .= "ss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(transaction_date) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY transaction_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Alert Messages -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') { ?>
  <div class="alert alert-success text-center">Transaction deleted successfully!</div>
<?php } elseif (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
  <div class="alert alert-danger text-center">Failed to delete transaction.</div>
<?php } ?>

<div class="col-md-10 p-4">
  <div class="container mt-5">
    <div class="card shadow-lg p-4">
      <h2 class="text-center text-primary mb-4">My Transactions</h2>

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
          <a href="view_transaction.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
        </div>
        <?php endif; ?>
      </form>

      <!-- Transaction Table -->
      <?php if ($result->num_rows > 0) { ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="transactionTable">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Category_id</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Date</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                  <th scope="row"><?= $row['id']; ?></th>
                  <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['category_id']); ?></span></td>
                  <td><span class="badge bg-success">₹<?= htmlspecialchars($row['amount']); ?></span></td>
                  <td><?= htmlspecialchars($row['description']); ?></td>
                  <td><span class="badge bg-light text-dark"><?= date('m-d-Y', strtotime($row['transaction_date'])); ?></span></td>
                  <td class="text-center">
                    <a href="edit_transaction.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>
                    <a href="delete_transaction.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this transaction?');"><i class="bi bi-trash"></i> Delete</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <div class="alert alert-info text-center">No transactions found. Start adding now!</div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
