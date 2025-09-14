<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Scopes</title>
</head>
<body>

<?php 
// global scope
$global = "Draco";


// local scope
function localscope ($global){

$firstName = "Lance";
return $global;

}

echo localscope($global);


function variables (){
  // Declare a static variable 
  static $staticVar = 0;

  // Increment the static variable
  $staticVar++;

  // Use the static variable
  return $staticVar;
}
echo variables();
echo variables();

// Class

class myClass{
  // Define a class variable
  public $classVar = "Hey, There!";

  // Define a class method
  public function myMethod(){
    // Use the class variable
    echo $this->classVar; // Output: Hey, There!
  }


}


?>
  
</body>
</html>