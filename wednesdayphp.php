<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a=1;
    while ($a<= 10) {
        echo"This is a loop<br>";
        $a++;
    }
    ?>
    <br>

<?php
function squareNumber($number) {
    return $number * $number;
}

$num = 5;
$result = squareNumber($num);

echo "The square of $num is $result.";
?>
<br>
<br>

<?php
function name()
{
    echo "this is a function";
}
name();
?>
<br><br>

<?php
function fame(int $a, string $b ){
    echo $a.' '.$b;
}
// fame(100,'nikol');
fame(100,'nikol');
?>

<br>
<br>

<?php
function checkResult($marks, $passingMark) {
    if ($marks >= $passingMark) {
        return "Pass";
    } else {
        return "Fail";
    }
}
$marks = 60;
$passingMark = 50;

$result = checkResult($marks, $passingMark);
echo "The student has: $result";
?>

<br>
<h3>Alternate way of doing</h3>

<?php
function checkMark($marks, $passingMark) {
    if ($marks >= $passingMark) {
        echo "Pass";
    } else {
        echo "Fail";
    }
}
$marks = 40;
$passingMark = 50;
checkMark($marks,$passingMark)
?>
<br><br>
<?php
$array=(object)[1,'sam','bharatpur'];
print_r(value:$array);
$ass=(object)[
  'name'=>'Kale',
  'address'=>'Nepal',
  'email'=>'nunu@gmail.com'
];
print_r(value:$ass);
echo $ass->name;
echo $ass->address;
echo $ass->email;
?>


    
</body>
</html>