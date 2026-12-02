<?php
/* DIYAR | دِيار — Log in
   Flow   : GET  -> show the form + "account created" message 
            POST -> CSRF check -> find user by email -> password_verify
                    -> new session ID -> save user in session -> index.php
 */

require 'auth.php';
require 'db.php';

// Already logged in? Go to the home page
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

// Read a text field from $_POST safely (missing or array => "")
function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}


// One-time success message from register.php
$flash = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

$form_error = '';
$old_email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify()) {
        $form_error = 'انتهت صلاحية الصفحة، حدّثها وحاول مرة أخرى.';
    } else {
        $email     = trim(post_text('email'));
        $password  = post_text('password');
        $old_email = $email;

        if ($email === '' || $password === '') {
            $form_error = 'الرجاء إدخال البريد الإلكتروني وكلمة المرور.';
        } else {
            // 1) Find the user by email (prepared statement)
            $stmt = $pdo->prepare('SELECT user_id, name, password_hash FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // 2) User found AND password matches the stored hash?
            if ($user && password_verify($password, $user['password_hash'])) {
                // 3) Success: new session ID (prevents session fixation)
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['name']    = $user['name'];
                unset($_SESSION['csrf_token']);   // fresh CSRF token for the new session

                header('Location: index.php');
                exit;
            }

            // Same message for "wrong email" and "wrong password"
            $form_error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | دِيار</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Reem+Kufi:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <script src="assets/js/auth.js"></script>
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
        <div class="auth-stage auth-stage--login">

            <section class="auth-card" aria-labelledby="auth-title">
                <img src="assets/palm.svg" alt="" class="auth-palm">
                <h1 id="auth-title">حيّاك الله</h1>
                <p class="auth-subtitle">المدينة نوّرت بك مجددًا</p>

                <?php if ($flash !== ''): ?>
                    <div class="auth-alert auth-alert--success" role="status"><?= e($flash) ?></div>
                <?php endif; ?>

                <?php if ($form_error !== ''): ?>
                    <div class="auth-alert" role="alert"><?= e($form_error) ?></div>
                <?php endif; ?>

                <form id="login-form" class="auth-form" action="login.php" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" dir="ltr"
                               value="<?= e($old_email) ?>"
                               autocomplete="email" maxlength="255" required>
                        <p class="field-error" id="email-error"></p>
                    </div>

                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input type="password" id="password" name="password" dir="ltr"
                               autocomplete="current-password" required>
                        <p class="field-error" id="password-error"></p>
                    </div>

                    <button type="submit" class="auth-btn">تسجيل الدخول</button>
                </form>

                <p class="auth-switch">
                    ليس لديك حساب؟ <a href="register.php" class="auth-switch-link">أنشئ حسابًا</a>
                </p>
            </section>

            <figure class="auth-image">
                <img src="assets/auth-madinah.jpg"
                     alt="المسجد النبوي الشريف وتحيط به أشجار النخيل">
            </figure>

        </div>
    </main>

</body>
</html>