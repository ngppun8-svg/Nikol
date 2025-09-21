<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: ./login.php");
    exit();
}
include "../DB.php";

$email = $_SESSION['email'];

$sql = "DELETE FROM users WHERE email='$email'";
if ($conn->query($sql) === TRUE) {
    session_destroy();
    header("Location: ./register.php?msg=Account+deleted");
    exit();
} else {
    echo "Error deleting account: " . $conn->error;
}
?>
