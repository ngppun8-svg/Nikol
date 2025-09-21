<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
    rel="stylesheet"
     />
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <style>        
     </style> -->
</head>
<!-- <body>
   <div class="card" style="width: 18rem;">
  <img src="https://www.k12digest.com/wp-content/uploads/2024/03/1-3.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div> -->
<h1>Hi <?php
$a='Nikol';
$number=123;
$float=1.2;
$array=[1,'sam'];
$associativearray=[
  'name'=>'Kale',
  'address'=>'Nepal',
  'email'=>'nunu@gmail.com'
];
$p=4;
$u=2;
$bool=true;
echo $a;
echo $number;
echo $float;
print_r(value:$array);
print_r(value:$associativearray);
echo $p*$u;
echo $p-$u;
echo $p+$u;
echo $u/$p;
echo $bool;
$day='sunday';

if ($p<12){
  echo "This is smaller than 12";
}elseif ($p>12){
  echo "This is greater than 12";
}elseif ($p==12){
  echo "This is equal to 12";
}

if($day=='sunday'||$day=='monday'){
  echo "This is the desired day";
}else{
  echo "This is not the required day";
}

  
$age = 25;
$hasLicense = true;

if ($age >= 18 && $hasLicense) {
  echo "You are eligible to drive.";
} else {
  echo "You are not eligible to drive.";
}

echo $age>23 ? 'This is greater than 23':'This is not greater than 23';

$n='nikol';
$i=20;
echo $n . $i;

echo"<h2>Who am I?</h2>";
echo"<h3>Who am I not?</h3>";
echo"<h4>Why am I?</h4>";
echo"<h5>How am I?</h5>";

$password='admin';
 if($password=='admin'){
  echo'<img src="https://images.unsplash.com/photo-1520209759809-a9bcb6cb3241?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aW1nfGVufDB8fDB8fHww" height="300px" width="300px">';
 }else{
  echo "Image not found";
 }

$entry='poker';
if($entry=='poker'){
  echo'<video src="./samplevideo.mp4" height="300px" width="600px" controls autoplay loop muted>';
} else {
  echo'video not found';
}


?></h1>

    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script> -->
</body>
</html>