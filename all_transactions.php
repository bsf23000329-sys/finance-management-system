<?php
include('includes.php');
include('db.php');

$search = "";
$search_date = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
if (isset($_GET['search_date'])) {
    $search_date = $_GET['search_date'];
}

$query = "
    SELECT transactions.id, accounts.name, accounts.email,
           transactions.description,
           transactions.amount,
           transactions.category_id,
           transactions.transaction_date,
           CASE 
               WHEN transactions.category_id < 100 THEN 'Income'
               ELSE 'Expense'
           END AS type
    FROM transactions
    INNER JOIN accounts ON transactions.user_id = accounts.id
    WHERE 1
";

$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (transactions.description LIKE ? 
                OR transactions.category_id LIKE ? 
                OR transactions.amount LIKE ? 
                OR accounts.name LIKE ? 
                OR accounts.email LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, array_fill(0, 5, $searchTerm));
    $types .= "sssss";
}
if (!empty($search_date)) {
    $query .= " AND DATE(transactions.transaction_date) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY transactions.transaction_date DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HTML Rendering -->
<div class="col-md-10 p-4">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">All Users' Transactions</h2>

        <!-- Alert Message -->
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert text-center 
                <?= $_GET['msg'] === 'deleted' ? 'alert-success' : 'alert-danger' ?>">
                <?= $_GET['msg'] === 'deleted' ? 'Transaction deleted successfully!' : 'Failed to delete transaction.' ?>
            </div>
        <?php endif; ?>

        <!-- Search Form -->
        <form method="GET" action="" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by user, title, category..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="search_date" class="form-control form-control-sm" value="<?= htmlspecialchars($search_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
            </div>
            <?php if ($search || $search_date): ?>
            <div class="col-md-2">
                <a href="all_transactions.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="transactionsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['type']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>₹<?= htmlspecialchars($row['amount']) ?></td>
                            <td><?= htmlspecialchars($row['category_id']) ?></td>
                            <td><?= htmlspecialchars(date('m-d-Y', strtotime($row['transaction_date']))) ?></td>
                            <td>
                                <a href="delete_transactions.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this transaction?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">No transaction records found.</div>
        <?php endif; ?>
    </div>
</div>
</div>

<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
