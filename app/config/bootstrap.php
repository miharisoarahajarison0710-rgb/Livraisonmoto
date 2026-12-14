<?php

require __DIR__ . '/../../vendor/autoload.php';

date_default_timezone_set('Indian/Antananarivo');

$host = "localhost";
$dbname = "livraison_moto";
$user = "root";
$password = "";

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

Flight::register('db', 'PDO', array(
    $dsn,
    $user,
    $password,
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    )
));