
<?php
require_once 'db.php';   // يعرّف $pdo

$q        = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$area     = trim($_GET['area'] ?? '');
$error    = '';
$places   = [];
$categories = [];
$areas      = [];

// تحقق من جهة الخادم
if (mb_strlen($q) > 50) {
    $error = 'عبارة البحث طويلة، اكتبي أقل من 50 حرفًا.';
    $q = '';
}
if (mb_strlen($category) > 100) { $category = ''; }
if (mb_strlen($area) > 100)     { $area = ''; }

// رابط زر التصنيف (يحافظ على البحث والمنطقة)
function chipUrl($cat, $q, $area) {
    $p = [];
    if ($q !== '')    { $p['q'] = $q; }
    if ($area !== '') { $p['area'] = $area; }
    if ($cat !== '')  { $p['category'] = $cat; }
    $s = http_build_query($p);
    return 'explore.php' . ($s ? '?' . $s : '');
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

    $categories = $pdo->query("SELECT DISTINCT category FROM places ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    $areas      = $pdo->query("SELECT DISTINCT area FROM places ORDER BY area")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $error = 'حدث خطأ مؤقت، حاولي مرة أخرى لاحقًا.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>استكشاف الأماكن | دِيار</title>
  <link rel="stylesheet" href="explore.css?v=2">
</head>
<body>
<main class="explore">
  <header class="page-title">
    <h1>استكشف</h1>
    <p>كل حجر في المدينة يروي حكاية</p>
  </header>

  <!-- أزرار التصنيفات -->
  <nav class="chips" aria-label="التصنيفات">
    <a class="chip <?= $category === '' ? 'active' : '' ?>"
       href="<?= htmlspecialchars(chipUrl('', $q, $area)) ?>">الكل</a>
    <?php foreach ($categories as $c): ?>
      <a class="chip <?= $c === $category ? 'active' : '' ?>"
         href="<?= htmlspecialchars(chipUrl($c, $q, $area)) ?>">
        <?= htmlspecialchars($c) ?></a>
    <?php endforeach; ?>
  </nav>

  <!-- البحث والمنطقة -->
  <form id="searchForm" method="get" action="explore.php" class="filters">
    <?php if ($category !== ''): ?>
      <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
    <?php endif; ?>

    <input type="text" name="q" id="q" maxlength="50"
           placeholder="ابحثي عن مكان..." value="<?= htmlspecialchars($q) ?>">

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
      <a class="card" href="place.php?id=<?= (int)$p['place_id'] ?>">
        <?php if ($p['image_url']): ?>
          <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <?php else: ?>
          <div class="no-img">🌴</div>
        <?php endif; ?>
        <div class="card-body">
          <span class="tag"><?= htmlspecialchars($p['category']) ?></span>
          <h2><?= htmlspecialchars($p['name']) ?></h2>
          <p><?= htmlspecialchars(mb_substr($p['description'], 0, 90)) ?><?= mb_strlen($p['description']) > 90 ? '...' : '' ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </section>
</main>
<script src="explore.js"></script>
</body>
</html>