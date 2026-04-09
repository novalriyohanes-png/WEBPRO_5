<?php
require_once 'start.php';

// set session
$_SESSION['username'] = 'JohnDoe';
$_SESSION['favorite_color'] = 'Blue';

echo "Session berhasil diset!";
?>