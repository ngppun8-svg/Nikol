<?php
session_start();

$errorfirst = '';
$errorsecond = '';
$errorthird = '';
$errorfourth = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $_SESSION["name"] = $name;
    $_SESSION["email"] = $email;
    $_SESSION["password"] = $password;

    
    if ($name == '') {
        $errorfirst = '*Name is required';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorsecond = '*Enter a valid email';
    }
    if ($password == '') {
        $errorthird = '*Password is required';
    }

    if ($name == "Nikol Pun" && $email == "ngp.poon8@gmail.com" && $password == "1122") {
        header("Location: ./newform3.php");
        exit;
    }else{
        $errorfourth = '*Incorrect password';
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> p { color: crimson; margin: 0; } </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4">Simple Form (POST)</h3>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $name ?? ''; ?>">
                        <p><?php echo $errorfirst; ?></p>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="text" class="form-control" id="email" name="email" value="<?php echo $email ?? ''; ?>">
                        <p><?php echo $errorsecond; ?></p>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" value="<?php echo $password ?? ''; ?>">
                        <p><?php echo $errorthird; ?></p>
                        <p><?php echo $errorfourth; ?></p>

                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
