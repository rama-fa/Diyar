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

    if (isset($_POST['add'])) {

        $place_id = (int) ($_POST['place_id'] ?? 0);
        $visit_date = $_POST['visit_date'] ?? '';

        $date = DateTime::createFromFormat('!Y-m-d', $visit_date);

        if ($date && $date->format('Y-m-d') === $visit_date
            && $visit_date >= date('Y-m-d')) {

            $stmt = $pdo->prepare(
                "INSERT INTO journey_items
                 (user_id, place_id, visit_date)
                 SELECT ?, place_id, ?
                 FROM places WHERE place_id = ?"
            );

            $stmt->execute([
                $user_id,
                $visit_date,
                $place_id
            ]);
        }
    }

    if (isset($_POST['delete'])) {

        $item_id = (int) ($_POST['item_id'] ?? 0);

        $stmt = $pdo->prepare(
            "DELETE FROM journey_items
             WHERE item_id = ? AND user_id = ?"
        );

        $stmt->execute([$item_id, $user_id]);
    }

    header("Location: journey.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT journey_items.item_id,
            journey_items.visit_date,
            places.name,
            places.description,
            places.image_url
     FROM journey_items
     JOIN places
     ON journey_items.place_id = places.place_id
     WHERE journey_items.user_id = ?
     ORDER BY journey_items.visit_date ASC"
);

$stmt->execute([$user_id]);
$journeyItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$places = $pdo->query(
    "SELECT place_id, name FROM places ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رحلتي | دِيار</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="favorites.css">
</head>
<body>

<main class="saved-container">

    <a class="back-link" href="index.php">العودة للرئيسية</a>

    <h1>خطط لرحلتك</h1>
    <p>اختر وجهاتك وحدد موعد زيارتك للمدينة المنورة</p>

    <form method="POST" class="add-form">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <select name="place_id" required>

            <option value="">اختر الوجهة</option>

            <?php foreach ($places as $place): ?>
                <option value="<?= (int) $place['place_id'] ?>">
                    <?= htmlspecialchars($place['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <input type="date" name="visit_date"
               min="<?= date('Y-m-d') ?>" required>

        <button type="submit" name="add">
            إضافة للرحلة
        </button>

    </form>

    <div class="saved-grid">

        <?php foreach ($journeyItems as $row): ?>

            <article class="saved-card">

                <img src="<?= htmlspecialchars($row['image_url'] ?? '') ?>"
                     alt="<?= htmlspecialchars($row['name']) ?>">

                <div class="saved-content">

                    <h2><?= htmlspecialchars($row['name']) ?></h2>

                    <p><?= htmlspecialchars($row['description'] ?? '') ?></p>

                    <p class="visit-date">
                        تاريخ الزيارة:
                        <?= htmlspecialchars($row['visit_date']) ?>
                    </p>

                    <form method="POST">

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <input type="hidden" name="item_id"
                               value="<?= (int) $row['item_id'] ?>">

                        <button class="delete-btn" name="delete">
                            إزالة من الرحلة
                        </button>

                    </form>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if (empty($journeyItems)): ?>
        <p class="empty-message">لم تضف أي وجهات لرحلتك بعد.</p>
    <?php endif; ?>

</main>

</body>
</html>