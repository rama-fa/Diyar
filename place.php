<?php
require "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedIn = !empty($_SESSION['user_id']);

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM places WHERE place_id = ?");
$stmt->execute([$id]);
$place = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$place) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المكان | دِيار</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/nearby.css">
</head>
<body>

    <header class="site-header" dir="rtl">
        <nav class="navbar">
            <a href="index.php" class="nav-logo">دِيار 🌴</a>

            <div class="nav-links">
                <a href="index.php">الرئيسية</a>
                <a href="explore.php">استكشف</a>
                <a href="nearby.php">القريب مني</a>
                <a href="favorites.php">المفضلة</a>
                <a href="journey.php">رحلتي</a>
            </div>

            <?php if ($loggedIn): ?>
                <div class="nav-links">
                    <a href="profile.php">حسابي</a>
                    <a href="logout.php">خروج</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-login">تسجيل الدخول</a>
            <?php endif; ?>
        </nav>
    </header>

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

            <p>
                <a href="https://www.google.com/maps?q=<?= urlencode($place['latitude'] . ',' . $place['longitude']) ?>"
                   target="_blank">📍 افتح في خرائط قوقل</a>
            </p>

            <p>
                <a href="reviews.php?place_id=<?= (int) $place['place_id'] ?>">⭐ التقييمات والتعليقات</a>
            </p>
        <?php else: ?>
            <h1>المكان غير موجود</h1>
        <?php endif; ?>
    </main>
</body>
</html>