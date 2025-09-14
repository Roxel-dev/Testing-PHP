<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Loops </title>
</head>
<body>

<?php 

// for loop
/*  $test = 5;
  for ($i = 0; $i <= 10; $i++) {
    echo "This is iteration number " . $i . "<br>";
  }*/

// While loop
/*  $test = 5;
  while ($test < 10) {
    echo $test;
    $test++;
  } */

// do while loop
/* do{
  echo $test;
  $test++;
} while ($test < 10);
 */

// for each loop
$fruits = array ("Apple" => "Red", "Banana" => "Yellow", "Orange" => "Orange" );

foreach ($fruits as $fruit => $color){
  echo " This is a " . $fruit . " that you ate is color. " . $color . "<br>" ;
}

?>
  
</body>
</html>