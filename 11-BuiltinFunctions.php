<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>


<?php 

$string = "Hello World";
//replace string 
echo str_replace("World", "Daniel", $string);
echo strtoupper($string);

// get the string location
echo substr($string, 2 , -2);

$number = -5.5;

// get the absolute value
echo abs($number);

// round the number
echo round($number);

// convert to the POWER of number
echo pow(2, 3);

// get the SQUARE ROOT of number
echo sqrt(165);

// generate number number for what you set
echo rand(1, 100);

?>


<?php 

$array = ["apple", "banana", "orange"];
echo count ($array);

// give true or false statement
echo is_array($array);

// push data inside array at the end
echo array_push($array, "kiwi");
print_r($array);

// remove array at the end
array_pop($array);
print_r($array);

// reverse the array from last to first values
print_r(array_reverse($array));


$array1 = ["apple", "banana", "orange"];
$array2 = ["kiwi"];
//merge the data to end
print_r(array_merge($array1, $array2));

// getting the year-month-day and Hour-minutes-seconds
echo date("m-d-Y H:i:s");

// unique time stamp
$date = "09-14-2025 02:18:00";
echo strtotime($date);
?>
  
</body>
</html>