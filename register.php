<?php
/* DIYAR | دِيار — Create account
   Flow   : GET  -> show the form
            POST -> CSRF check -> validate -> check email -> hash -> INSERT
                    -> redirect to login.php with a success message
    */

require 'auth.php';
require 'db.php';

// Already logged in? No need to register again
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

$errors     = [];                          // field name => error message
$form_error = '';                          // general message at the top of the form
$old        = ['name' => '', 'email' => '']; // values to refill after an error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify()) {
        $form_error = 'انتهت صلاحية الصفحة، حدّثها وحاول مرة أخرى.';
    } else {
        // 1) Read input
        $name     = trim(post_text('name'));
        $email    = trim(post_text('email'));
        $password = post_text('password');
        $confirm  = post_text('confirm_password');

        $old['name']  = $name;
        $old['email'] = $email;

        // 2) Validate (same rules as auth.js)
        if ($name === '') {
            $errors['name'] = 'الرجاء إدخال الاسم.';
        } elseif (!preg_match('/^[\p{L}\s]{2,100}$/u', $name)) {
            $errors['name'] = 'الاسم من 2 إلى 100 حرف، بدون أرقام أو رموز.';
        }

        if ($email === '') {
            $errors['email'] = 'الرجاء إدخال البريد الإلكتروني.';
        } elseif (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'صيغة البريد الإلكتروني غير صحيحة.';
        }

        if ($password === '') {
            $errors['password'] = 'الرجاء إدخال كلمة المرور.';
        } elseif (mb_strlen($password) > 64 || strlen($password) > 72) {
            $errors['password'] = 'كلمة المرور طويلة جدًا.';
        } elseif (
            mb_strlen($password) < 8
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[0-9]/', $password)
            || !preg_match('/[^A-Za-z0-9]/', $password)
        ) {
            $errors['password'] = 'كلمة المرور لا تحقق جميع الشروط.';
        }

        if ($confirm === '') {
            $errors['confirm_password'] = 'الرجاء تأكيد كلمة المرور.';
        } elseif ($confirm !== $password) {
            $errors['confirm_password'] = 'كلمتا المرور غير متطابقتين.';
        }

        // 3) Is the email already registered?
        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'هذا البريد الإلكتروني مسجّل مسبقًا.';
            }
        }

        // 4) Hash the password and save the user
        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)'
                );
                $stmt->execute([$name, $email, $hash]);

                $_SESSION['flash_success'] = 'تم إنشاء حسابك بنجاح، سجّل دخولك الآن.';
                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {          // UNIQUE email (race condition)
                    $errors['email'] = 'هذا البريد الإلكتروني مسجّل مسبقًا.';
                } else {
                    error_log('Register failed: ' . $e->getMessage());
                    $form_error = 'تعذّر إنشاء الحساب حاليًا، حاول مرة أخرى لاحقًا.';
                }
            }
        }
    }
}

// Small helpers for the HTML below
function field_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? 'is-invalid' : '';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب | دِيار</title>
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
        <div class="auth-stage auth-stage--register">

            <section class="auth-card" aria-labelledby="auth-title">
                <img src="assets/palm.svg" alt="" class="auth-palm">
                <h1 id="auth-title">انضم إلى دِيارك</h1>
                <p class="auth-subtitle">ابدأ حكايتك مع المدينة</p>

                <?php if ($form_error !== ''): ?>
                    <div class="auth-alert" role="alert"><?= e($form_error) ?></div>
                <?php endif; ?>

                <form id="register-form" class="auth-form" action="register.php" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name">الاسم</label>
                        <input type="text" id="name" name="name"
                               class="<?= field_class($errors, 'name') ?>"
                               value="<?= e($old['name']) ?>"
                               autocomplete="name" maxlength="100" required>
                        <p class="field-error" id="name-error"><?= e($errors['name'] ?? '') ?></p>
                    </div>

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" dir="ltr"
                               class="<?= field_class($errors, 'email') ?>"
                               value="<?= e($old['email']) ?>"
                               autocomplete="email" maxlength="255" required>
                        <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
                    </div>

                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input type="password" id="password" name="password" dir="ltr"
                               class="<?= field_class($errors, 'password') ?>"
                               autocomplete="new-password" aria-describedby="password-rules" required>
                        <ul class="password-rules" id="password-rules">
                            <li data-rule="length">8 أحرف على الأقل</li>
                            <li data-rule="upper">حرف إنجليزي كبير (A-Z)</li>
                            <li data-rule="lower">حرف إنجليزي صغير (a-z)</li>
                            <li data-rule="digit">رقم (0-9)</li>
                            <li data-rule="symbol">رمز مثل ! @ # $</li>
                        </ul>
                        <p class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></p>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">تأكيد كلمة المرور</label>
                        <input type="password" id="confirm_password" name="confirm_password" dir="ltr"
                               class="<?= field_class($errors, 'confirm_password') ?>"
                               autocomplete="new-password" required>
                        <p class="field-error" id="confirm_password-error"><?= e($errors['confirm_password'] ?? '') ?></p>
                    </div>

                    <button type="submit" class="auth-btn">إنشاء حساب</button>
                </form>

                <p class="auth-switch">
                    لديك حساب؟ <a href="login.php" class="auth-switch-link">سجّل الدخول</a>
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