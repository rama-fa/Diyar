<?php
/*
   Usage: require 'auth.php'; at the top of EVERY page before any HTML.
   Shared names (we must use the same names in each of our pages):
     $_SESSION['user_id'], $_SESSION['name']
     is_logged_in(), require_login(), csrf_field(), csrf_verify() , e()
   ===================================================================== */

// 1) Start the session once if is it the first time, with secure cookie settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');      // reject unknown session IDs
    session_set_cookie_params([
        'lifetime' => 0,                          // cookie ends when browser closes
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),  
        'httponly' => true,                       
        'samesite' => 'Lax',                      
    ]);
    session_start();              //حتسوي جلسه جديده : ف في السيرفر حتسوي بيانات الجلسه وكبدايه حتكون فاضيه 
}                                // و في المتصفح حترسل الكوكي اللي بيكون عباره عن رقم عشوائي طويل



// 2) Is someone logged in?
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);         //  الميثود هاذي بتشيك اذا اليوزر مسجل دخول او لا يعني هل في (يوزر_اي دي) مسجل او لا لو اي حترجعلي ترو
}                                               // واللي بيحط ال اي دي هي صفحة login.php



// 3) Protect a page: visitors are sent to the login page
//  فالفكره هنا لو عندي صفحه خاصه المفروض المستخدم ما يقدر يوصلها الا بعد تسجيل الدخول ف انا اضمن هذا الشي بانه استدعي هذه الميثود بداية الصفحه فتتنفذ ولو مسجل تكمل باقي الاكواد ولو لا تطرده
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');        // لو المستخدم مو مسجل دخول اطرده لصفحة تسجيل الدخول
        exit;
    }
}



/*================================================================
Cross Site Request Frogry: 


===================================================================*/


// 4) CSRF protection
function csrf_token(): string   //تولّد كلمة السر
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string   //تحط كلمة السر في الفورم ويكون في حقل مخفي مايشوفه المستخدم بس ينرسل مع الفورم.
{
    return '<input type="hidden" name="csrf_token" value="'
         . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_verify(): bool   //تتأكد من كلمة السر لما يوصل الفورم
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);   //  حنقارن القيمه اللي جات بالقيمه المخزنه ف اذا كان في تطابق حيرجع ترو مع الطلب من الفورم, واذا ما تطابقوا يرجع فولس وبيرفض الطلب
}


// 5) Output encoding (XSS protection): use for ANY user data printed into HTML
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}