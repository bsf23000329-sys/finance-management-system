



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Personl Fianance Management Systems</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar a {
      color: #adb5bd;
      padding: 12px 20px;
      display: block;
      text-decoration: none;
      transition: 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #495057;
      color: #fff;
    }
    .sidebar .submenu {
      padding-left: 40px;
      display: none;
    }
    .main-content {
      padding: 30px;
    }
    footer {
      background: #343a40;
      color: white;
      text-align: center;
      padding: 10px 0;
      width: 100%;
    }
    .header {
      background: #212529;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .header .logo {
      font-size: 1.5rem;
      font-weight: bold;
    }
    .profile-menu {
      position: relative;
    }
    .profile-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      color: black;
      border-radius: 5px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      display: none;
      min-width: 150px;
      z-index: 999;
    }
    .profile-dropdown a {
      padding: 10px 15px;
      display: block;
      text-decoration: none;
      color: black;
    }
    .profile-dropdown a:hover {
      background: #f1f1f1;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="logo"><i class="fas fa-bolt text-warning"></i> Focus</div>
  <div class="profile-menu">
    <i class="fas fa-user-circle fa-2x" id="profileIcon" style="cursor:pointer;"></i>
    <div class="profile-dropdown" id="profileDropdown">
      <a href="#">Profile</a>
      <a href="#">Settings</a>
      <a href="loginpage.html">Logout</a>
    </div>
  </div>
</div>

<!-- Page Content -->
<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <a href="#" class="sidebar-link" onclick="toggleMenu('userMenu')">
        <i class="fas fa-user"></i> User
      </a>
      <div id="userMenu" class="submenu">
        <a href="#"onclick="window.open('add_user.php', '_blank', 'width=600,height=600');">Add User</a>
        <a href="#">View Users</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('amountMenu')">
        <i class="fas fa-wallet"></i> Amount
      </a>
      <div id="amountMenu" class="submenu">
        <a href="#">Add Amount</a>
        <a href="#">View Amount</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('transactionMenu')">
        <i class="fas fa-exchange-alt"></i> Transaction
      </a>
      <div id="transactionMenu" class="submenu">
        <a href="#">Add Transaction</a>
        <a href="#">Transaction History</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('budgetMenu')">
        <i class="fas fa-chart-pie"></i> Budget
      </a>
      <div id="budgetMenu" class="submenu">
        <a href="#">Set Budget</a>
        <a href="#">Budget Report</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('incomeMenu')">
        <i class="fas fa-arrow-down"></i> Income
      </a>
      <div id="incomeMenu" class="submenu">
        <a href="#">Add Income</a>
        <a href="#">View Income</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('expenseMenu')">
        <i class="fas fa-arrow-up"></i> Expense
      </a>
      <div id="expenseMenu" class="submenu">
        <a href="#">Add Expense</a>
        <a href="#">View Expenses</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 main-content">
      <h2><i class="fas fa-gauge"></i> Personl Fianance Management Systems</h2>
      <p>Welcome to your personal finance dashboard. Select a section from the left to manage your data.</p>

    <!-- Replacing images with info cards -->
<div class="row text-center">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
        <h5>Total Income</h5>
        <p class="text-muted">$12,500</p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-coins fa-2x text-warning mb-2"></i>
        <h5>Total Expenses</h5>
        <p class="text-muted">$7,300</p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
        <h5>Remaining Budget</h5>
        <p class="text-muted">$5,200</p>
      </div>
    </div>
  </div>
</div>

<!-- Quick Finance Entry Form -->
<div class="card mt-5 shadow-sm">
  <div class="card-header bg-success text-white">
    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Quick Finance Entry</h5>
  </div>
  <div class="card-body">
    <form action="save_entry.php" method="POST">
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="date" class="form-label">Date</label>
          <input type="date" name="date" class="form-control" id="date" required>
        </div>
        <div class="col-md-4">
          <label for="type" class="form-label">Type</label>
          <select name="type" id="type" class="form-select" required>
            <option value="Income">Income</option>
            <option value="Expense">Expense</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="category" class="form-label">Category</label>
          <input type="text" name="category" class="form-control" id="category" placeholder="e.g. Salary, Food" required>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="amount" class="form-label">Amount</label>
          <input type="number" name="amount" class="form-control" id="amount" required>
        </div>
        <div class="col-md-6">
          <label for="note" class="form-label">Note</label>
          <input type="text" name="note" class="form-control" id="note" placeholder="Optional">
        </div>
      </div>
      <button type="submit" class="btn btn-success w-100">Save Entry</button>
    </form>
  </div>
</div>



  </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Focus Finance Dashboard | All Rights Reserved</p>
</footer>

<!-- JS Scripts -->
<script>
  function toggleMenu(id) {
    const menu = document.getElementById(id);
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

  // Profile dropdown
  document.getElementById("profileIcon").addEventListener("click", function () {
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
  });

  // Click outside to close profile menu
  document.addEventListener("click", function(event) {
    const profileIcon = document.getElementById("profileIcon");
    const dropdown = document.getElementById("profileDropdown");
    if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
      dropdown.style.display = "none";
    }
  });
</script>

</body>
</html>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Personl Fianance Management Systems</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar a {
      color: #adb5bd;
      padding: 12px 20px;
      display: block;
      text-decoration: none;
      transition: 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #495057;
      color: #fff;
    }
    .sidebar .submenu {
      padding-left: 40px;
      display: none;
    }
    .main-content {
      padding: 30px;
    }
    footer {
      background: #343a40;
      color: white;
      text-align: center;
      padding: 10px 0;
      width: 100%;
    }
    .header {
      background: #212529;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .header .logo {
      font-size: 1.5rem;
      font-weight: bold;
    }
    .profile-menu {
      position: relative;
    }
    .profile-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      color: black;
      border-radius: 5px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      display: none;
      min-width: 150px;
      z-index: 999;
    }
    .profile-dropdown a {
      padding: 10px 15px;
      display: block;
      text-decoration: none;
      color: black;
    }
    .profile-dropdown a:hover {
      background: #f1f1f1;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="logo"><i class="fas fa-bolt text-warning"></i> Focus</div>
  <div class="profile-menu">
    <i class="fas fa-user-circle fa-2x" id="profileIcon" style="cursor:pointer;"></i>
    <div class="profile-dropdown" id="profileDropdown">
      <a href="#">Profile</a>
      <a href="#">Settings</a>
      <a href="loginpage.html">Logout</a>
    </div>
  </div>
</div>

<!-- Page Content -->
<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <a href="#" class="sidebar-link" onclick="toggleMenu('userMenu')">
        <i class="fas fa-user"></i> User
      </a>
      <div id="userMenu" class="submenu">
        <a href="#"onclick="window.open('add_user.php', '_blank', 'width=600,height=600');">Add User</a>
        <a href="#">View Users</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('amountMenu')">
        <i class="fas fa-wallet"></i> Amount
      </a>
      <div id="amountMenu" class="submenu">
        <a href="#">Add Amount</a>
        <a href="#">View Amount</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('transactionMenu')">
        <i class="fas fa-exchange-alt"></i> Transaction
      </a>
      <div id="transactionMenu" class="submenu">
        <a href="#">Add Transaction</a>
        <a href="#">Transaction History</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('budgetMenu')">
        <i class="fas fa-chart-pie"></i> Budget
      </a>
      <div id="budgetMenu" class="submenu">
        <a href="#">Set Budget</a>
        <a href="#">Budget Report</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('incomeMenu')">
        <i class="fas fa-arrow-down"></i> Income
      </a>
      <div id="incomeMenu" class="submenu">
        <a href="#">Add Income</a>
        <a href="#">View Income</a>
      </div>

      <a href="#" class="sidebar-link" onclick="toggleMenu('expenseMenu')">
        <i class="fas fa-arrow-up"></i> Expense
      </a>
      <div id="expenseMenu" class="submenu">
        <a href="#">Add Expense</a>
        <a href="#">View Expenses</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 main-content">
      <h2><i class="fas fa-gauge"></i> Personl Fianance Management Systems</h2>
      <p>Welcome to your personal finance dashboard. Select a section from the left to manage your data.</p>

    <!-- Replacing images with info cards -->
<div class="row text-center">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
        <h5>Total Income</h5>
        <p class="text-muted">$12,500</p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-coins fa-2x text-warning mb-2"></i>
        <h5>Total Expenses</h5>
        <p class="text-muted">$7,300</p>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
        <h5>Remaining Budget</h5>
        <p class="text-muted">$5,200</p>
      </div>
    </div>
  </div>
</div>

<!-- Quick Finance Entry Form -->
<div class="card mt-5 shadow-sm">
  <div class="card-header bg-success text-white">
    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Quick Finance Entry</h5>
  </div>
  <div class="card-body">
    <form action="save_entry.php" method="POST">
      <div class="row mb-3">
        <div class="col-md-4">
          <label for="date" class="form-label">Date</label>
          <input type="date" name="date" class="form-control" id="date" required>
        </div>
        <div class="col-md-4">
          <label for="type" class="form-label">Type</label>
          <select name="type" id="type" class="form-select" required>
            <option value="Income">Income</option>
            <option value="Expense">Expense</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="category" class="form-label">Category</label>
          <input type="text" name="category" class="form-control" id="category" placeholder="e.g. Salary, Food" required>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="amount" class="form-label">Amount</label>
          <input type="number" name="amount" class="form-control" id="amount" required>
        </div>
        <div class="col-md-6">
          <label for="note" class="form-label">Note</label>
          <input type="text" name="note" class="form-control" id="note" placeholder="Optional">
        </div>
      </div>
      <button type="submit" class="btn btn-success w-100">Save Entry</button>
    </form>
  </div>
</div>



  </div>
</div>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Focus Finance Dashboard | All Rights Reserved</p>
</footer>

<!-- JS Scripts -->
<script>
  function toggleMenu(id) {
    const menu = document.getElementById(id);
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

  // Profile dropdown
  document.getElementById("profileIcon").addEventListener("click", function () {
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
  });

  // Click outside to close profile menu
  document.addEventListener("click", function(event) {
    const profileIcon = document.getElementById("profileIcon");
    const dropdown = document.getElementById("profileDropdown");
    if (!profileIcon.contains(event.target) && !dropdown.contains(event.target)) {
      dropdown.style.display = "none";
    }
  });
</script>

</body>
</html>
