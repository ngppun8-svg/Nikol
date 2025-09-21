<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class Demo{
        function __construct(){
            echo"This is a constructor <br>";
    }
    function __destruct(){
            echo"This is a destructor <br>";
    }
}

class Demo1{
    function __construct(){
        echo"This is second constructor<br><br>";
    }
    function __destruct(){
        echo"This is second destructor<br>";
    }
}

 

//  Create a book class title,author,price,properties,initialize properties and display 


    class book{
        public $title;
        public $author;
        public $price;
        function __construct(string $title,string $author,string $price){
            $this->title = $title;
            $this->author = $author;
            $this->price = $price;
    }
    
    function __destruct(){
        echo"Title = {$this->title} <br> 
        Author = {$this->author} <br> 
        Price = {$this->price} <br><br>";
    }
}
$obj = new Demo;
$obj1 = new Demo1;
$obj2 = new book("Phool ko Maya","Nikol Pun","Rs.1000");
?> 

<?php
class dad{
    public $name; 
    public $age; 
    public $address; 

    function display(){
        echo"This displays <br>";
    }
}
class childs extends dad{
    function display(){
        echo"This is a child class that displays <br>";
    }
}
$n = new childs;
$n->display();
?>

<!-- Make a class Vehicle having properties price,model,brand and
Make a child class scooter and bike which displays info by extending its properties -->





</body>
</html>