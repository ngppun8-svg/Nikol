<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    .full-height {
      height: 100%;
    }
    .dashboard {
      background-color: #f8f9fa;
    }
    .dashboard h4 {
      font-weight: 600;
    }
    .dashboard .nav-link {
      color: #333;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .dashboard .nav-link:hover {
      background-color: #e9ecef;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container-fluid h-100">
    <div class="row full-height">
      
      <div class="col-12 col-lg-4 dashboard border-end d-flex flex-column p-4">
        <h4 class="mb-4">Dashboard</h4>
        <nav class="nav flex-column">
          <a href="#" class="nav-link active">
            <i class="bi bi-speedometer2"></i>
            Overview
          </a>
          <a href="#" class="nav-link">
            <i class="bi bi-bar-chart"></i>
            Reports
          </a>
          <a href="#" class="nav-link">
            <i class="bi bi-gear"></i>
            Settings
          </a>
          <a href="#" class="nav-link">
            <i class="bi bi-person-circle"></i>
            Profile
          </a>
        </nav>
        <div class="mt-auto">
          <button class="btn btn-primary w-100 mb-2">+ New Item</button>
          <button class="btn btn-outline-secondary w-100">Logout</button>
        </div>
      </div>

      
      <div class="col-12 col-lg-8 d-flex align-items-center justify-content-center p-4">
        <div>
          <h4>Lorem Ipsum</h4>
          <p>
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum et luctus libero. Nulla facilisi. Donec vel sem ac augue euismod fermentum. Sed pretium eros ac nunc ultricies, a commodo massa luctus.
          </p>
          <p>
            Quisque tincidunt, tortor vel placerat sodales, metus lorem faucibus lorem, vitae ullamcorper velit risus sed risus.
          </p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>