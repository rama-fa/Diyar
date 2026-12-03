<?php
session_start();
if (empty($_SESSION['reviews_token'])) {
    $_SESSION['reviews_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/db.php';

$placeId = filter_input(INPUT_GET, 'place_id', FILTER_VALIDATE_INT);

if (!$placeId || $placeId < 1) {
    exit('رقم المكان غير صالح.');
}
$checkPlace = $pdo->prepare(
    "SELECT place_id FROM places WHERE place_id = ?"
);

$checkPlace->execute([$placeId]);

if (!$checkPlace->fetchColumn()) {
    http_response_code(404);
    exit('المكان غير موجود.');
}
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

    } elseif (($_POST['action'] ?? '') === 'delete') {

    $userId = filter_var(
        $_SESSION['user_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $reviewId = filter_input(
        INPUT_POST,
        'review_id',
        FILTER_VALIDATE_INT
    );

    if (!is_int($userId) || $userId < 1) {
        $message = 'يجب تسجيل الدخول أولاً.';

    } elseif (!is_int($reviewId) || $reviewId < 1) {
        $message = 'رقم التقييم غير صالح.';

    } else {

        $deleteReview = $pdo->prepare(
            "DELETE FROM reviews
             WHERE review_id = ?
             AND user_id = ?
             AND place_id = ?"
        );

        $deleteReview->execute([
            $reviewId,
            $userId,
            $placeId
        ]);

        if ($deleteReview->rowCount() === 1) {
            header('Location: reviews.php?place_id=' . $placeId);
            exit;
        } else {
            $message = 'لم يتم العثور على تقييم تملكينه لحذفه.';
        }
    }

} elseif (($_POST['action'] ?? '') === 'edit') {

    $userId = filter_var(
        $_SESSION['user_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $reviewId = filter_input(
        INPUT_POST, 'review_id', FILTER_VALIDATE_INT
    );

    $rating = filter_input(
        INPUT_POST, 'rating', FILTER_VALIDATE_INT
    );

    $commentInput = $_POST['comment'] ?? null;

    if (!is_int($userId) || $userId < 1) {
        $message = 'يجب تسجيل الدخول أولاً.';

    } elseif (!is_int($reviewId) || $reviewId < 1) {
        $message = 'رقم التقييم غير صالح.';

    } elseif (!is_int($rating) || $rating < 1 || $rating > 5) {
        $message = 'اختاري تقييمًا من 1 إلى 5.';

    } elseif (
        !is_string($commentInput) ||
        trim($commentInput) === '' ||
        mb_strlen(trim($commentInput), 'UTF-8') > 1000
    ) {
        $message = 'اكتبي تعليقًا لا يزيد عن 1000 حرف.';

    } else {

        $updateReview = $pdo->prepare(
            "UPDATE reviews
             SET rating = ?, comment = ?,
                 updated_at = CURRENT_TIMESTAMP
             WHERE review_id = ?
             AND user_id = ?
             AND place_id = ?"
        );

        $updateReview->execute([
            $rating,
            trim($commentInput),
            $reviewId,
            $userId,
            $placeId
        ]);

        header('Location: reviews.php?place_id=' . $placeId);
        exit;
    }

} elseif (($_POST['action'] ?? '') !== 'add') {
    $message = 'عملية غير صالحة.';

} elseif (empty($_SESSION['user_id'])) {
    $message = 'يجب تسجيل الدخول أولاً لإضافة تقييم.';

} else {

        $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
        $commentInput = $_POST['comment'] ?? null;

$comment = is_string($commentInput)
    ? trim($commentInput)
    : '';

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
    $userId = filter_var(
    $_SESSION['user_id'],
    FILTER_VALIDATE_INT
);

if (!is_int($userId) || $userId < 1) {
    $message = 'المستخدم غير صالح.';
} else {
    $checkUser = $pdo->prepare(
        "SELECT user_id FROM users WHERE user_id = ?"
    );

    $checkUser->execute([$userId]);

    if (!$checkUser->fetchColumn()) {
        $message = 'المستخدم غير موجود.';
    } else {
        $insert->execute([
            $userId,
            $placeId,
            $rating,
            $comment
        ]);

        header('Location: reviews.php?place_id=' . $placeId);
        exit;
    }
}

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

<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>التقييمات والتعليقات | دِيار</title>

    <link rel="stylesheet" href="assets/css/style.css">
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
       <input type="hidden" name="action" value="add">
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
                <?php if (
    !empty($_SESSION['user_id']) &&
    (int) $_SESSION['user_id'] === (int) $review['user_id']
): ?>

    <form method="post">
        <input type="hidden" name="action" value="edit">

        <input type="hidden" name="review_id"
               value="<?= (int)$review['review_id'] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['reviews_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label>تعديل عدد النجوم:</label>
        <input type="number" name="rating" min="1" max="5"
               value="<?= (int)$review['rating'] ?>" required>

        <label>تعديل التعليق:</label>
        <textarea name="comment" maxlength="1000" required><?= htmlspecialchars($review['comment'], ENT_QUOTES, 'UTF-8') ?></textarea>

        <button type="submit">حفظ التعديل</button>
    </form>

    <form method="post"
      onsubmit="return confirm('هل أنتِ متأكدة من حذف هذا التقييم؟');">

    <input type="hidden"
           name="action"
           value="delete">

    <input type="hidden"
           name="review_id"
           value="<?= (int)$review['review_id'] ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['reviews_token'], ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit">حذف التقييم</button>

</form>

<?php endif; ?>
            </article>

        <?php endforeach; ?>

    <?php endif; ?>
</section>

    </main>

</body>

</html>