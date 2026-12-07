<?php
// Local (XAMPP)
// $connect = new PDO('mysql:host=127.0.0.1:3306;dbname=spcinemas;charset=utf8mb4', 'root', '');

// Live server — comment out the local line above and uncomment this one when deploying:
$connect = new PDO('mysql:host=localhost;dbname=spcinemas;charset=utf8mb4', 'spcinemas', 'SpPfrtHmmWRY4K6r');

$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);