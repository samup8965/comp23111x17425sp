<?php
require_once "includes/header.php";


try {
    $stmt = $pdo->prepare("CALL cleanup_old_terminations()");
    $stmt->execute();
} catch (PDOException $e) {
    echo "Error running procedure " . $e->getMessage();
}

$pdo = null;




?>