<?php
session_start();
if (!isset($_SESSION['name'])) {
    header('Location: ../login.php');
    exit();
}
include "../DB.php";

// Initialize variables
$image = $title = $description = $author = $date = '';
$imageerror = $titleerror = $descriptionerror = $authorerror = $dateerror = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $author = htmlspecialchars($_POST['author']);
    $date = htmlspecialchars($_POST['date']);

    $image = $_FILES['image'];
    $filename = $image['name'];
    $filepath = 'uploads/' . $filename;

    // Validate inputs
    if (empty($title))
        $titleerror = '*Title required';
    if (empty($description))
        $descriptionerror = '*Description required';
    if (empty($author))
        $authorerror = '*Author required';
    if (empty($date))
        $dateerror = '*Date required';
    if (empty($filename))
        $imageerror = '*Image required';

    if (!$titleerror && !$descriptionerror && !$authorerror && !$dateerror && !$imageerror) {
        if (move_uploaded_file($image['tmp_name'], $filepath)) {
            $sql = "INSERT INTO blogs (Title, Description, Author, Date,image) VALUES ('$title','$description','$author','$date','$filepath')";
            if ($conn->query($sql) === TRUE) {
                header('Location: ./index.php');
                exit();
            } else {
                echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Blog - Dashboard</title>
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

<body class="bg-light">

    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <?php include './sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column">
            <!-- Header -->
            <header
                class="bg-white shadow-sm border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 mb-1">Add Blog</h2>
                    <p class="text-muted mb-0">Create a new blog post</p>
                </div>
                <a href="./index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </header>

            <!-- Main Content Area -->
            <main class="flex-grow-1 overflow-auto p-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                            <!-- Title -->
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title"
                                    class="form-control <?php echo $titleerror ? 'is-invalid' : ''; ?>"
                                    placeholder="Enter title" value="<?php echo $title; ?>">
                                <div class="invalid-feedback"><?php echo $titleerror; ?></div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4"
                                    class="form-control <?php echo $descriptionerror ? 'is-invalid' : ''; ?>"
                                    placeholder="Enter description"><?php echo $description; ?></textarea>
                                <div class="invalid-feedback"><?php echo $descriptionerror; ?></div>
                            </div>

                            <!-- Author & Date -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Author</label>
                                    <input type="text" name="author"
                                        class="form-control <?php echo $authorerror ? 'is-invalid' : ''; ?>"
                                        placeholder="Enter author name" value="<?php echo $author; ?>">
                                    <div class="invalid-feedback"><?php echo $authorerror; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date"
                                        class="form-control <?php echo $dateerror ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $date; ?>">
                                    <div class="invalid-feedback"><?php echo $dateerror; ?></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" id="image" name="image" class="form-control <?php echo $imageerror ? 'is-invalid' : ''; ?>"
                                 value="<?php echo $image; ?>">
                                <div class="invalid-feedback"><?php echo $imageerror; ?></div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary">Save Blog</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>