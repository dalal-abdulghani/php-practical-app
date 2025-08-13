<?php

declare(strict_types=1);
// استلام البيانات باستخدام GET بعد إعادة التوجيه
// GET هنا مناسب لأن البيانات أصبحت للعرض ففط وليست حساسة
$name = htmlspecialchars($_GET['name'] ?? 'Guest');
$color = htmlspecialchars($_GET['color'] ?? 'black');
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <title>Result Page</title>
</head>

<body>
      <h1>Hello, <?php echo $name; ?></h1>
      <p>Your favorite color is: <span style="color: <?php echo $color; ?>"><?php echo $color; ?></span></p>
</body>

</html>