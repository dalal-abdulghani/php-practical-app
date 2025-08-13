<?php

declare(strict_types=1);

?>


<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
         <form action="result.php" method="POST">
      
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>

        <br><br>

        <label for="color">Favorite Color:</label>
        <input type="text" name="color" id="color" required>

        <br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
