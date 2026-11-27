<?php

session_start();

$chars = 'abcdefghijkmnpqrstuvwxyz23456789'; 
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[rand(0, strlen($chars) - 1)];
}

$_SESSION['captcha_code'] = strtolower($code);
$image = imagecreatefromjpeg('noise.jpg');
$color = imagecolorallocate($image, 0, 0, 0);
$font = 'C:\Windows\Fonts\arial.ttf'; 

$x = 10; 
for ($i = 0; $i < strlen($code); $i++) {
    $size = rand(18, 30); 
    $y = rand(35, 45);   

    imagettftext($image, $size, 0, $x, $y, $color, $font, $code[$i]);
    $x += 40; 
}

header('Content-Type: image/jpeg');
imagejpeg($image);

imagedestroy($image);
?>