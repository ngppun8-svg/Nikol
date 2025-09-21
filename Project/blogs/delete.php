<?php
include("../DB.php");
$ID = $_GET["id"];
$sql = "DELETE FROM blogs WHERE id = $ID";
$result = $conn->query($sql);
if ($result === TRUE){
    header('Location: ./index.php');
    exit();
}else{
    echo"error deleting";
}
?>

