<?php
require_once 'db_connect.php';
require_once 'includes/header.php';
?>

<div class="container">
    <h2>Welcome to the Employee Management System</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 2rem;">
        
        <div style="border: 1px solid #ddd; padding: 1.5rem; border-radius: 5px;">
            <h3> Employee Directory</h3>
            <p>Search and view all employees</p>
            <a href="employee_directory.php" style="display: inline-block; margin-top: 1rem; padding: 0.5rem 1rem; background-color: #007bff; color: white; text-decoration: none; border-radius: 3px;">Go to Directory</a>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 1.5rem; border-radius: 5px;">
            <h3> Manage Employees</h3>
            <p>Add, update, or promote employees</p>
            <a href="employee_management.php" style="display: inline-block; margin-top: 1rem; padding: 0.5rem 1rem; background-color: #28a745; color: white; text-decoration: none; border-radius: 3px;">Manage</a>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 1.5rem; border-radius: 5px;">
            <h3> Birthday Cards</h3>
            <p>View employees with birthdays this month</p>
            <a href="birthdays.php" style="display: inline-block; margin-top: 1rem; padding: 0.5rem 1rem; background-color: #ffc107; color: black; text-decoration: none; border-radius: 3px;">Check Birthdays</a>
        </div>
        
        <div style="border: 1px solid #ddd; padding: 1.5rem; border-radius: 5px;">
            <h3> Terminations</h3>
            <p>Process contract terminations</p>
            <a href="terminations.php" style="display: inline-block; margin-top: 1rem; padding: 0.5rem 1rem; background-color: #dc3545; color: white; text-decoration: none; border-radius: 3px;">Process</a>
        </div>

        <div style = "border: 1px solid #ddd; padding: 1.5rem; border-radius: 5px;">
            <h3> Delete old logs</h3>
            <p>Delete 3 year old contract logs</p>
            <form action = "process.php" method = "POST">
                <button class = "btn-action" type ="submit">Delete</button>
            </form>

        </div>
        
    </div>
</div>

<?php require_once 'includes/footer.php'; 
?>