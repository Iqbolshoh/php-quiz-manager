<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: ./index.php");
    exit;
}

if (empty($_SESSION['captcha'])) {
    $_SESSION['captcha'] = substr(uniqid(), -5);
}

// Default login credentials
$userName = 'admin';
$userPassword = '12345678';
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
        }

        form input {
            width: 100%;
            margin: 5px;
            padding: 5px;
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
        <input type="text" name="username" placeholder="Username">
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

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (empty($_POST['username'])) {
        echo "<p style='color:red'>Username maydonini töldiring!</p>";
        exit;
    }

    if (strlen($_POST['username']) < 3) {
        echo "<p style='color:red'>Username kamida 3 ta belgidan iborat bölişi kerak!</p>";
        exit;
    }

    if (!preg_match('/^[a-z0-9_]+$/', $_POST['username'])) {
        echo "<p style='color:red'>Username faqat a-z, 0-9 va _ belgilaridan iborat bölişi mumkin!</p>";
        exit;
    }

    if (empty($_POST['password'])) {
        echo "<p style='color:red'>Password maydonini töldiring!</p>";
        exit;
    }

    if (strlen($_POST['password']) < 8) {
        echo "<p style='color:red'>Password kamida 8 ta belgidan iborat bölişi kerak!</p>";
        exit;
    }

    if (empty($_POST['captcha'])) {
        echo "<p style='color:red'>Raqamça maydonini töldiring!</p>";
        exit;
    }

    if ($_SESSION['captcha'] != $_POST['captcha']) {
        echo "<p style='color:red'>Raqamça xato!</p>";
        exit;
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username !== $userName) {
        echo "<p style='color:red'>Bunaqa foydalanuvchi mavjud emas!</p>";
        exit;
    }

    if ($userPassword !== $password) {
        echo "<p style='color:red'>Parol xato!</p>";
        exit;
    }

    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $userName;
    header("Location: ./index.php");
    exit;
}
?>