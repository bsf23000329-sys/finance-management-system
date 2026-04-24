<?php
include('include.php');
include('db.php');

$user_id = $_SESSION['user_id']; 

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$search_date = isset($_GET['search_date']) ? trim($_GET['search_date']) : "";

// Base query
$query = "SELECT * FROM expenses WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $query .= " AND (category_id LIKE ? OR description LIKE ? OR amount LIKE ?)";
    $term = "%$search%";
    array_push($params, $term, $term, $term);
    $types .= "sss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(date) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Alert Messages -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') { ?>
  <div class="alert alert-success text-center">Expense deleted successfully!</div>
<?php } elseif (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
  <div class="alert alert-danger text-center">Failed to delete expense.</div>
<?php } ?>

<div class="col-md-10 p-4">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">My Expenses</h2>

        <!-- Search Form -->
        <form method="GET" action="" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by category, description, amount..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="search_date" class="form-control form-control-sm" value="<?= htmlspecialchars($search_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
            </div>
            <?php if ($search || $search_date): ?>
            <div class="col-md-2">
                <a href="view_expense.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <!-- Expense Table -->
        <?php
        if ($result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-hover align-middle">';
            echo '<thead class="table-primary">';
            echo '<tr>';
            echo '<th>#</th>';
            echo '<th>Category</th>';
            echo '<th>Amount</th>';
            echo '<th>Description</th>';
            echo '<th>Date</th>';
            echo '<th class="text-center">Actions</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td><span class="badge bg-info text-dark">' . htmlspecialchars($row['category_id']) . '</span></td>';
                echo '<td><span class="badge bg-success">₹' . htmlspecialchars($row['amount']) . '</span></td>';
                echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                echo '<td><span class="badge bg-light text-dark">' . date('m-d-Y', strtotime($row['date'])) . '</span></td>';
                echo '<td class="text-center">';
                echo '<a href="edit_expense.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>';
                echo '<a href="delete_expense.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this expense?\');"><i class="bi bi-trash"></i> Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info text-center" role="alert">No expenses found. Start adding now!</div>';
        }
        ?>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
