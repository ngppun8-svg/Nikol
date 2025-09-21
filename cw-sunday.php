<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Make a class Vehicle having properties price,model,brand and
Make a child class scooter and bike which displays info by extending its properties -->
<?php
class vehicle{
    public $price;
    public $model;
    public $brand;
    function __construct(string $price,string $model,string $brand){
            $this->price = $price;
            $this->model = $model;
            $this->brand = $brand;
    }
    function properties(){
        echo"Price = {$this->price} <br> 
        Model = {$this->model} <br> 
        Brand = {$this->brand} <br><br>";
    }
}
class scooter extends vehicle{
    public $type = "Scooter";

    function displayInfo() {
        echo "<b>Vehicle Type: {$this->type}</b><br>";}
 
    
}
class bike extends vehicle{
    public $type = "Bike";

    function displayInfo() {
        echo "<b>Vehicle Type: {$this->type}</b><br>";}
     
    
}
$obj = new scooter("Rs.200000","2025","Aprilla");
$obj->displayInfo();
$obj->properties();

$obj1 = new bike("Rs.500000","2025","Yamaha");
$obj1->displayInfo();
$obj1->properties();

?>
    
</body>
</html>