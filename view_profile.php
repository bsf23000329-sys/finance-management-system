<?php
// session_start();
include('include.php');
include('db.php'); // DB connection file include

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user_id from session
$user_id = $_SESSION['user_id']; 

// Fetch user data from accounts table based on user_id
$sql = "SELECT * FROM accounts WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    echo "<p>User not found!</p>";
    exit();
}
?>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .profile-card {
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 50px;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        h3, h4 {
            font-family: 'Arial', sans-serif;
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
            border: none;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>


<div class="col-md-10 p-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="profile-card text-center">
                    <h3 class="mb-4 text-primary">My Profile</h3>

                    <?php
            $profilePic = !empty($user['profile_pic']) ? 'uploads/' . htmlspecialchars($user['profile_pic']) : 'uploads/default.png';
            if (!file_exists($profilePic)) {
                $profilePic = 'uploads/default.png';
            }
            ?>
<!-- Display profile picture -->
<img src="<?= $profilePic . '?t=' . time(); ?>" alt="Profile Picture" class="profile-image" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-right: 10px;">

                    <h4 class="mt-3"><?= htmlspecialchars($user['name']) ?></h4>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>

                    <div class="mt-4">
                        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
                        <p><strong>Gender:</strong> <?= htmlspecialchars($user['gender']) ?></p>
                        <p><strong>Date of Birth:</strong> <?= htmlspecialchars($user['dob']) ?></p>
                        <p><strong>Registered On:</strong> <?= htmlspecialchars($user['created_at']) ?></p>
                    </div>

                    <!-- Edit Profile Button -->
                    <a href="edit_profile.php" class="btn btn-primary mt-3">Edit Profile</a>

                    <!-- Back to Dashboard Button -->
                    <a href="users_dashboard.php" class="btn btn-back mt-3 ms-2">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

<!-- Search Script -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    var input = this.value.toLowerCase();
    var rows = document.querySelectorAll('#transactionTable tbody tr');

    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
});
</script>













