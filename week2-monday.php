<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    abstract class DemoNew{
        abstract function display();
    }
    class Demo2 extends DemoNew{
        function display(){
            echo "This display <br><br>";
        }
    }
    $obj = new Demo2();
    $obj->display();
    ?>

    <!-- Create a abstract class shape with methods area(),perimeter(),make 2 class circle, rectangle displays area and perimeter -->

    <?php 
    abstract class shape{
        abstract function area();
        abstract function perimeter();
    }
    class circle extends shape{
        private $radius;
        function __construct($radius) {
            $this->radius = $radius;
        }
        function area(){
            echo"area of circle = " . (pi()*$this->radius*$this->radius) . "m<sup>2</sup><br>" ;   
        }
        function perimeter(){
            echo"perimeter of circle = " . (2*pi()*$this->radius) . "m<br>";   
        }
    }
    class rectangle extends shape{
        private $length;
        private $breadth;
        function __construct($length, $breadth){
            $this->length = $length;
            $this->breadth = $breadth;
        }    
        function area(){
            echo"area of rectangle = " . $this->length * $this->breadth . "m<sup>2</sup><br>";   
        }
        function perimeter(){
            echo"perimeter of rectangle = " .  2 * ($this->length + $this->breadth) . "m<br>";   
        }
    }
    $obj1 = new circle(5);
    $obj1->area();
    $obj1->perimeter(); 
    $obj1 = new rectangle(2,4);
    $obj1->area();
    $obj1->perimeter(); 
    ?>     



    
</body>
</html>