<?php

declare(strict_types=1);

// التأكد من أن الطلب تم بواسطة POST (لزيادة الأمان)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // استلام البيانات المرسلة بطريقة POST
    $name = urlencode($_POST['name']);
    $color = urlencode($_POST['color']);

    // إعادة التوجيه باستخدام كود الحالة 303 (See Other)
    // هذا يمنع إعادة إرسال بيانات POST عند تحديث الصفحة
    header("Location: result-display.php?name={$name}&color={$color}", true, 303);
    exit();
} else {
    echo 'Invalid request method';
}
