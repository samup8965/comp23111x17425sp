<?php

require_once "includes/header.php";
require_once "db_connect.php";

$success = false;

try {
    $stmt = $pdo->prepare("CALL cleanup_old_terminations()");
    $stmt->execute();
    $success = true;
} catch (PDOException $e) {
    echo "Error running procedure: " . $e->getMessage();
}

$pdo = null;
?>



<div class="container">
    <?php if ($success): ?>
        <h2>Cleanup Completed</h2>
        <p>Old terminations have been deleted successfully.</p>
    <?php endif; ?>

    <a class="btn-back" href="index.php">Back to Home</a>
</div>
