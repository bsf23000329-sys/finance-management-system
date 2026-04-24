<?php
include('includes.php');
include('db.php');

$search = "";
$search_date = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
if (isset($_GET['search_date'])) {
    $search_date = trim($_GET['search_date']);
}

// Base query
$query = "SELECT budgets.*, accounts.name, accounts.email 
          FROM budgets 
          INNER JOIN accounts ON budgets.user_id = accounts.id 
          WHERE 1";

$params = [];
$types = "";

// Search filter
if (!empty($search)) {
    $query .= " AND (
        accounts.name LIKE ? OR 
        budgets.description LIKE ? OR 
        budgets.amount LIKE ?
    )";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    $types .= "sss";
}

// Date filter
if (!empty($search_date)) {
    $query .= " AND DATE(budgets.created_at) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY budgets.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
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
            <h2 class="text-center text-primary mb-4">All Users' Budgets</h2>

            <!-- Search Form -->
            <form method="GET" action="" class="row g-2 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, description or amount" value="<?= htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <input type="date" name="search_date" class="form-control form-control-sm" value="<?= htmlspecialchars($search_date); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
                </div>
                <?php if ($search || $search_date): ?>
                <div class="col-md-2">
                    <a href="view_budgets.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
                </div>
                <?php endif; ?>
            </form>

            <!-- Budgets Table -->
            <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="budgetTable">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Amount</th>
                                <th>Description</th>
                                <th>Month-Year</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td>₹<?= htmlspecialchars($row['amount']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= date('m-Y', strtotime($row['created_at'])) ?></td>
                                <td><?= date('m-d-Y H:i:s', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <a href="delete_budgets.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this budget?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No budget records found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
