<?php
$state = json_decode(file_get_contents("data.json"), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>قطاع عمليات وسط الرياض</title>
<style>
body{
 background: <?= $state['appearance']['pageBg'] ?>;
 color: <?= $state['appearance']['text'] ?>;
 font-family: <?= $state['appearance']['font'] ?>;
 text-align:center;
 padding:40px;
}
.nav{display:flex;gap:20px;justify-content:center;margin-bottom:40px;}
.nav a{color:inherit;text-decoration:none;font-size:20px;}
.title{
 font-size:48px;font-weight:bold;margin-bottom:20px;
 text-shadow:0 0 10px <?= $state['appearance']['accent'] ?>;
}
.ad-bar{
 display: <?= $state['ads']['text'] ? 'block':'none' ?>;
 background:#222;padding:10px;margin:20px auto;width:80%;border-radius:6px;
 color:<?= $state['appearance']['text'] ?>;
}
.links a{
 display:inline-block;padding:15px 25px;margin:10px;
 background:<?= $state['appearance']['btnBg'] ?>;
 color:<?= $state['appearance']['btnText'] ?>;
 border-radius:8px;
 box-shadow:0 4px <?= $state['appearance']['btnShadow'] ?>;
 text-decoration:none;
}
.showcase img{max-width:80%;margin:10px;border-radius:10px;}
.footer{margin-top:80px;font-size:14px;opacity:0.6;}
</style>
</head>
<body>

<div class="nav">
 <a href="index.php">الصفحة الرئيسية</a>
 <a href="showcase.php">لوحة التميز</a>
 <a href="admin.php">لوحة التحكم</a>
</div>

<div class="title">قطاع عمليات وسط الرياض</div>

<div class="ad-bar"><?= $state['ads']['text'] ?></div>

<div class="links">
<?php foreach($state['links'] as $l): ?>
 <a href="<?= $l['url'] ?>"><?= $l['icon']." ".$l['title'] ?></a>
<?php endforeach; ?>
</div>

<div class="footer">منصة قطاع عمليات وسط الرياض</div>

</body>
</html>
