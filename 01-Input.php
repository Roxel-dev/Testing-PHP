<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
</head>
<body>
  <main> 
    <form action=".formhandler.php" method="post">
      <label for="firstName"> First Name </label>
      <input id="firstName" type="text" placeholder="First Name" required> </input>
      <label for="lastName"> Last Name </label>
      <input id="lastName" type="text" placeholder="Last Name" required> </input>

      <label for="pet"> What is your favourite pet? </label>
      <select id="pet" name="pet">
        <option value="none"> None </option>
        <option value="dog"> Dog </option>
        <option value="cat"> Cat </option>
        <option value="bird"> Bird </option>
      </select>

      <button type="submit"> Submit </button>
    </form>

  </main>

</body>
</html>