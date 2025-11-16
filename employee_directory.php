<?php

require_once "db_connect.php";
require_once "includes/header.php";

$search_name = isset($_GET["search_name"]) ? trim($_GET['search_name']) : "";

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
        INNER JOIN location l ON e.location_id = l.location_id";

// If theres a search term, add it to the query
if (!empty($search_name)) {
    $sql .= " WHERE e.name LIKE :search_name";
}

$sql .= " ORDER BY e.name ASC";

// graceful handling

try {

    $stmt = $pdo->prepare($sql);

    // If searching, bind the parameter with wildcards for partial matching
    if (!empty($search_name)) {
        $stmt->bindValue(':search_name', '%' . $search_name . '%', PDO::PARAM_STR);
    }

    // Execute the query
    $stmt->execute();
    // Fetch results and returns as a list of dictionaries
    $employees = $stmt->fetchAll();
    // Count how many employees we found
    $employees_count = count($employees);
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}


?>

<!--- Just some HTML to show the results-->

<div class = "container"> 
    <h2> Employee Directory </h2>
    <p class = "subtitle"> Browse all employees in the company</p>

<!-- Search Form-->
<div class="search-box"> 
    <form method = "GET">
        <input
            type = "text"
            name = "search_name"
            placeholder = "Search employee"
            value = "<?php echo htmlspecialchars($search_name); ?>"
            class="search-input"
        >
        <button type="submit" class="btn-search">Search</button>
        <?php if (!empty($search_name)): ?>
                <a href="?" class="btn-clear">Clear</a>
            <?php endif; ?>
    </form>

</div>


<!-- Shows how many were found-->
    <div class="results-info">
        <p>
             <?php 
             if (!empty($search_name)) {
                 echo $employees_count . " employees found matching '" . htmlspecialchars($search_name) . "'";
             } else {
                 echo $employees_count . " employees found";
             }
             ?>
        </p>
    </div>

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

    .search-box {
        margin-bottom: 20px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .search-box form {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1em;
    }


    .btn-search {
        padding: 10px 25px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        transition: background-color 0.2s;
    }
    
    .btn-search:hover {
        background-color: #0056b3;
    }
    
    .btn-clear {
        padding: 10px 25px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.2s;
    }
    
    .results-info {
        margin-bottom: 20px;
        padding: 10px;
        background-color: #f0f0f0;
        border-radius: 5px;
        color: #333;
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
    
</style>


<?php
// Include footer
require_once 'includes/footer.php';
?>