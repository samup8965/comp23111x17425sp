<?php

require_once = "db_connect.php"
require_once = "includes/header.php"


$errors = [];
$success = false;
$employee = null;

// Search for employee

if (isset($_GET['search']) && !empty($_GET['employee_id'])) {
    $search_submitted = true;
    $employee_id = trim($_GET['employee_id']);
    
    try {
        $search_sql = "SELECT 
                        e.employee_id,
                        e.name,
                        e.salary,
                        r.role_name,
                        d.department_name
                    FROM employee e
                    INNER JOIN role r ON e.role_id = r.role_id
                    INNER JOIN department d ON r.department_id = d.department_id
                    WHERE e.employee_id = ?";
        
        $stmt = $pdo->prepare($search_sql);
        $stmt->execute([$employee_id]);
        $employee = $stmt->fetch();
        
        if (!$employee) {
            $errors[] = "Employee with ID '$employee_id' not found";
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}

// Process Promotion

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["promote"])) {


    $employee_id = trim($_POST["employee_id"]);
    $current_salary = floatval($_POST["current_salary"]);
    $percentage_increase = trim($_POST["percentage_increase"]);

    // SERVER-SIDE VALIDATION

    if (empty($percentage_increase)) {
        $errors[] = "Percentage increase is required";
    } elseif (!is_numeric($percentage_increase)) {
        $errors[] = "Percentage increase must be a number";
    } elseif ($percentage_increase <= 0) {
        $errors[] = "Percentage increase must be greater than 0";
    }


    // Calculate new salary
    if(empty($errors)) {
        $increase_multiplier = 1 + ($percentage_increase / 100)
        $new_salart = round($current_salary * $increase_multiplier, 2);
    }

    if (empty($errors)) {
        try {
            $sql = "UPDATE employee SET salary = ? WHERE employee_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt -> execute([$new_salary, $employee_id]);


            $sucess = true
        }
    } catch (PDOException $e) {
        $errors[] = "Error processing promotion " . $e->getMessage();
    }

}

?>

<div class="container">
    <h2>Process Employee Promotion</h2>
    <p class="subtitle">Award pay raises and process promotions</p>
    
    <!-- Success Message -->
    <?php if ($success): ?>
        <div class="success-message">
            <h3>✓ Promotion Processed Successfully!</h3>
            <p><strong><?php echo htmlspecialchars($employee['name']); ?></strong> (ID: <?php echo htmlspecialchars($employee['employee_id']); ?>) has received a pay raise.</p>
            
            <div class="salary-comparison">
                <div class="salary-box">
                    <div class="salary-label">Previous Salary</div>
                    <div class="salary-amount">£<?php echo number_format($current_salary, 2); ?></div>
                </div>
                
                
                <div class="salary-box highlight">
                    <div class="salary-label">New Salary</div>
                    <div class="salary-amount">£<?php echo number_format($new_salary, 2); ?></div>
                </div>
            </div>
            
            <div class="increase-details">
                <p><strong>Increase:</strong> <?php echo number_format($percentage_increase, 2); ?>% (+£<?php echo number_format($salary_increase, 2); ?>)</p>
            </div>
            
            <div class="success-actions">
                <a href="promote_employee.php" class="btn-action">Process Another Promotion</a>
                <a href="employee_profile.php?id=<?php echo $employee['employee_id']; ?>" class="btn-secondary">View Profile</a>
                <a href="employee_management.php" class="btn-secondary">Back to Management</a>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <h3>Please fix the following errors:</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <!-- Search Form -->
    <?php if (!$employee || $success): ?>
    <div class="search-box">
        <form method="GET">
            <h3>Search Employee</h3>
            <p>Enter the employee ID to process their promotion</p>
            <div class="search-row">
                <input 
                    type="text" 
                    name="employee_id" 
                    placeholder="Enter Employee ID (e.g., 14316158)" 
                    required
                    value="<?php echo htmlspecialchars($_GET['employee_id'] ?? ''); ?>"
                    class="search-input"
                >
                <button type="submit" name="search" class="btn-search">Search</button>
            </div>
        </form>
    </div>
    <?php endif; ?>
    
    <!-- Promotion Form -->
    <?php if ($employee && !$success): ?>
    <div class="promotion-form-container">
        
        <!-- Employee Info Card -->
        <div class="employee-info-card">
            <h3>Employee Information</h3>
            <div class="info-row">
                <span class="label">Name:</span>
                <span class="value"><?php echo htmlspecialchars($employee['name']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Employee ID:</span>
                <span class="value"><?php echo htmlspecialchars($employee['employee_id']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Position:</span>
                <span class="value"><?php echo htmlspecialchars($employee['role_name']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Department:</span>
                <span class="value"><?php echo htmlspecialchars($employee['department_name']); ?></span>
            </div>
            <div class="info-row highlight">
                <span class="label">Current Salary:</span>
                <span class="value salary">£<?php echo number_format($employee['salary'], 2); ?></span>
            </div>
        </div>
        
        <!-- Promotion Form -->
        <form method="POST" class="promotion-form">
            <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($employee['employee_id']); ?>">
            <input type="hidden" name="current_salary" value="<?php echo $employee['salary']; ?>">
            
            <h3>Promotion Details</h3>
            
            <div class="form-group">
                <label for="percentage_increase">Percentage Increase (%): <span class="required">*</span></label>
                <input 
                    type="number" 
                    id="percentage_increase" 
                    name="percentage_increase" 
                    required
                    min="0.01"
                    max="100"
                    step="0.01"
                    placeholder="e.g., 3.4"
                    value="<?php echo htmlspecialchars($_POST['percentage_increase'] ?? ''); ?>"
                >
            </div>
            
            <div class="form-actions">
                <button type="submit" name="promote" class="btn-promote">Process Promotion</button>
                <a href="promote_employee.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>

