<?php
require "db.php";

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM places WHERE place_id = ?");
$stmt->execute([$id]);
$place = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المكان | دِيار</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/nearby.css">
</head>
<body>
    <main class="nearby">
        <a href="nearby.php">← الأماكن القريبة</a>

        <?php if ($place): ?>
            <h1><?= htmlspecialchars($place['name']) ?></h1>
            <img class="place-image"
                 src="<?= htmlspecialchars($place['image_url']) ?>"
                 alt="<?= htmlspecialchars($place['name']) ?>">
            <p><strong>التصنيف:</strong> <?= htmlspecialchars($place['category']) ?></p>
            <p><strong>المنطقة:</strong> <?= htmlspecialchars($place['area']) ?></p>
            <p><?= htmlspecialchars($place['description']) ?></p>
            <a href="https://www.google.com/maps?q=<?= urlencode($place['latitude'] . ',' . $place['longitude']) ?>"
               target="_blank">📍 افتح في خرائط قوقل</a>
        <?php else: ?>
            <h1>المكان غير موجود</h1>
        <?php endif; ?>
    </main>
</body>
</html>
