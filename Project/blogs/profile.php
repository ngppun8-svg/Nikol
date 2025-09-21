<?php
session_start();

// Protect page
if (!isset($_SESSION['name'])) {
    header("Location: ../register.php");
    exit();
}
include('../DB.php');

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$password = $_SESSION['password'];
$success = "";

$sql = "SELECT * FROM user WHERE email='$email'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$ID = $row["ID"];
$name = $row["name"];
$email = $row["email"];
$password = $row["password"];

// print_r($row); // debug if needed

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($password) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $sql1 = "UPDATE user SET name='$name', email='$email', password='$password' WHERE ID='$ID'";
        $result1 = $conn->query($sql1);

        if ($result1 === TRUE) {
            $success = "Successfully updated";
            $_SESSION["name"] = $name;
            $_SESSION["email"] = $email;
            $_SESSION["password"] = $password;
        } else {
            $success = "Update failed: " . $conn->error;
        }
    } else {
        $success = "Please fill all fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            background: #f0f2f5;
        }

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
    </style>
</head>

<body class="bg-light">

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">My Dashboard</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Hello, <?php echo htmlspecialchars($name); ?> 👋</span>
                <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <?php include "./sidebar_profile.php"; ?>

            <!-- Main Content -->

            <main class="col-12 col-lg-9 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0">My Profile</h2>
                    <a href="../dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card shadow-sm p-4">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>"
                                class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                                class="form-control">
                        </div>

                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                value="<?php echo htmlspecialchars($password); ?>" class="form-control">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="showPassword"
                                    onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                                <label class="form-check-label" for="showPassword">Show Password</label>
                            </div>
                        </div>

                        <!-- <a href="./profile_edit.php" class="btn btn-primary w-100">
                            <i class="bi bi-pencil"></i> Edit
                        </a> -->
                        <button type="submit" class="btn btn-primary w-100">
                            Edit Profile
                        </button>

                        <div>
                            <p><?php echo $success ?></p>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>