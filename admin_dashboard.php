<?php
// session_start();

include('db.php'); // ✅ Add this line for DB connection

// Check if the user is logged in and is admin (role_id = 1)
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
    header("Location: login.php"); 
    exit();
}

// Admin info
$admin = $_SESSION['user']; // Accessing the session user directly here

// Total Users
$user_query = $conn->query("SELECT COUNT(*) as total_users FROM accounts WHERE role_id = 2");
$user_data = $user_query->fetch_assoc();

// Total Income
$income_query = $conn->query("SELECT SUM(amount) as total_income FROM income");
$income_data = $income_query->fetch_assoc();

// Total Expenses
$expense_query = $conn->query("SELECT SUM(amount) as total_expenses FROM expenses");
$expense_data = $expense_query->fetch_assoc();

// Recent Activities - assuming you have an 'activity_log' table
$activity_query = $conn->query("SELECT activity FROM user_activity ORDER BY created_at DESC LIMIT 5");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
        background: #f4f8fb;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Header Styling */
    .header {
        background: linear-gradient(90deg, #a18cd1 0%, #fbc2eb 100%);
        color: white;
        padding: 18px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .header h4 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
    }
    .header img {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    /* Sidebar Styling */
    .sidebar {
      background: #f5edff;
        color: #444;
        min-height: 100vh;
        padding-top: 20px;
        border-right: 2px solid #ddd;
    }
    .sidebar a {
        color: #444;
        text-decoration: none;
        padding: 12px 20px;
        display: block;
    }
    .sidebar a:hover, .sidebar a.active {
        background-color: #a18cd1;
        color: white;
    }
    .submenu {
        display: none;
        padding-left: 30px;
    }
    /* Footer */
    footer {
      background: linear-gradient(to right, #a18cd1, #fbc2eb);
      color: white;
      text-align: center;
      padding: 10px;
      font-weight: 800;
      letter-spacing: 1px;
    }

    .progress-circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: conic-gradient(#6a11cb 70%, #ccc 0%);
      display: flex;
      justify-content: center;
      align-items: center;
      font-weight: bold;
      color: #6a11cb;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="d-flex align-items-center" style="height:40px;">
    <img src="uploads/pic8.png" alt="Admin" style="height:250%; width:auto; margin-right:15px; object-fit:contain;">
    <h4 class="mb-0">Admin Panel - Personal Finance Management Systems</h4>
  </div>
  <div class="d-flex align-items-center">
    <span class="me-3" style="color:#fff; font-weight:bold;">Welcome, <?= htmlspecialchars($admin['name']) ?></span>
    <?php
    // Profile picture logic
    $profilePic = 'uploads/default.png'; // Default image path
    if (!empty($admin['profile_pic'])) {
        $profilePicPath = 'uploads/' . htmlspecialchars($admin['profile_pic']);
        if (file_exists($profilePicPath)) {
            $profilePic = $profilePicPath;
        }
    }
    ?>
    <!-- Display profile picture -->
    <img src="<?= $profilePic ?>" alt="Profile Picture" class="profile-image" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">
    <a href="logout.php" class="btn btn-sm btn-light text-danger border">Logout</a>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <div class="list-group list-group-flush">
        <!-- Dashboard -->
        <a href="#" onclick="toggleMenu('dashboardMenu')" class="list-group-item list-group-item-action">
          <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <div class="submenu" id="dashboardMenu">
          <a href="admin_dashboard.php" class="list-group-item list-group-item-action ps-5">Dashboard</a>
        </div>

        <!-- Users -->
        <a href="#" onclick="toggleMenu('userMenu')" class="list-group-item list-group-item-action"><i class="fas fa-users me-2"></i> Users</a>
        <div class="submenu" id="userMenu">
          <a href="add_user.php" class="list-group-item list-group-item-action ps-5">Add User</a>
          <a href="manage_user.php" class="list-group-item list-group-item-action ps-5">Manage Users</a>
        </div>

        <a href="#" onclick="toggleMenu('adminMenu')" class="list-group-item list-group-item-action">
  <i class="fas fa-user-shield me-2"></i> Admins
</a>
<div class="submenu" id="adminMenu">
  <a href="add_admin.php" class="list-group-item list-group-item-action ps-5">Add Admin</a>
  <a href="manage_admin.php" class="list-group-item list-group-item-action ps-5">Manage Admins</a>
</div>


        <!-- Income -->
        <a href="#" onclick="toggleMenu('incomeMenu')" class="list-group-item list-group-item-action"><i class="fas fa-wallet me-2"></i> Income</a>
        <div class="submenu" id="incomeMenu">
          <a href="view_incomes.php" class="list-group-item list-group-item-action ps-5">View Income</a>
        </div>

        <!-- Expenses -->
        <a href="#" onclick="toggleMenu('expenseMenu')" class="list-group-item list-group-item-action"><i class="fas fa-money-bill-wave me-2"></i> Expenses</a>
        <div class="submenu" id="expenseMenu">
          <a href="view_expenses.php" class="list-group-item list-group-item-action ps-5">View Expenses</a>
        </div>

        <!-- Transactions -->
        <a href="#" onclick="toggleMenu('transMenu')" class="list-group-item list-group-item-action"><i class="fas fa-exchange-alt me-2"></i> Transactions</a>
        <div class="submenu" id="transMenu">
          <a href="all_transactions.php" class="list-group-item list-group-item-action ps-5">All Transactions</a>
        </div>



        <!-- Budgets -->
        <a href="#" onclick="toggleMenu('budgetMenu')" class="list-group-item list-group-item-action"><i class="fas fa-chart-line me-2"></i> Budgets</a>
        <div class="submenu" id="budgetMenu">
        
          <a href="view_budgets.php" class="list-group-item list-group-item-action ps-5">View Budgets</a>
        </div>


        <a href="#" onclick="toggleMenu('reportsMenu')" class="list-group-item list-group-item-action">
  <i class="fas fa-file-alt me-2"></i> Reports
</a>
<div class="submenu" id="reportsMenu">
  <a href="monthly_report.php" class="list-group-item list-group-item-action ps-5">Monthly Report</a>
</div>

        <!-- Admin Settings -->
        
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-10">
      <div class="card shadow-sm p-4 mt-3">
        <h3 class="mb-4">Admin Dashboard Overview</h3>

        <!-- Dashboard Cards -->
         
       
        <div class="row">
    <div class="col-md-4 mb-3">
        <div class="card bg-light p-3 shadow-sm">
            <h5><i class="fas fa-users"></i> Total Users</h5>
            <h3>$<?php echo number_format($user_data['total_users'], 2); ?></h3>
        </div>
  </div>
  

          <div class="col-md-4 mb-3">
            <div class="card bg-light p-3 shadow-sm">
              <h5><i class="fas fa-wallet"></i> Total Income</h5>
              <h3>$<?php echo number_format($income_data['total_income'], 2); ?></h3>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="card bg-light p-3 shadow-sm">
              <h5><i class="fas fa-money-bill-wave"></i> Total Expenses</h5>
              <h3>$<?php echo number_format($expense_data['total_expenses'], 2); ?></h3>
            </div>
          </div>
        </div>

        <!-- Recent Activities -->
        <div class="card mt-4 shadow-sm">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">Recent Activities</h5>
  </div>
  <div class="card-body">
    <ul class="list-group">
      <li class="list-group-item">Admin added a new user.</li>
      <li class="list-group-item">User Noor Fatima updated his profile.</li>
      <li class="list-group-item">New expense added by Ali.</li>
      <li class="list-group-item">Monthly budget updated.</li>
      <li class="list-group-item">User Dua deleted a transaction.</li>
    </ul>
  </div>
</div>



        <!-- Quick Actions -->
        <div class="mt-4">
          <h5>Quick Actions</h5>
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="card text-center bg-info text-white shadow-sm">
                <div class="card-body">
                  <h6>Add New User</h6>
                  <a href="add_user.php" class="btn btn-light mt-2">Go</a>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card text-center bg-success text-white shadow-sm">
                <div class="card-body">
                  <h6>Record Income</h6>
                  <a href="view_incomes.php" class="btn btn-light mt-2">Go</a>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card text-center bg-danger text-white shadow-sm">
                <div class="card-body">
                  <h6>Record Expense</h6>
                  <a href="view_expenses.php" class="btn btn-light mt-2">Go</a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Admin Panel | Personal Finance Management</p>
</footer>

<!-- Sidebar Toggle Script -->
<script>
  function toggleMenu(id) {
    const menu = document.getElementById(id);
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
  }
</script>

</body>
</html>
