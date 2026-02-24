<?php
$password = "12345";   // plain password
$hashed = password_hash($password, PASSWORD_DEFAULT);
echo $hashed;
?>