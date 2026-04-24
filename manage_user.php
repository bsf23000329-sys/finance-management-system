<?php
include('includes.php');
include('db.php');

// Handle search inputs
$search_text = isset($_GET['search_text']) ? $_GET['search_text'] : '';
$search_date = isset($_GET['search_date']) ? $_GET['search_date'] : '';

// Prepare the query based on search conditions
if ($search_text != "" || $search_date != "") {
    $query = "SELECT * FROM accounts WHERE role_id = 2 AND (1=1";

    $params = [];
    $types = "";

    if ($search_text != "") {
        $query .= " AND (name LIKE ? OR email LIKE ? OR dob LIKE ? OR phone LIKE ? OR gender LIKE ?)";
        $searchTerm = "%$search_text%";
        array_push($params, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $types .= "sssss";
    }

  if ($search_date != "") {
    // Date formatted as 'yyyy-mm-dd' (input[type="date"] format)
    $query .= " AND DATE(created_at) = ?";
    array_push($params, $search_date);
    $types .= "s";
}

    $query .= ") ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);

} else {
    $query = "SELECT * FROM accounts WHERE role_id = 2 ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Search Form with Reset Button in One Row -->
<div class="col-md-10 p-4">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center text-primary mb-4">Manage Users</h2>
        <!-- Table to display users -->
<div class="mb-4">
    <form method="GET" action="" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="search_text" class="form-control form-control-sm" placeholder="Search by name, email, gender..." value="<?php echo htmlspecialchars($search_text); ?>">
        </div>
        <div class="col-md-3">
            <!-- Date picker (Calendar) -->
            <input type="date" name="search_date" class="form-control form-control-sm"
                value="<?php echo htmlspecialchars($search_date); ?>" 
                max="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100">Search</button>
        </div>
        <!-- Reset Button (Visible only if search has been made) -->
        <?php if ($search_text || $search_date): ?>
        <div class="col-md-3">
            <a href="manage_user.php" class="btn btn-outline-danger btn-sm w-100">Reset</a>
        </div>
        <?php endif; ?>
    </form>
</div>

<!-- Results Table -->

        <?php
        if ($result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-hover align-middle" id="userTable">';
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
                echo '<td>' . htmlspecialchars(date('m-d-Y', strtotime($row["created_at"]))) . '</td>';

                echo '<td class="text-center">';
                echo '<a href="edit_user.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>';
                echo '<a href="delete_user.php?id=' . $row['id'] . '" class="btn btn-sm btn-outline-danger" onclick="return confirm(\'Are you sure you want to delete this user?\');"><i class="bi bi-trash"></i> Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info text-center" role="alert">No users found.</div>';
        }
        ?>
    </div>
</div>
</div>

<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

