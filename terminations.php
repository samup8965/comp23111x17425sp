<?php

require_once "db_connect.php"
require_once "includes/header.php"


// Process form submission

$error_messages = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $employee_id = isset($_POST["employee_id"]) ? trim($_POST["employee_id"]) : "";

    $termination_reason = isset($_POST["termination_reason"]) ? trim($_POST["termination_reason"]) : "";

    $deleted_by = isset($_POST["deleted_by"]) ? trim($_POST["deleted_by"]) : "";

    // SERVER SIDE VALIDATION

    if (empty($employee_id)) {
        $error_messages[] = "Please enter an employee ID to delete";
    } elseif (empty($termination_reason)) {
        $error_messages[] = "Please provide a termination reason";
    } elseif (empty($termination_reason)) {
        $error_messages[] = "Please provide a termination reason.";
    } elseif (strlen($termination_reason) < 10) {
        $error_messages[] = "Termination reason must be at least 10 characters.";
    } elseif (strlen($termination_reason) > 500) {
        $error_messages[] = "Termination reason must not exceed 500 characters.";
    }
    
    
    
    elseif (empty($deleted_by)) {
        $error_messages[] = "Please enter your employee ID"
    } else {
        try {
            // We need to check if employee exists and get their details

            $sql = "SELECT e.employee_id, e.name, r.role_name d.department_name
            FROM employee e
            INNER JOIN role r on e.role_id = r.role_id
            INNER JOIN department d ON r.department_id = d.department_id
            WHERE e.employee_id = :employee_id"

            $stmt = $pdo->prepare($sql);
            $stmt->execute([":employee_id" => $employee_id]);
            $employee_details = $stmt->fetch();

            if (!$employee_details) {
                $error_messages[] = "Employee ID " . htmlspecialchars($employee_id) . "does not exist";
            } else {
                // Now we check if the deleted_by employee ID exists

                $sql = "SELECT employee_id FROM employee WHERE employee_id = :deleted_by"
                $stmt = $pdo->prepare($sql);
                $stmt->execute([":deleted_by" => $deleted_by]);
                $deleter_details = $stmt->fetch();

                if (!$deleter_details) {
                    $error_messages[] = "Invalid 'Deleted By' employee ID"

                } else {
                    // All validations passed so we can log and delete


                    // First log into contract_termination_log

                    $log_sql = "INSERT INTO contract_termination_log
                    (employee_id, employee_name, role_name, department_name, termination_reason, termination_date, termination_time, deleted_by_employee_id)
                    VALUES
                    (:employee_id, :employee_name, :role_name, :department_name, :termination_reason, CURDATE(), CURTIME(), deleted_by)";

                    $log_stmt = $pdo->prepare($log_sql);
                    $log_stmt->execute([
                        ":employee_id" => $employee_details["employee_id"],
                        ":employee_name" => $employee_details["name"],
                        ":role_name" => $employee_details["role_name"],
                        ":department_name" => $employee_details["depertmant_name"],
                        ":termination_reason" => $termination_reason,
                        ":deleted_by" => $deleted_by
                    ]);


                    // Now we can delee the employee

                    // 2. Delete the employee
                    $delete_sql = "DELETE FROM employee WHERE employee_id = :employee_id";
                    $delete_stmt = $pdo->prepare($delete_sql);
                    $delete_stmt->execute([':employee_id' => $employee_id]);
                    
                    $success_message = "Employee " . htmlspecialchars($employee_details['name']) . 
                                      " (ID: " . htmlspecialchars($employee_id) . 
                                      ") has been successfully terminated and logged.";
                    
                    // Clear form fields after success
                    $employee_id = '';
                    $termination_reason = '';
                    $deleted_by = '';
                }
            }
        } catch (PDOException $e) {
            $error_message = "Database error " . $e->getMessage();
        }
    }

}
?>


<div class="container">
    <h2>Process Contract Termination</h2>
    <p class="subtitle">Delete an employee and log the termination</p>
    
    <?php if (!empty($success_message)): ?>
        <div class="success-message">
            <p><?php echo $success_message; ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error_messages)): ?>
        <div class="error-message">
            <?php foreach ($error_messages as $error): ?>
                <p> <?php echo $error; ?></p>
        </div>
    <?php endif; ?>
    
    <div class="form-container">
        <form method="POST">
            
            <div class="form-field">
                <label for="employee_id">Employee ID to Delete:</label>
                <input 
                    type="text" 
                    name="employee_id" 
                    id="employee_id"
                    placeholder="e.g., 15210392"
                    value="<?php echo htmlspecialchars($employee_id ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-field">
                <label for="termination_reason">Termination Reason:</label>
                <textarea 
                    name="termination_reason" 
                    id="termination_reason"
                    rows="3"
                    placeholder="e.g., Employee resigned for a different job opportunity"
                    minlength="10"
                    maxlength="500"
                    value="<?php echo htmlspecialchars($termination_reason ?? ''); ?>"
                    required
                ><?php echo htmlspecialchars($termination_reason ?? ''); ?></textarea>
            </div>
            
            <div class="form-field">
                <label for="deleted_by">Your Employee ID (Person Processing Termination):</label>
                <input 
                    type="text" 
                    name="deleted_by" 
                    id="deleted_by"
                    placeholder="e.g., 14316158"
                    value="<?php echo htmlspecialchars($deleted_by ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-danger">Process Termination</button>
                <a href="employee_directory.php" class="btn-secondary">Cancel</a>
            </div>
            
        </form>
    </div>
    
</div>