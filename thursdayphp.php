<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $jsonData = file_get_contents("./nepse.json");
    $obj = json_decode($jsonData);
    // print_r(value:$jsonData);
    // var_dump($obj);
    ?>
    <table border="1" cellspacing="0" cellpadding="5">
        <tr>
            <th>Name</th>
            <th>Symbol</th>
            <th>Category</th>
            
        </tr>
        <?php foreach($obj as $row) {?>
        <tr>
            <td><?= $row->name?></td>
            <td><?= $row->symbol?></td>
            <td><?= $row->category?></td>
        </tr>
    <?php }?>
    </table>
    <br>

    <?php
    $jsondata = file_get_contents("./world.json");
    $objs = json_decode($jsondata);
    // print_r(value:$jsonData);
    // var_dump($obj);
    ?>
    <table border="1" cellspacing="0" cellpadding="5">
        <tr>
            <th>Position</th>
            <th>Country</th>
            <th>Population</th>
            <th>Yearly change</th>
            <th>Net change</th>
            <th>Density</th>
            <th>Land</th>
            <th>Migration</th>
            <th>Fertility rate</th>
            <th>Median age</th>
            <th>Urban popln</th>
            <th>World share</th>
            
        </tr>
        <?php foreach($objs as $a) {?>
        <tr>
            <td><?= $a->position?></td>
            <td><?= $a->country?></td>
            <td><?= $a->population?></td>
            <td><?= $a->yearly_change?></td>
            <td><?= $a->net_change?></td>
            <td><?= $a->density_per_square_km?></td>
            <td><?= $a->land_are_in_square_km?></td>
            <td><?= $a->migrants_net?></td>
            <td><?= $a->fertility_rate?></td>
            <td><?= $a->median_age?></td>
            <td><?= $a->urban_population?></td>
            <td><?= $a->world_share?></td>
        </tr>
    <?php }?>
    </table>



</body>

</html>