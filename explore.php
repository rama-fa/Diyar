

<?php
require_once 'db.php';          // يعرّف $pdo (تأكدي من اسمه في db.php)

$q        = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$area     = trim($_GET['area'] ?? '');
$error    = '';
$places   = [];

// تحقق من جهة الخادم
if (mb_strlen($q) > 50) {
    $error = 'عبارة البحث طويلة، اكتبي أقل من 50 حرفًا.';
    $q = '';
}

try {
    $sql = "SELECT place_id, name, description, category, area, image_url
            FROM places WHERE 1=1";
    $params = [];

    if ($q !== '') {
        $sql .= " AND (name LIKE :q1 OR description LIKE :q2)";
        $params[':q1'] = '%' . $q . '%';
        $params[':q2'] = '%' . $q . '%';
    }
    if ($category !== '') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    if ($area !== '') {
        $sql .= " AND area = :area";
        $params[':area'] = $area;
    }
    $sql .= " ORDER BY name";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $places = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // قوائم التصفية
    $categories = $pdo->query("SELECT DISTINCT category FROM places ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    $areas      = $pdo->query("SELECT DISTINCT area FROM places ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $error = 'حدث خطأ مؤقت، حاولي مرة أخرى لاحقًا.';
    $categories = $areas = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>استكشاف الأماكن | دِيار</title>
  <link rel="stylesheet" href="explore.css">
</head>
<body>
<main class="explore">
  <h1>استكشفي أماكن المدينة المنورة</h1>

  <form id="searchForm" method="get" action="explore.php" class="filters">
    <input type="text" name="q" id="q" maxlength="50"
           placeholder="ابحثي عن مكان..." value="<?= htmlspecialchars($q) ?>">

    <select name="category">
      <option value="">كل التصنيفات</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>" <?= $c === $category ? 'selected' : '' ?>>
          <?= htmlspecialchars($c) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="area">
      <option value="">كل المناطق</option>
      <?php foreach ($areas as $a): ?>
        <option value="<?= htmlspecialchars($a) ?>" <?= $a === $area ? 'selected' : '' ?>>
          <?= htmlspecialchars($a) ?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit">بحث</button>
    <a href="explore.php" class="reset">مسح</a>
  </form>

  <p id="clientMsg" class="msg" hidden></p>
  <?php if ($error): ?><p class="msg"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <section class="grid">
    <?php if (!$places && !$error): ?>
      <p class="empty">لا توجد أماكن مطابقة لبحثك.</p>
    <?php endif; ?>

    <?php foreach ($places as $p): ?>
      <article class="card">
        <?php if ($p['image_url']): ?>
          <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <?php else: ?>
          <div class="no-img">🌴</div>
        <?php endif; ?>
        <div class="card-body">
          <h2><?= htmlspecialchars($p['name']) ?></h2>
          <span class="tag"><?= htmlspecialchars($p['category']) ?></span>
          <span class="tag"><?= htmlspecialchars($p['area']) ?></span>
          <p><?= htmlspecialchars(mb_substr($p['description'], 0, 80)) ?>...</p>
          <a class="btn" href="place.php?id=<?= (int)$p['place_id'] ?>">عرض التفاصيل</a>
        </div>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<script src="explore.js"></script>
</body>
</html>