<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>DIYAR | دِيار</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/home.css?v=3">
</head>
<body>

<!-- Navigation Bar -->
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

<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">أهلًا بك في طيبة الطيبة</span>
        <h1>للمدينة حكايات...<br>اكتشف حكايتك فيها</h1>
        <a href="#categories" class="hero-btn">ابدأ رحلتك</a>
    </div>
</section>

<section class="categories" id="categories">
    <div class="categories-heading">
        <h2>تصنيفات الرحلة</h2>
        <p>اختر ما يلامس روحك</p>
    </div>

    <div class="categories-grid">
        <a href="explore.php" class="category-card">
            <img src="assets/landmark.jpeg" alt="المعالم التاريخية والدينية">
            <h3>المعالم التاريخية والدينية</h3>
        </a>

        <a href="explore.php" class="category-card">
            <img src="assets/f.jpeg" alt="الطبيعة والمزارع">
            <h3>الطبيعة والمزارع</h3>
        </a>

        <a href="explore.php" class="category-card">
            <img src="assets/museum.jpeg" alt="المتاحف والثقافات">
            <h3>المتاحف والثقافات</h3>
        </a>

        <a href="explore.php" class="category-card">
            <img src="assets/cafe.jpeg" alt="المقاهي والمطاعم">
            <h3>المقاهي والمطاعم</h3>
        </a>
    </div>
</section>

<section class="featured" id="featured">
    <div class="featured-heading">
        <h2>وجهات تستحق الاكتشاف</h2>
        <p>أماكن مميزة تنتظرك في المدينة المنورة</p>
    </div>

    <div class="featured-grid">

        <!-- المسجد النبوي الشريف -->
        <div class="featured-card">
            <img src="assets/nabawi.jpeg" alt="المسجد النبوي الشريف" class="featured-image">
            <div class="featured-card-content">
                <span class="featured-tag">معالم دينية</span>
                <h3>المسجد النبوي الشريف</h3>
                <p>من أعظم المعالم الإسلامية في المدينة المنورة، ويتميز بقبته الخضراء وساحاته الواسعة ومكانته الدينية العظيمة.</p>
                <a href="place.php?id=1" class="featured-btn">اكتشف المزيد</a>
            </div>
        </div>

        <!-- مسجد قباء -->
        <div class="featured-card">
            <img src="assets/quba.jpeg" alt="مسجد قباء" class="featured-image">
            <div class="featured-card-content">
                <span class="featured-tag">معالم دينية</span>
                <h3>مسجد قباء</h3>
                <p>أول مسجد بُني في الإسلام، وأحد أبرز معالم المدينة المنورة.</p>
                <a href="place.php?id=2" class="featured-btn">اكتشف المزيد</a>
            </div>
        </div>

        <!-- جبل أحد -->
        <div class="featured-card">
            <img src="assets/uhud.jpeg" alt="جبل أحد" class="featured-image">
            <div class="featured-card-content">
                <span class="featured-tag">معالم تاريخية</span>
                <h3>جبل أحد</h3>
                <p>من أشهر معالم المدينة المنورة، ويرتبط بأحداث غزوة أحد.</p>
                <a href="place.php?id=3" class="featured-btn">اكتشف المزيد</a>
            </div>
        </div>

    </div>

    <div class="featured-more">
        <a href="explore.php" class="featured-more-btn">
            استكشف جميع الوجهات ←
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer" dir="rtl">
    <div class="footer-content">
        <div class="footer-about">
            <h2>دِيار 🌴</h2>
            <p>
                دليلك لاكتشاف جمال المدينة المنورة،
                من معالمها التاريخية إلى أجمل وجهاتها.
            </p>
        </div>

        <div class="footer-links">
            <h3>روابط سريعة</h3>
            <a href="index.php">الرئيسية</a>
            <a href="explore.php">استكشف</a>
            <a href="nearby.php">القريب مني</a>
            <a href="favorites.php">المفضلة</a>
            <a href="journey.php">رحلتي</a>
        </div>

        <div class="footer-contact">
            <h3>تواصل معنا</h3>
            <p>المدينة المنورة، المملكة العربية السعودية</p>
            <p>اكتشف المدينة بطريقتك الخاصة</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>©️ 2026 دِيار | جميع الحقوق محفوظة</p>
    </div>
</footer>

</body>
</html>