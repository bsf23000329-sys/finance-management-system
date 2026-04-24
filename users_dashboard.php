<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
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
      color: black;
      padding: 18px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(245, 240, 240, 0.1);
    }
    .header h4 {
      margin: 0;
      color: #fff;
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    /* Sidebar */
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
      transition: all 0.2s;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #a18cd1;
      color: white;
    }
    .submenu {
      display: none;
      padding-left: 30px;
    }

    /* Main Content */
    .main-content {
      padding: 20px;
      background-color: #ffffff;
    }
    .card-hover:hover {
      transform: scale(1.02);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    /* Footer */
    footer {
      background: linear-gradient(to right, #a18cd1, #fbc2eb);
      color: white;
      text-align: center;
      padding: 14px;
      font-weight: 500;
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
    <img src="uploads/pic7.png" alt="Admin" style="height:200%; width:auto; margin-right:15px; object-fit:contain;">
    <h4 class="mb-0"> Personal Finance Management Systems</h4>
</div>
 
  <div class="d-flex align-items-center">
    <span class="me-3" style="color:#fff; font-weight:bold;">Welcome, <?= htmlspecialchars($user['name']) ?></span>
    
    <?php
            $profilePic = !empty($user['profile_pic']) ? 'uploads/' . htmlspecialchars($user['profile_pic']) : 'uploads/default.png';
            if (!file_exists($profilePic)) {
                $profilePic = 'uploads/default.png';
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


                <a href="#" onclick="toggleMenu('dashboardMenu')" class="list-group-item list-group-item-action">
  <i class="fas fa-tachometer-alt me-2"></i> Dashboard
</a>
<div class="submenu" id="dashboardMenu">
  <a href="users_dashboard.php" class="list-group-item list-group-item-action ps-5">Dashboard</a>
</div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('userMenu')"><i class="fas fa-user me-2"></i> User</a>
                    <div id="userMenu" class="submenu">
                       
                        <a href="view_user.php" class="list-group-item ps-5">View User</a>
                    </div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('incomeMenu')"><i class="fas fa-wallet me-2"></i> Income</a>
                    <div id="incomeMenu" class="submenu">
                        <a href="add_income.php" class="list-group-item ps-5">Add Income</a>
                        <a href="view_income.php" class="list-group-item ps-5">View Income</a>
                    </div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('expenseMenu')"><i class="fas fa-arrow-up me-2"></i> Expense</a>
                    <div id="expenseMenu" class="submenu">
                        <a href="add_expense.php" class="list-group-item ps-5">Add Expense</a>
                        <a href="view_expense.php" class="list-group-item ps-5">View Expenses</a>
                    </div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('budgetMenu')"><i class="fas fa-chart-pie me-2"></i> Budget</a>
                    <div id="budgetMenu" class="submenu">
                        <a href="set_budget.php" class="list-group-item ps-5">Set Budget</a>
                        <a href="view_budget.php" class="list-group-item ps-5">View  Budget</a>
                    </div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('transactionMenu')"><i class="fas fa-exchange-alt me-2"></i> Transactions</a>
                    <div id="transactionMenu" class="submenu">
                        <a href="add_transaction.php" class="list-group-item ps-5">Add Transaction</a>
                        <a href="view_transaction.php" class="list-group-item ps-5">View History</a>
                    </div>
                    <a href="#" class="list-group-item" onclick="toggleMenu('profileMenu')"><i class="fas fa-user-circle me-2"></i> Profile</a>
                    <div id="profileMenu" class="submenu">
                        <a href="view_profile.php" class="list-group-item ps-5">View Profile</a>

                    </div>
                </div>
            </div>


   

    <!-- Main Content -->
    <div class="col-md-10 main-content">
      <div class="row mb-4">
      <h3 class="mb-4">Welcome to Your Finance </h3>
        <div class="col-md-3">
          <div class="card p-3 bg-light card-hover">
            <h6>Total Income</h6>
            <h5 class="text-success">$5,000</h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-light card-hover">
            <h6>Total Expenses</h6>
            <h5 class="text-danger">$3,200</h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-light card-hover">
            <h6>Budget</h6>
            <h5 class="text-primary">$4,000</h5>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-light card-hover">
            <h6>Savings</h6>
            <h5 class="text-info">$1,800</h5>
          </div>
        </div>
      </div>

      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card p-3 bg-white shadow-sm card-hover">
            <h6>Recent Transactions</h6>
            <ul class="list-group list-group-flush">
              <li class="list-group-item">Salary Credited - $3,000</li>
              <li class="list-group-item">Groceries - $200</li>
              <li class="list-group-item">Rent - $1,000</li>
            </ul>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card p-3 bg-white shadow-sm card-hover">
            <h6>Financial Tips</h6>
            <ul>
              <li>Set a monthly budget</li>
              <li>Track daily expenses</li>
              <li>Save at least 20% of income</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card p-3 bg-white shadow-sm card-hover">
            <h6>Spending by Category</h6>
            <ul class="list-group list-group-flush">
              <li class="list-group-item">Food - 25%</li>
              <li class="list-group-item">Rent - 40%</li>
              <li class="list-group-item">Utilities - 15%</li>
              <li class="list-group-item">Others - 20%</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 d-flex justify-content-center align-items-center">
          <div class="progress-circle">70%</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Personal Finance Management | All Rights Reserved</p>
</footer>

<script>
  function toggleMenu(id) {
    var menu = document.getElementById(id);
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }
</script>

</body>
</html>
