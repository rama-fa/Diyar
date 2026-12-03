<?php
require "db.php";
$stmt = $pdo->prepare("SELECT * FROM places");
$stmt->execute();
$places = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأماكن القريبة | دِيار</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/nearby.css">
</head>
<body>
   <main class="nearby">
    <a href="index.php">← الرئيسية</a>
    <h1>الأماكن القريبة منك 📍</h1>
    <p>اكتشف الأماكن القريبة في المدينة المنورة</p>
    <button type="button" id="locate-btn">حدد موقعي</button>
    <p id="location-msg"></p>
   <div class="places-grid">
    <?php foreach ($places as $place): ?>
        <article class="place-card"
                 data-lat="<?= htmlspecialchars($place['latitude']) ?>"
                 data-lng="<?= htmlspecialchars($place['longitude']) ?>">
            <img src="<?= htmlspecialchars($place['image_url']) ?>"
                 alt="<?= htmlspecialchars($place['name']) ?>">
            <h2><a href="place.php?id=<?= (int) $place['place_id'] ?>"><?= htmlspecialchars($place['name']) ?></a></h2>
        </article>
    <?php endforeach; ?>
</div>
</main>
    <script src="nearby.js"></script>
</body>
</html>

