<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Make a House class having properties HouseID, HouseName, HousePrice and make a another class to extends its method like dispalyHouseName(), displayHouseID(), dispalyHousePrice() -->
    <?php

class House {
    public $HouseID;
    public $HouseName;
    public $HousePrice;

    function __construct(int $id,string $name,string $price) {
        $this->HouseID = $id;
        $this->HouseName = $name;
        $this->HousePrice = $price;
    }
}
class HouseDetails extends House {
    function displayHouseID() {
        echo "House ID = " . $this->HouseID . "<br>";
    }
    function displayHouseName() {
        echo "House Name = " . $this->HouseName . "<br>";
    }
    function displayHousePrice() {
        echo "House Price = " . $this->HousePrice . "<br>";
    }
}
$house1 = new HouseDetails(105, "Kale ko Ghar", "Rs.2,50,00,000");
$house1->displayHouseID();
$house1->displayHouseName();
$house1->displayHousePrice();
?>

</body>
</html>