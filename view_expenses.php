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

$query = "SELECT expenses.*, accounts.name, accounts.email 
          FROM expenses 
          INNER JOIN accounts ON expenses.user_id = accounts.id 
          WHERE 1";

$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (expenses.description LIKE ? 
                OR expenses.category_id LIKE ? 
                OR expenses.amount LIKE ? 
                OR accounts.name LIKE ? 
                OR expenses.date LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, array_fill(0, 5, $searchTerm));
    $types .= "sssss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(expenses.date) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY expenses.date DESC";
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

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
        <h2 class="text-center text-primary mb-4">All Users' Expenses</h2>

        <!-- Search Form -->
        <form method="GET" action="" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by user, category, amount..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="search_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars($search_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
            </div>
            <?php if ($search || $search_date): ?>
            <div class="col-md-2">
                <a href="view_expenses.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <!-- Expense Table -->
        <?php
        if ($result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-hover align-middle" id="expenseTable">';
            echo '<thead class="table-primary">';
            echo '<tr>';
            echo '<th>#</th>';
            echo '<th>User Name</th>';
            echo '<th>Email</th>';
            echo '<th>Description</th>';
            echo '<th>Amount</th>';
            echo '<th>Category</th>';
            echo '<th>Date</th>';
            echo '<th>Action</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                echo '<td>₹' . htmlspecialchars($row['amount']) . '</td>';
                echo '<td>' . htmlspecialchars($row['category_id']) . '</td>';
                echo '<td>' . date('m-d-Y', strtotime($row['date'])) . '</td>';
                echo '<td>';
                echo '<a href="delete_expenses.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this expense?\')">Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info text-center" role="alert">No expense records found.</div>';
        }
        ?>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
