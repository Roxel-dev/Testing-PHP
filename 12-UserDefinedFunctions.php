<?php 
// To declare strict data type e.x (int = numbers only)
declare (strict_types = 1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Defined Functions</title>
</head>
<body>



<?php 

// strict data type 
function calculator (int $num01, int $num02){
  $result = $num01 + $num02;
  return $result;
}

$equals = calculator(5, 19);
echo $equals;

?>
  
</body>
</html>