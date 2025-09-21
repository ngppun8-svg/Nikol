<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //this is a single line comment
    #this is a single line comment
    /*this is multiple
    line comment
    */
    $array=[1,'sam','nepal'];
    $array[0]='3';
    $array[1]='ramu';
    $array[2]='india';
    print_r(value:$array);
    print_r(value: $array[0]);
    print_r(value: $array[1].'<br>');
    foreach ($array as $value) {
        echo $value . "<br>";
    }
    $assoc=[
        'name'=>'baula',
        'age'=>19,
    ];
    print_r(value:$assoc );
    print_r(value:'<br>'.$assoc['name']);
    print_r(value:$assoc['age']);

    for($i=0;$i<10;$i++){
        echo '<br>'.$i. '<br>';
    }

    $a=2;
    for($i=1;$i<11;$i++){
        echo '<br>'.$m=$a*$i. '<br>';
    }

   

// $students = [
//     ["ID" => 1, "Name" => "Sam", "Country" => "Nepal"],
//     ["ID" => 2, "Name" => "Ram", "Country" => "India"],
//     ["ID" => 3, "Name" => "John", "Country" => "Australia"]
// ];

// echo "<table border='1' cellspacing='0' cellpadding='8'>";
// echo "<tr>
//         <th>ID</th>
//         <th>Name</th>
//         <th>Country</th>
//       </tr>";


// foreach ($students as $student) {
//     echo "<tr>";
//     echo "<td>" . $student['ID'] . "</td>";
//     echo "<td>" . $student['Name'] . "</td>";
//     echo "<td>" . $student['Country'] . "</td>";
//     echo "</tr>";
// }

// echo "</table>";
?> 
<h1>Multiplication of 5</h1>

<table border='1' cellspacing='0' cellpadding='5'>
    <tr>
        <th>Sn</th>
        <th>Name</th>
    </tr>
    <?php
    for($i= 0;$i< 5;$i++){?>
    <tr>
        <td><?php echo '5*'.$i ?></td>
        <td><?php echo 5*$i; ?></td>
    </tr>
    <?php }?>
</table><br>
<?php
$data = (object)[
    (object)['Nikol','Baglung','ngp.poon@gmail.com','./cat.jpg'],
    (object)['Prasidha','Lamjung','pra345@gmail.com','./cat.jpg'],
    (object)['Bibek','Nepal','bib123@gmail.com','./cat.jpg'],

];
?>
<table border='1' cellspacing='0' cellpadding='5'>
    <thead>
    <tr>
        <th>Sn</th>
        <th>Name</th>
        <th>Address</th>
        <th>Email</th>
        <th>Image</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($data as $key=>$b): ?>
    <tr>
        <td><?= $key+1; ?></td> 
        <td><?= $b->{'0'}; ?></td>   
        <td><?= $b->{'1'}; ?></td>
        <td><?= $b->{'2'}; ?></td>  
        <td><img src="<?= $b->{'3'}; ?>" height="100px" width="150px"></td>  
        <td>
            <button>Submit</button>
            <button>Exit</button>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    
</table> 



<?php
$arrays=['prasidha','jung','bhandari'];
foreach($arrays as $a){
    echo $a.' ';
}
?>
    
</body>
</html>