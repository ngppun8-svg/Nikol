<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    interface Day{
        public function display();
    }
    class Dd implements Day{
        public function display(){
            echo "This displays<br>";
        }
    }
    $obj = new Dd();
    $obj->display();
    ?>

    <!-- Create an interface called payment with method Pay ($amount) make three classes CashPayment, Cardpayment, EsewaPayment and display info -->

    <?php
    interface Payment{
        public function Pay($amount);
    }
    class CashPayment implements Payment {
        public function Pay($amount){
        $this->amount=$amount;
        echo"Payment is done through cash: " . $amount . "<br>";
        }
    }
    class CardPayment implements Payment {
        public function Pay($amount){
        $this->amount=$amount;
        echo"Payment is done through card: " . $amount . "<br>";
        }
    }
    class EsewaPayment implements Payment{
        public function Pay($amount){
        $this->amount=$amount;
        echo"Payment is done through esewa: " . $amount . "<br>";
        }
    }
    $obj1 = new EsewaPayment();
    $obj1->Pay("Rs.1000");
    $obj2 = new CardPayment();
    $obj2->Pay("Rs.4500");
    $obj3 = new CashPayment();
    $obj3->Pay("Rs.1100");
    ?>

    <!-- Define an abstract class Vehicle with brand, model, year, fuel having abstract methods start(), stop(), getDetails(), define with interface Fuel with method refuel(int $liters) -->

    <?php
    interface Fuel{
        public function refuel(int $liters);
    }
    abstract class Vehicley implements Fuel {
    public $brand;
    public $model;
    public $year;
    public $fuel;

    public function __construct($brand, $model, $year, $fuel) { 
        $this->brand=$brand;   
        $this->model=$model;
        $this->year=$year;
        $this->fuel=$fuel;
    }
    abstract function start();
    abstract function stop();
    abstract function getDetails();
    
    }
    class Car extends Vehicley {
    public function start() {
        echo "{$this->brand} {$this->model} started.<br>";
    }
    public function stop() {
        echo "{$this->brand} {$this->model} stopped.<br>";
    }
    public function getDetails() {
        echo "Brand: {$this->brand}, Model: {$this->model}, Year: {$this->year}, Fuel: {$this->fuel} liters.<br>";
    }
    public function refuel(int $liters) {
        $this->fuel += $liters;
        echo "Refueled with $liters liters. Current fuel: {$this->fuel} liters.<br>";
    }
    }
    $pls= new Car('Toyota','2022','2025','100');
    
    $pls->start();
    $pls->stop();
    $pls->refuel(1000);
    $pls->getDetails();
    
    
    ?>


    
    
</body>
</html>