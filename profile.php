<?php
/* DIYAR | دِيار — User profile (protected page)
   Only logged-in users can open it. Shows the user's own information.
    */

require 'auth.php';
require 'db.php';

require_login();   // visitors are sent to login.php

// Read the CURRENT user's data 
$stmt = $pdo->prepare('SELECT name, email, created_at FROM users WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// The account no longer exists so it ends the session
if (!$user) {
    header('Location: logout.php');
    exit;
}

$joined = date('Y/m/d', strtotime($user['created_at']));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حسابي | دِيار</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Reem+Kufi:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">

    <header class="auth-header">
        <a href="index.php" class="auth-brand">
            <img src="assets/palm.svg" alt="" class="auth-palm">
            <span class="auth-brand-ar">دِيار</span>
            <span class="auth-brand-en">DIYAR</span>
        </a>
    </header>

    <main class="auth-main">
        <section class="auth-card profile-card" aria-labelledby="auth-title">
            <img src="assets/palm.svg" alt="" class="auth-palm">
            <h1 id="auth-title">مرحبًا، <?= e($user['name']) ?></h1>
            <p class="auth-subtitle">هذه معلومات حسابك في دِيار</p>

            <dl class="profile-info">
                <div class="profile-row">
                    <dt>الاسم</dt>
                    <dd><?= e($user['name']) ?></dd>
                </div>
                <div class="profile-row">
                    <dt>البريد الإلكتروني</dt>
                    <dd dir="ltr"><?= e($user['email']) ?></dd>
                </div>
                <div class="profile-row">
                    <dt>تاريخ الانضمام</dt>
                    <dd><?= e($joined) ?></dd>
                </div>
            </dl>

            <div class="profile-actions">
                <a href="index.php" class="auth-btn">العودة للرئيسية</a>
                <a href="logout.php" class="auth-btn auth-btn--outline">تسجيل الخروج</a>
            </div>
        </section>
    </main>

</body>
</html>