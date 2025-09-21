<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class data{
        public static $name='Nikol';
        public static $age=27;
        public static function nepu($name,$age){
            echo'nikooolllll<br>'; 
            self::$name=$name;
            self::$age=$age;
            echo self::$name . '<br>';
            echo self::$age;
        }
    }
    echo data :: $name;
    data :: $name = 'Ram';
    echo data :: $name;
    echo data :: $age . '<br>';
    data::nepu('poku',19);
    ?>
    
    <!-- Imagine you are building a website where users can login, you want to keep track of how many users login 2 static one property (loggedUser) and one method (TotalUser) -->
<br>
<br>
    <?php
class User {
    public static $loggedUser = 0;
    public function __construct() {
        self::$loggedUser++;
    }
   public static function TotalUser() {
        echo 'Total logged-in users: ' . self::$loggedUser . '<br>';
    }
}
$user1 = new User();
$user2 = new User();

User::TotalUser();
?>


<br><br>


<h1>Math Table</h1>
<form action="">
<div class="one">
    <label>Num 1</label>
    <input type="text" name="num1">
</div>
<div class="two">
    <label>Num 2</label>
    <input type="text" name="num2">
</div>
<div class="btn">
    <button name="math" value="add">add</button>
    <button name="math" value="subtract">subtract</button>
    <button name="math" value="multiply">multiply</button>
    <button name="math" value="divide">divide</button>
</div>
</form>
<?php
if (isset($_GET['num1'], $_GET['num2'], $_GET['math'])) {
        $a = (float) $_GET['num1'];
        $b = (float) $_GET['num2'];
        $op = $_GET['math'];

        if ($op == "add") $result = $a + $b;
        if ($op == "sub") $result = $a - $b;
        if ($op == "mul") $result = $a * $b;
        if ($op == "div") $result = ($b != 0) ? $a / $b : "Cannot divide by zero!";
        echo "<h3>Result: $result</h3>";}
?>



    

</body>
</html>