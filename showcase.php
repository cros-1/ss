<?php
$state = json_decode(file_get_contents("data.json"), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>لوحة التميز</title></head>
<body style="background:#111;color:white;text-align:center;">
<h1>لوحة التميز</h1>
<?php foreach($state['showcase'] as $img): ?>
 <img src="<?= $img ?>" style="max-width:80%;margin:20px;border-radius:10px;">
<?php endforeach; ?>
<br><a href="index.php" style="color:white;">عودة</a>
</body>
</html>
