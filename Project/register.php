<?php
session_start();
include "./DB.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    p {
        color: crimson;
    }
</style>

<body>

    <?php
    $errorfirst = '';
    $errorsecond = '';
    $errorthird = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        if ($name == '') {
            $errorfirst = '*Name is required';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorsecond = '*Enter a valid email ';
        }
        if ($password == '') {
            $errorthird = '*Password is required';
        }
        if ($errorfirst == "" && $errorsecond == "" && $errorthird == "") {

            $sql = "INSERT INTO user(name,email,password) VALUES ('$name','$email','$password')";

            $result = $conn->query($sql);
            if ($result === TRUE) {
                $_SESSION["name"] = $name;
                $_SESSION["email"] = $email;
                $_SESSION["password"] = $password;
                header("location: ./login.php");
            }
            exit;
        }
    }
    ?>

    <body class="bg-light">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">

                    <div class="card shadow p-4">
                        <h3 class="text-center mb-4">REGISTER Form(POST)</h3>
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Enter your name"
                                    name="name" value="<?php echo isset($name) ? $name : '' ?>">
                                <p><?php echo htmlspecialchars($errorfirst); ?></p>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="text" class="form-control" id="email" placeholder="Enter your email"
                                    name="email" value="<?php echo isset($email) ? $email : '' ?>">
                                <p><?php echo htmlspecialchars($errorsecond); ?></p>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password"
                                    placeholder="Enter your password" name="password"
                                    value="<?php echo isset($email) ? $password : '' ?>">
                                <p><?php echo htmlspecialchars($errorthird); ?></p>
                            </div>

                            <!-- <div class="mb-3 form-check">
              <input type="checkbox" class="form-check-input" id="check" name="checkbox">
              <label class="form-check-label" for="check">Remember me</label>
            </div> -->

                            <button type="submit" class="btn btn-primary w-100">REGISTER</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- echo (isset($_POST['name'])?$_POST['name']:'') . '<br>';
 echo (isset($_POST['email'])?$_POST['email']:'') . '<br>';
 echo (isset($_POST['password'])?$_POST['password']:'') . '<br>'; -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>

    </body>

</html>