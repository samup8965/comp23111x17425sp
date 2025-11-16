<?php
// Database Configurations
$host = "dbhost.cs.man.ac.uk";  
$dbname = "x17425sp"; 
$username = "x17425sp";
$password = "9MC4Pw6Wd6uMwZijaN8/1tnWc1p23DDhJbzh+zVRqkA";  

// Set PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
];

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
    
    
} catch (PDOException $e) {  
    die("Connection failed: " . $e->getMessage());  
}
?>