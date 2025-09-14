<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Constants </title>
</head>
<body>
  <?php 
  // constants must be at the top of codes always for best practices 
  define ("PI", 3,14);
  define ("NAME", "Dan");
  define ("IS_ADMIN", true);

  function test ()
  {
    echo PI;
  }
  test();
  ?>
</body>
</html>