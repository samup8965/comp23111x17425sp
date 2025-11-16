<?php

// Database Configurations

$host = "localhost"
$dbname = "x17425sp"
$username = "x17425sp"
$password = "9MC4Pw6Wd6uMwZijaN8/1tnWc1p23DDhJbzh+zVRqkA"

$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException e) {

    exit("Connection failed " , $e->getMessage())
}
?>