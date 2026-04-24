<?php
include('include.php');
include('db.php');

$user_id = $_SESSION['user_id'];

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$search_date = isset($_GET['search_date']) ? trim($_GET['search_date']) : "";

// Base query
$query = "SELECT * FROM income WHERE user_id = ?";
$params = [$user_id];
$types = "i";

if (!empty($search)) {
    $query .= " AND (source_id LIKE ? OR category_id LIKE ? OR amount LIKE ?)";
    $term = "%$search%";
    array_push($params, $term, $term, $term);
    $types .= "sss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(income_date) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY income_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="col-md-10 p-4">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">My Income</h2>

        <!-- Search Form -->
        <form method="GET" action="" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by source, category, amount..." value="<?= htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="search_date" class="form-control form-control-sm" value="<?= htmlspecialchars($search_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Search</button>
            </div>
            <?php if ($search || $search_date): ?>
            <div class="col-md-2">
                <a href="view_income.php" class="btn btn-sm btn-outline-danger w-100">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <!-- Income Table -->
        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Source</th>
                        <th>Amount</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['source_id']) ?></td>
                        <td>₹<?= htmlspecialchars($row['amount']) ?></td>
                        <td><?= htmlspecialchars($row['category_id']) ?></td>
                        <td><?= date('m-d-Y', strtotime($row['income_date'])) ?></td>
                        <td class="text-center">
                            <a href="edit_income.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-2">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="delete_income.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info text-center" role="alert">No income records found.</div>
        <?php endif; ?>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p class="text-center mt-4">&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
