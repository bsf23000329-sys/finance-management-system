<?php

session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$admin = $_SESSION['admin'];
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

    .header {
      background: linear-gradient(90deg, #a18cd1 0%, #fbc2eb 100%);
      color: white;
      padding: 18px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .sidebar {
      background: #f5edff;
      color: #444;
      min-height: 100vh;
      padding-top: 20px;
      border-right: 2px solid #ddd;
    }

    .submenu {
      display: none;
      padding-left: 30px;
    }

    footer {
      background: transparent;
      color: #888;
      text-align: center;
      padding: 12px;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <div class="d-flex align-items-center">
    <img src="https://img.icons8.com/color/48/admin-settings-male.png" alt="Admin" style="height:40px; margin-right:15px;">
    <h4 class="mb-0">Admin Panel - Personal Finance Management Systems</h4>
  </div>
  <div class="d-flex align-items-center">
    <span class="me-3">Welcome, <?= htmlspecialchars($admin['name']) ?></span>
    <a href="logout.php" class="btn btn-sm btn-light text-danger border">Logout</a>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <div class="list-group list-group-flush">
        <!-- Dashboard Link -->
        <a href="admin_dashboard.php" class="list-group-item list-group-item-action active">
          <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <!-- Other Sidebar Items -->
        <!-- (Rest of your sidebar code remains the same as in the original code) -->
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-10">
      <div class="card shadow-sm p-4 mt-3">
        <h3 class="mb-4">Admin Dashboard Overview</h3>
        <div class="row">
          <div class="col-md-4">
            <div class="card bg-light p-3">
              <h5><i class="fas fa-users"></i> Total Users</h5>
              <p>20</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-light p-3">
              <h5><i class="fas fa-wallet"></i> Total Income</h5>
              <p>$50,000</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card bg-light p-3">
              <h5><i class="fas fa-money-bill-wave"></i> Total Expenses</h5>
              <p>$35,000</p>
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
