<?php
$cookie_name = "user";
$cookie_value = "John Doe";

// cookie berlaku 30 hari
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");

echo "Cookie berhasil dibuat!";
?>