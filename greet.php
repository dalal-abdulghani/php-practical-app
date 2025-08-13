<?php

declare(strict_types=1);

// استلام اسم المستخدم باستخدام GET
// GET هنا مناسب لأن البيانات بسيطة وليست حساسة ويمكن مشاركتها عبر الرابط
$name = htmlspecialchars($_GET['name'] ?? 'Guest');
?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>

<body>
      <h1>Hello, <?php echo $name; ?></h1>

</body>

</html>