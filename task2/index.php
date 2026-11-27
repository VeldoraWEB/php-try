<?php
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['captcha_input'] ?? '');
    $correct_code = $_SESSION['captcha_code'] ?? '';

    if (strtolower($user_input) === $correct_code) {
        $message = '<p style="color: green; font-weight: bold;">Правильно</p>';
        unset($_SESSION['captcha_code']); 
    } else {
        $message = '<p style="color: red; font-weight: bold;">Не правильно</p>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Регистрация с CAPTCHA</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .form-box { width: 320px; }
        img { border: 1px solid #ccc; margin-bottom: 10px; }
        input[type="text"] { margin-bottom: 10px; padding: 5px; width: 100%; box-sizing: border-box; }
    </style>
</head>
<body>

    <h1>Регистрация</h1>
    
    <div class="form-box">
        <form method="POST" action="">
            <img src="captcha.php" alt="CAPTCHA"><br>
            
            <label>Введите строку:</label>
            <input type="text" name="captcha_input" required autocomplete="off">
            <button type="submit">ОК</button>
        </form>
        
        <?php echo $message; ?>
    </div>

</body>
</html>