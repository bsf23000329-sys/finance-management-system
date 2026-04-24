<?php
include('include.php');
include('db.php');

// Fetch all users with role 'user'
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Query for fetching only users with role 'user'
if ($search != "") {
    $query = "SELECT * FROM accounts WHERE role_id = 2 AND (name LIKE ? OR email LIKE ? OR dob LIKE ? OR phone LIKE ? OR gender LIKE ? ) ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $searchTerm = "%$search%";
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
} else {
    $query = "SELECT * FROM accounts WHERE role_id = 2 ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<div class="col-md-10 p-4">
    <div class="container mt-5">
        
        <div class="card border-0 shadow-lg rounded-4 p-4 bg-light">
        <h2 class="text-center fw-bold text-primary mb-4"><i class="bi bi-people-fill"></i> All Registered Users</h2>

            <!-- Removed Search Box as per request -->
            
            <?php
            if ($result->num_rows > 0) {
                echo '<div class="table-responsive">';
                echo '<table class="table table-hover align-middle">';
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
                    echo '<td>' . htmlspecialchars(date('d-m-Y', strtotime($row['created_at']))) . '</td>';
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
        

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

