<?php

require_once "includes/header.php";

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

<!DOCTYPE html>
<html>


<body>
<div class="container">
    <?php if ($success): ?>
        <h2>Cleanup Completed</h2>
        <p>Old terminations have been deleted successfully.</p>
    <?php endif; ?>

    <a class="btn-back" href="index.php">Back to Home</a>
</div>
</body>
</html>