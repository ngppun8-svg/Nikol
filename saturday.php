<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- make a student class having name, age, address, roll number,grade property and display student info, update the student info, promote the grade -->

<?php
class students {
    public $name;
    public $age;
    public $address;
    public $rollNumber;
    public $grade;

    function displayinfo(string $name, int $age, string $address, int $rollNumber, int $grade) {
        $this->name = $name;
        $this->age = $age;
        $this->address = $address;
        $this->rollNumber = $rollNumber;
        $this->grade = $grade;

        echo "<h3>Student info</h3>";
        echo "Name = $name <br> 
              Age = $age <br> 
              Address = $address <br> 
              Roll Number = $rollNumber <br> 
              Grade = $grade <br><br>";
    }

     function updateinfo() {
        echo "<h3>Updated Student info</h3>";
        echo "Name = {$this->name} <br> 
              Age = {$this->age} <br> 
              Address = {$this->address} <br> 
              Roll Number = {$this->rollNumber} <br> 
              Grade = {$this->grade} <br><br>";
    }

    function promoteGrade() {
        $this->grade++;  
    }
}

$info = new students;
$info->displayinfo('Nikol Pun', 12, 'Bharatpur-9', 32, 10);


$info->promoteGrade();
$info->updateinfo();
?>


</body>
</html>
