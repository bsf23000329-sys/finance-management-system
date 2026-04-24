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
  <title>Personal Finance Dashboard</title>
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
    }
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
      <img src="https://img.icons8.com/fluency/48/money.png" alt="Logo" style="height:40px; margin-right:15px;">
      <h4 class="mb-0">Personal Finance Dashboard</h4>
    </div>
    <div class="d-flex align-items-center">
      <span class="me-3">Welcome, <?= htmlspecialchars($user['name']) ?></span>
      <a href="logout.php" class="btn btn-sm btn-light text-danger border">Logout</a>
    </div>
  </div>
