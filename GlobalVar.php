<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php 
  // Superglobal variables
  // locate the root path or Location of folder
  echo $_SERVER ["DOCUMENT_ROOT"];
  echo "<br>";
  // location of the root folder
  echo $_SERVER ["PHP_SELF"];
  echo "<br>";
  //To check the server name
  echo $_SERVER ["SERVER_NAME"];
  echo "<br>";
  // How the page was access ex. using get or post
  echo $_SERVER["REQUEST_METHOD"];
  echo "<br>";
  // Using GET method
  echo $_GET["eyecolor"];
  // Using POST method
  echo $_POST["name"];
  // Using Request Method
  echo $_REQUEST["name"];
  //get data about file to double check file size
  echo $_FILES["name"];
  // Cookie
  echo $_COOKIE["name"];
  //Session Variable
  $_SESSION["username"] = "Name";
  echo $_SESSION["username"];
  //Environment Variable
  echo $_ENV [""];
  ?>
</body>
</html>