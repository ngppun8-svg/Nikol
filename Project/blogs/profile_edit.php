<?php
session_start();
if (!isset($_SESSION['name'])) {
  header("Location: ./login.php");
  exit();
}
include "../DB.php";

$email = $_SESSION['email'];
$sql = "SELECT * FROM user WHERE email='$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$id = $user['ID'];

$nameerror = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $password = htmlspecialchars($_POST['password']);
  if (empty($name)) {
    $nameerror = "Name cannot be empty";
  }
  if (empty($email)) {
    $emailerror = "Email cannot be empty";
  }
  if (empty($password)) {
    $passworderror = "Password cannotbe empty";
  } else {
    $update = "UPDATE user SET name='$name', email='$email', password='$password' WHERE ID='$id'";
    if ($conn->query($update) === TRUE) {
      $_SESSION['name'] = $name;
      $_SESSION['email'] = $email;
      $_SESSION['password'] = $password;
      header("Location: profile.php?msg=Profile+updated");
      exit();
    } else {
      $error = "Error updating: " . $conn->error;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm p-4">
      <h3>Edit Profile</h3>
      <?php if (isset($error))
        echo "<div class='alert alert-danger'>$error</div>"; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control <?= $nameerror ? 'is-invalid' : ''; ?>"
            value="<?= htmlspecialchars($user['name']); ?>">
          <div class="invalid-feedback"><?= $nameerror; ?></div>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="text" name="email" class="form-control <?= $emailerror ? 'is-invalid' : ''; ?>"
            value="<?= htmlspecialchars($user['email']); ?>">
          <div class="invalid-feedback"><?= $emailerror; ?></div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="text" name="password" class="form-control <?= $passworderror ? 'is-invalid' : ''; ?>"
            value="<?= htmlspecialchars($user['password']); ?>">
          <div class="invalid-feedback"><?= $passworderror; ?></div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="profile.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </div>
</body>

</html>