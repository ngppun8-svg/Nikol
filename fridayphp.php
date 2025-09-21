<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $array=[
       (object) ['nikol',123,'nepal'],
       (object) ['hello',22,'pokhara']
    ];
    foreach($array as $key => $a) {
        echo $key .'And its value' .$a->{0};
    }
    ?>
    <br><br>

    <?php
    class students
    {
        public $name;
        private $age;
        protected $address;
        // function display(string $name,int $age)
        function display()
        {
            // echo"This is a method";
            // echo "Name: $name, Age: $age";
            echo $this->name;
        }
    }
    // $obj = new student;
    // $obj->display();
    // $obj->display("Nikol", 24);
    $obj = new students;
    $obj->name="nikol";
    $obj->display();
    ?>
    <br><br>

    <?php
    class stds
    {
        public $name;
        private $age;
        protected $address;
        function display(string $name,int $age)
        
        {
            
            echo "Name: $name, Age: $age <br>";
            
        }
    }
    $obj = new stds;
    
    $obj->display("Nikol", 24);
    $obj->display("ball", 20);
    $obj->display("world", 19);
    
    ?>
    <br><br>

    <!-- make a car class with properties brand color and price -->
   <?php
class carr{
    public $brand;
    public $price;
    public $color;

    function display(string $brand, int $price, string $color){

        echo "brand = $brand, Price = Rs.$price, color = $color<br>";

    
}
}
$car = new carr;
$car->display('maruti ', 1929929, ' red');
$car->display('volvo ', 1929929, ' brown');
$car->display('tata',1929929,'grey');

?>
<br><br>

<?php
class bankaccount{
    public $accountnumber;
    public $balance;

    function display(int $accountnumber, int $balance){

    echo "Account number = $accountnumber <br> Balance = $balance";
    }
}
$bank=new bankaccount;
$bank->display(189851231233,2637236);
?>

<!-- make a student class having name, age, address, roll number,grade property and display student info, update the student info, promote the grade -->




    
</body>
</html>