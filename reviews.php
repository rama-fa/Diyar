<?php
session_start();
if (empty($_SESSION['reviews_token'])) {
    $_SESSION['reviews_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/db.php';

$placeId = 1;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
    !isset($_POST['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals(
        $_SESSION['reviews_token'],
        $_POST['csrf_token']
    )
) {
    $message = 'الطلب غير صالح، حدّثي الصفحة وحاولي مرة أخرى.';

} elseif (empty($_SESSION['user_id'])) {
    $message = 'يجب تسجيل الدخول أولاً لإضافة تقييم.';

} else {

        $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
        $comment = trim($_POST['comment'] ?? '');

        if ($rating === false || $rating === null ||
            $rating < 1 || $rating > 5) {

            $message = 'اختاري تقييمًا من 1 إلى 5.';

       } elseif ($comment === '' ||
          mb_strlen($comment, 'UTF-8') > 1000) {

    $message = 'اكتبي تعليقًا لا يزيد عن 1000 حرف.';

} else {

    $insert = $pdo->prepare(
        "INSERT INTO reviews
        (user_id, place_id, rating, comment)
        VALUES (?, ?, ?, ?)"
    );

}
    }
}

$stmt = $pdo->prepare(
    "SELECT * FROM reviews WHERE place_id = ?"
);

$stmt->execute([$placeId]);

$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>

<html lang=“ar” dir=“rtl”>

<head>

    <meta charset=“UTF-8”>

    <meta name=“viewport” content=“width=device-width, initial-scale=1.0”>

    <title>التقييمات والتعليقات | دِيار</title>

    <link rel=“stylesheet” href=“assets/css/style.css”>
    <link rel="stylesheet" href="assets/css/reviews.css?v=2">

</head>

<body>

    <main class="reviews-page">

        <h1>تقييمات الزوار ⭐</h1>

        <p>شاركنا تجربتك في أماكن المدينة المنورة</p>
        <section class="review-form">
    <h2>أضيفي تقييمك</h2>

    <?php if ($message !== ''): ?>
    <p role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['reviews_token'], ENT_QUOTES, 'UTF-8') ?>">
        <fieldset>
            <legend>اختاري عدد النجوم</legend>

            <label>
                <input type="radio" name="rating" value="1" required>
                ⭐
            </label>

            <label>
                <input type="radio" name="rating" value="2">
                ⭐⭐
            </label>

            <label>
                <input type="radio" name="rating" value="3">
                ⭐⭐⭐
            </label>

            <label>
                <input type="radio" name="rating" value="4">
                ⭐⭐⭐⭐
            </label>

            <label>
                <input type="radio" name="rating" value="5">
                ⭐⭐⭐⭐⭐
            </label>
        </fieldset>

        <label for="comment">اكتبي تعليقك:</label>
        <textarea id="comment" name="comment"
          rows="4" maxlength="1000" required
          placeholder="شاركينا تجربتك هنا..."></textarea>

<button type="submit">نشر التقييم</button>
</form>
</section>
<section class="reviews-list">
    <h2>آراء الزوار</h2>

    <?php if (empty($reviews)): ?>

        <p>لا توجد تقييمات لهذا المكان بعد.</p>

    <?php else: ?>

        <?php foreach ($reviews as $review): ?>

            <article class="review-card">
                <h3>زائر</h3>

                <p>
                    <?= str_repeat('⭐', (int)$review['rating']) ?>
                </p>

                <p>
                    <?= htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </article>

        <?php endforeach; ?>

    <?php endif; ?>
</section>

    </main>

</body>

</html>