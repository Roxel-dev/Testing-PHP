<?php

// Other ways to do it

//var_dump($_SERVER["REQUEST_METHOD"]);

/*if(isset($_POST["submit"])){

}*/

// Best way to do
if($_SERVER["REQUEST_METHOD"] == "POST") {
  // prevent injection
  $firstname = htmlspecialchars($_POST["firstName"]);
  $lastname = htmlspecialchars($_POST["lastName"]);
  $pet = htmlspecialchars($_POST["pet"]);

  if (empty($firstname && $lastname && $pet)){
    exit();
    header ("Location: ../index.php");
  };

    echo "The data has been received";
    echo "<br>";
    echo $firstname;
    echo "<br>";
    echo $lastname;
    echo "<br>";
    echo $pet;  

  
}
else{
  header ("Location: ../index.php");
}


