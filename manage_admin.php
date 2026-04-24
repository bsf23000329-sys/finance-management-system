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

$query = "SELECT * FROM accounts WHERE role_id = 1";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR dob LIKE ? OR phone LIKE ? OR gender LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, array_fill(0, 5, $searchTerm));
    $types .= "sssss";
}

if (!empty($search_date)) {
    $query .= " AND DATE(created_at) = ?";
    $params[] = $search_date;
    $types .= "s";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Alert Messages -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') { ?>
  <div class="alert alert-success text-center">Admin deleted successfully!</div>
<?php } elseif (isset($_GET['msg']) && $_GET['msg'] == 'failed') { ?>
  <div class="alert alert-danger text-center">Failed to delete admin.</div>
<?php } ?>

<div class="col-md-10 p-4">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">Manage Admins</h2>

        <!-- Search Form -->
        <form method="GET" action="" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email, phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="search_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars($search_date); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Search</button>
            </div>
            <?php if ($search || $search_date): ?>
            <div class="col-md-2">
                <a href="manage_admin.php" class="btn btn-outline-danger btn-sm w-100">Reset</a>
            </div>
            <?php endif; ?>
        </form>

        <!-- Admin Table -->
        <?php
        if ($result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-hover align-middle" id="adminTable">';
            echo '<thead class="table-primary">';
            echo '<tr>';
            echo '<th>#</th>';
            echo '<th>Name</th>';
            echo '<th>Email</th>';
            echo '<th>Date of Birth</th>';
            echo '<th>Phone</th>';
            echo '<th>Gender</th>';
            echo '<th>Profile Picture</th>';
            echo '<th>Created At</th>';
            echo '<th class="text-center">Actions</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';

            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<th scope="row">' . $row['id'] . '</th>';
                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo '<td>' . htmlspecialchars($row['dob']) . '</td>';
                echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                echo '<td>' . htmlspecialchars($row['gender']) . '</td>';
                echo '<td><img src="uploads/' . htmlspecialchars($row['profile_pic']) . '" width="50" height="50" alt="Profile Picture"></td>';
                echo '<td>' . htmlspecialchars(date('m-d-Y', strtotime($row['created_at']))) . '</td>';
                echo '<td class="text-center">';
                echo '<a href="edit_admin.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>';
                echo '<a href="delete_admin.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this admin?\');"><i class="bi bi-trash"></i> Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info text-center" role="alert">No admins found.</div>';
        }
        ?>
    </div>
</div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>
