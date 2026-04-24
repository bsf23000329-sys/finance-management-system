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
  </div>
  </div>
    <script>
  function toggleMenu(menuId) {
    var menu = document.getElementById(menuId);
    if (menu.style.display === "block") {
      menu.style.display = "none";
    } else {
      menu.style.display = "block";
    }
  }
</script>


