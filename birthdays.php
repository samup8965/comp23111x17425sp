<?php

require_once "db_connect.php";
require_once "includes/header.php"


$sql = "SELECT e.employee_id, e.name, e.dob
  FROM employee e
  WHERE MONTH(e.dob) = MONTH(CURDATE())
  ORDER BY DAY(e.dob) ASC;
"


try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $employees = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    $employees = [];
    $employees_count = 0;
}

// Gets the current month in a word format
$current_month = date("F")
?>


<!-- Some HTML to display the birthday employees -->

<div class="container"> 
    <h2>Birthday Cards - <?php echo $current_month; ?></h2>
    <p class="subtitle">Employees with birthdays this month</p>


    <!-- Employee cards grid -->
    <div class="employee-grid">
        <?php if (empty($employees)): ?>
            <p>No birthdays this month!</p>
        <?php else: ?>
            <!-- Loop through each employee and create a card -->
            <?php foreach ($employees as $employee): ?>
                <div class="employee-card">
                    <h3 class="employee-name"> 
                        <?php echo htmlspecialchars($employee["name"]); ?>
                    </h3>

                    <p class="employee-birthday">
                         Birthday: <?php echo date('F jS', strtotime($employee["dob"])); ?>
                    </p>

                    <p class="employee-birthday-date">
                        <?php echo date('d/m/Y', strtotime($employee["dob"])); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
require_once 'includes/footer.php';
?>