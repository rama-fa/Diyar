<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('طلب غير صالح');
    }

    $place_id = (int) ($_POST['place_id'] ?? 0);

    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare(
            "INSERT INTO favorites (user_id, place_id)
             SELECT ?, place_id FROM places WHERE place_id = ?
             ON DUPLICATE KEY UPDATE place_id = favorites.place_id"
        );
        $stmt->execute([$user_id, $place_id]);
    }

    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare(
            "DELETE FROM favorites
             WHERE user_id = ? AND place_id = ?"
        );
        $stmt->execute([$user_id, $place_id]);
    }

    header("Location: favorites.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT places.*
     FROM favorites
     JOIN places ON favorites.place_id = places.place_id
     WHERE favorites.user_id = ?"
);

$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$places = $pdo->query(
    "SELECT place_id, name FROM places ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المفضلة | دِيار</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="favorites.css">
</head>
<body>

<main class="saved-container">

    <a class="back-link" href="index.php">العودة للرئيسية</a>

    <h1>أماكني المفضلة</h1>
    <p>احتفظ بأماكنك المفضلة في المدينة المنورة</p>

    <form method="POST" class="add-form">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <select name="place_id" required>
            <option value="">اختر المكان</option>

            <?php foreach ($places as $place): ?>
                <option value="<?= (int) $place['place_id'] ?>">
                    <?= htmlspecialchars($place['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit" name="add">
            إضافة للمفضلة
        </button>

    </form>

    <div class="saved-grid">

        <?php foreach ($items as $row): ?>

            <article class="saved-card">

                <img src="<?= htmlspecialchars($row['image_url'] ?? '') ?>"
                     alt="<?= htmlspecialchars($row['name']) ?>">

                <div class="saved-content">

                    <h2><?= htmlspecialchars($row['name']) ?></h2>

                    <p><?= htmlspecialchars($row['description'] ?? '') ?></p>

                    <form method="POST">

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <input type="hidden" name="place_id"
                               value="<?= (int) $row['place_id'] ?>">

                        <button class="delete-btn" name="delete">
                            إزالة من المفضلة
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if (empty($items)): ?>
        <p class="empty-message">لم تضف أي أماكن للمفضلة بعد.</p>
    <?php endif; ?>

</main>

</body>
</html>