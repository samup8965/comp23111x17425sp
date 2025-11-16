<?php

require_once "db_connect.php";
require_once "includes/header.php";


$sql = "SELECT 
            e.employee_id,
            e.name,
            e.email,
            e.hired_date,
            r.role_name,
            d.department_name,
            l.location_name,
            l.city
        FROM employee e
        INNER JOIN role r ON e.role_id = r.role_id
        INNER JOIN department d ON r.department_id = d.department_id
        INNER JOIN location l ON e.location_id = l.location_id
        ORDER BY e.name ASC";

// Execute the query
$stmt = $pdo->query($sql);

// Fetch results and returns as a list of dictionaries
$employees = $stmt->fetchAll();

// Count how many employees we found
$employees_count = count($employees);

?>

<!--- Just some HTML to show the results-->

<div class = "container"> 
    <h2> Employee Directory </h2>
    <p class = "subtitle"> Browse all employees in the company</p>


<!-- Shows how many were found-->
    <div class="results-info">
        <p>
            <strong>
                <?php echo $employee_count; ?>
            </strong> employees found
        </p>
    </div>

<?php
$employee_count = count($employees);
echo "DEBUG: Count is: " . $employee_count . "<br>";
?>

<!-- I use htmlspecialchars to make sure text stayes and not executable code -->


    <div class = "employee-grid">
        <?php if (empty($employees)):  ?>
            <p>No employees found in the system</p>
        <?php else: ?>
        <!-- Need to loop through eacg employee and create a card for them-->
            <?php foreach ($employees as $employee): ?>
                <div class = "employee-card">

                    <h3 class = "employee-name"> 
                        <?php echo htmlspecialchars($employee["name"]); ?>
                    </h3>

                    <p class = "employee-role"> 
                        <?php echo htmlspecialchars($employee["role_name"]); ?>
                    </p>

                    <p class = "employee-department"> 
                        <?php echo htmlspecialchars($employee["department_name"]); ?>
                    </p>


                    <p class = "employee-location"> 
                        <?php echo htmlspecialchars($employee["location_name"]); ?>
                         <?php echo htmlspecialchars($employee["city"]); ?>
                    </p>
            <!-- Use the ? to send extra information so here I send the id-->
                    <a href="employee_profile.php?id=
                    <?php echo $employee['employee_id']; ?>" 
                       class="btn-view-profile">
                        View Profile
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Some styling for the components -->


<style>
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .subtitle {
        color: #666;
        margin-bottom: 30px;
    }
    
    .results-info {
        margin-bottom: 20px;
        padding: 10px;
        background-color: #f0f0f0;
        border-radius: 5px;
    }
    
    /* Grid layout for cards */
    .employee-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    /* Individual card styling */
    .employee-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    /* Hover effect - card lifts up */
    .employee-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Avatar/Profile Picture */
    .employee-avatar {
        width: 80px;
        height: 80px;
        margin: 0 auto 15px;
        background-color: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-icon {
        font-size: 40px;
        color: white;
    }
    
    /* Employee name */
    .employee-name {
        font-size: 1.2em;
        margin: 10px 0;
        color: #333;
    }
    
    /* Role */
    .employee-role {
        color: #007bff;
        font-weight: bold;
        margin: 5px 0;
    }
    
    /* Department and Location */
    .employee-department,
    .employee-location {
        color: #666;
        font-size: 0.9em;
        margin: 5px 0;
    }
    
    /* View Profile Button */
    .btn-view-profile {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.2s;
    }
    
    .btn-view-profile:hover {
        background-color: #0056b3;
    }
</style>


<?php
// Include footer
require_once 'includes/footer.php';
?>