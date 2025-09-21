<?php
session_start();
if (!isset($_SESSION['name'])) {
  header('Location: ./login.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Stylish Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: "Inter", sans-serif;
      background: #f0f2f5;
    }

    /* Sidebar */
    .sidebar {
      background: linear-gradient(180deg, #4e54c8, #8f94fb);
      color: #fff;
      min-height: 100vh;
      padding: 2rem 1rem;
    }

    .sidebar h4 {
      font-weight: 700;
      margin-bottom: 2rem;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: rgba(255, 255, 255, 0.2);
    }

    /* Cards */
    .card {
      border: none;
      border-radius: 1rem;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top ">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">MyDashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#"><i class="bi bi-house"></i> Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="./blogs/index.php"><i class="bi bi-journal-text"></i> Blogs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><i class="bi bi-gear"></i> Settings</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> Account
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="./blogs/profile.php">Profile</a></li>
              <li><a class="dropdown-item" href="#">Notifications</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="./logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">

      <!-- Sidebar -->
      <nav class="col-lg-3 d-none d-lg-block sidebar">
        <h4>Stylish Dashboard</h4>
        <nav class="nav flex-column mb-4">
          <a href="#" class="active mb-2">
            <i class="bi bi-house-door"></i> Home
          </a>
          <a href="./blogs/index.php">
            <i class="bi bi-journal-text"></i> Blogs
          </a>
          <a href="./blogs/profile.php" class="mt-2">
                <i class="bi bi-person-badge"></i> Profile
            </a>
        </nav>
        <a href="./logout.php"
          class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </nav>

      <!-- Main Content -->
      <main class="col-12 col-lg-9 p-4">
        <!-- Metric Cards -->
        <div class="row mb-4">
          <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card p-3">
              <h6 class="text-secondary">Total Users</h6>
              <h3>1,245</h3>
              <i class="bi bi-people text-primary fs-3"></i>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card p-3">
              <h6 class="text-secondary">Revenue</h6>
              <h3>$12,345</h3>
              <i class="bi bi-currency-dollar text-success fs-3"></i>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card p-3">
              <h6 class="text-secondary">Orders</h6>
              <h3>245</h3>
              <i class="bi bi-cart text-warning fs-3"></i>
            </div>
          </div>
          <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card p-3">
              <h6 class="text-secondary">Feedback</h6>
              <h3>56</h3>
              <i class="bi bi-chat-left-text text-danger fs-3"></i>
            </div>
          </div>
        </div>

        <!-- Welcome Card -->
        <div class="card mb-4 p-4">
          <h5>Welcome Back!</h5>
          <p>Monitor your metrics, manage reports, and customize settings. Everything looks modern and stylish, fully
            responsive, and requires no JavaScript.</p>
        </div>

        <!-- Activities and Quick Actions -->
        <div class="row">
          <div class="col-12 col-md-6 mb-3">
            <div class="card p-3">
              <h6>Recent Activities</h6>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">User John signed up</li>
                <li class="list-group-item">Order #245 processed</li>
                <li class="list-group-item">New feedback received</li>
              </ul>
            </div>
          </div>
          <div class="col-12 col-md-6 mb-3">
            <div class="card p-3">
              <h6>Quick Actions</h6>
              <button class="btn btn-primary w-100 mb-2">Add New User</button>
              <button class="btn btn-secondary w-100 mb-2">Generate Report</button>
              <button class="btn btn-outline-secondary w-100">Settings</button>
            </div>
          </div>
        </div>

      </main>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
