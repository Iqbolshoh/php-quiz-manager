<?php
require_once __DIR__ . '/bootstrap.php';

if (is_logged_in()) {
    header("Location: ./index.php");
    exit;
}

// Default login credentials
$userName = 'admin';
$userPassword = '12345678';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $captcha = trim((string) ($_POST['captcha'] ?? ''));
    $expectedCaptcha = (string) ($_SESSION['captcha'] ?? '');

    // A captcha is valid for one attempt only.
    unset($_SESSION['captcha']);

    if ($username === '') {
        $error = "Username maydonini töldiring!";
    } elseif (strlen($username) < 3) {
        $error = "Username kamida 3 ta belgidan iborat bölişi kerak!";
    } elseif (!preg_match('/^[a-z0-9_]+$/', $username)) {
        $error = "Username faqat a-z, 0-9 va _ belgilaridan iborat bölişi mumkin!";
    } elseif ($password === '') {
        $error = "Password maydonini töldiring!";
    } elseif (strlen($password) < 8) {
        $error = "Password kamida 8 ta belgidan iborat bölişi kerak!";
    } elseif ($captcha === '') {
        $error = "Raqamça maydonini töldiring!";
    } elseif ($expectedCaptcha === '' || !hash_equals($expectedCaptcha, $captcha)) {
        $error = "Raqamça xato!";
    } elseif (!hash_equals($userName, $username) || !hash_equals($userPassword, $password)) {
        $error = "Login yoki parol xato!";
    } else {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $userName;
        header("Location: ./index.php");
        exit;
    }
}

if (empty($_SESSION['captcha'])) {
    $_SESSION['captcha'] = substr(bin2hex(random_bytes(4)), -5);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PHP Quiz Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }

        form {
            width: 300px;
            border: 1px solid black;
            border-radius: 15px;
            padding: 40px 70px;
            max-width: calc(100vw - 32px);
        }

        @media (max-width: 480px) {
            form {
                padding: 32px 28px;
            }
        }

        form input {
            width: 100%;
            margin: 5px;
            padding: 5px;
        }

        .error {
            color: #dc2626;
            margin: 5px;
        }

        form button {
            width: 100%;
            margin: 7px;
            padding: 8px 15px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

    <form action="" method="post">
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <input type="password" name="password" placeholder="Password">
        <input type="text" name="captcha" placeholder="Raqamça" style="width: 50%;">
        <p style="font-size: 28px;font-weight: bold;letter-spacing: 8px;transform: rotate(-3deg);user-select: none;-webkit-user-select: none;cursor: default;font-family: monospace; "
            oncopy="return false"
            oncut="return false"
            oncontextmenu="return false">
            <?= $_SESSION['captcha'] ?>
        </p>
        <button type="submit">Kirish</button>
    </form>

</body>

</html>
