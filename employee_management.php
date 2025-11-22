<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db_connect.php";
require_once "includes/header.php";
?>

<div class="container">
    <h2>Employee Management System</h2>
    <p class="subtitle">Manage employee records, updates, and promotions</p>
    
    <div class="management-grid">
        
        <div class="management-card">
            <h3>Add New Employee</h3>
            <p>Register a new employee to the system with all their details including contact information and emergency contacts</p>
            <a href="add_employee.php" class="btn-action">Add Employee</a>
        </div>
        
     
        <div class="management-card">
           
            <h3>Update Employee Information</h3>
            <p>Edit and modify existing employee information such as contact details, salary, role, or department</p>
            <a href="update_employee.php" class="btn-action">Update Employee</a>
        </div>
        
        <!-- Promote Employee Card -->
            <h3>Process Promotion</h3>
            <p>Award percentage-based pay raises to employees and process promotions</p>
            <a href="promote_employee.php" class="btn-action">Process Promotion</a>
        </div>
    </div>

    <div class="navigation-links">
        <a href="employee_directory.php" class="btn-secondary">← Back to Employee Directory</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>