<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ./register.php');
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

        }
        
        
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">MyDashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../dashboard.php"><i class="bi bi-house"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="./index.php"><i class="bi bi-journal-text"></i> Blogs</a>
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
                            <li>
                                <hr class="dropdown-divider">
                            </li>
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
            <?php include "./sidebar.php"; ?>


            <!-- Main Content -->
            <main class="col-12 col-lg-9 p-4">
                <div class="card shadow-sm border rounded">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h3 class="h5 mb-0">All Blogs</h3>
                        <a href="./add.php" class="btn btn-primary d-flex align-items-center">
                            <i class="bi bi-plus me-2"></i>
                            Add Blog
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Author</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>

                            
                            <tbody>
                                <?php
                                include "../DB.php";

                                $sql = "SELECT * FROM blogs";
                                $result = $conn->query($sql);
                                $i = 1;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td>
                                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Image"
                                                        style="width:60px; height:60px; object-fit:cover; border-radius:8px;">  
                                            </td>

                                            <td><?php echo htmlspecialchars($row['Title']); ?></td>
                                            <td><?php echo htmlspecialchars($row['Description']); ?></td>
                                            <td><?php echo htmlspecialchars($row['Author']); ?></td>
                                            <td><?php echo htmlspecialchars($row['Date']); ?></td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $row['ID']; ?>"
                                                    class="btn btn-sm btn-warning me-2">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <a href="delete.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this blog?');">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                        <?php $i++;
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No blogs found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>
                    


                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <p class="mb-0 small text-muted">Showing results</p>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-1">Previous</button>
                            <button class="btn btn-sm btn-primary">Next</button>
                        </div>
                    </div>
                </div>
            </main>


        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>