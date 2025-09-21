<?php
session_start();
if (!isset($_SESSION['name'])) {
    header('Location: ../login.php');
    exit();
}

include "../DB.php";
$id = intval($_GET['id']);
$sql = "SELECT * FROM blogs WHERE ID = $id";
$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $title = $row['Title'];
    $description = $row['Description'];
    $author = $row['Author'];
    $date = $row['Date'];
}

$titleerror = $descriptionerror = $authorerror = $dateerror = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $author = htmlspecialchars($_POST['author']);
    $date = htmlspecialchars($_POST['date']);
    // $filename = $_FILES['image']['name'];
    // $filepath = 'uploads/' . $filename;

    $originalName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
    $filename = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filepath = 'uploads/' . $originalName . '_' . uniqid() . '.' . $filename;

    if (empty($_FILES['image']['name'])) {
        $filepath = $row['image'];
    }
    if (empty($title)) {
        $titleerror = '*Title required';
    }
    if (empty($description)) {
        $descriptionerror = '*Description required';
    }
    if (empty($author)) {
        $authorerror = '*Author required';
    }
    if (empty($date)) {
        $dateerror = '*Date required';
    }


    if (!$titleerror && !$descriptionerror && !$authorerror && !$dateerror && !$imageerror) {

        if (!empty($_FILES['image']['name'])) {
            unlink($row['image']);
            move_uploaded_file($_FILES['image']['tmp_name'], $filepath);
        }
        $update = "UPDATE blogs SET Title='$title', Description='$description', Author='$author', Date='$date', image='$filepath' WHERE ID='$id'";
        if ($conn->query($update) === TRUE) {
            header('Location: ./index.php?msg=Blog+updated+successfully');
            exit();
        } else {
            $error = "Error updating blog: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - Dashboard</title>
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
        <?php include './sidebar.php'; ?>

        <div class="flex-grow-1 d-flex flex-column">
            <header
                class="bg-white shadow-sm border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 mb-1">Edit Blog</h2>
                    <p class="text-muted mb-0">Update your blog post</p>
                </div>
                <a href="./index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </header>

            <main class="flex-grow-1 overflow-auto p-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form action="<?= $_SERVER['PHP_SELF'] . '?id=' . $id ?>" method="post"
                            enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title"
                                    class="form-control <?= $titleerror ? 'is-invalid' : ''; ?>" value="<?= $title; ?>">
                                <div class="invalid-feedback"><?= $titleerror; ?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4"
                                    class="form-control <?= $descriptionerror ? 'is-invalid' : ''; ?>"><?= $description; ?></textarea>
                                <div class="invalid-feedback"><?= $descriptionerror; ?></div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Author</label>
                                    <input type="text" name="author"
                                        class="form-control <?= $authorerror ? 'is-invalid' : ''; ?>"
                                        value="<?= $author; ?>">
                                    <div class="invalid-feedback"><?= $authorerror; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date"
                                        class="form-control <?= $dateerror ? 'is-invalid' : ''; ?>"
                                        value="<?= $date; ?>">
                                    <div class="invalid-feedback"><?= $dateerror; ?></div>
                                </div>
                            </div>

                            <!-- <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" id="image" name="image" class="form-control">
                            </div> -->

                            <?php if ($row['image'] && file_exists($row['image'])): ?>
                                <img src="<?= htmlspecialchars($row['image']) ?>" alt="Current Image"
                                    style="max-height:150px;" class="img-thumbnail mb-2">
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control">
                            <div class="text-muted small">Choose a new image to replace the current one.</div>

                            <button type="submit" class="btn btn-primary">Update Blog</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>