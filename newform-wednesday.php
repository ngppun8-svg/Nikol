<?php
echo (isset($_GET['name'])?$_GET['name']:'') . '<br>';
echo (isset($_GET['email'])?$_GET['email']:'') . '<br>';
echo (isset($_GET['password'])?$_GET['password']:'') . '<br>';
?>

<p>ADD:<?php echo $_GET['num1'] + $_GET['num2']?></p>
<p>SUB:<?php echo $_GET['num1'] - $_GET['num2']?></p>
    
 