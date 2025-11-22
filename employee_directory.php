<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


require_once "db_connect.php";
require_once "includes/header.php";

$search_name = isset($_GET["search_name"]) ? trim($_GET['search_name']) : "";

// Filter parameters (dropdowns)
// Get filter parameters (dropdowns)
$filter_department = isset($_GET['filter_department']) ? trim($_GET['filter_department']) : '';
$filter_role = isset($_GET['filter_role']) ? trim($_GET['filter_role']) : '';
$filter_location = isset($_GET['filter_location']) ? trim($_GET['filter_location']) : '';
$filter_start_date = isset($_GET['filter_start_date']) ? trim($_GET['filter_start_date']) : '';

// get all unique departments, roles, and locations for the filter dropdowns
$departments = $pdo->query("SELECT DISTINCT department_name FROM department ORDER BY department_name")->fetchAll(PDO::FETCH_COLUMN);
$roles = $pdo->query("SELECT DISTINCT role_name FROM role ORDER BY role_name")->fetchAll(PDO::FETCH_COLUMN);
$locations = $pdo->query("SELECT DISTINCT CONCAT(location_name, ', ', city) as full_location FROM location ORDER BY full_location")->fetchAll(PDO::FETCH_COLUMN);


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

// Need some sort of array to store the conditions for WHERE
$conditions = [];
$params = [];

// If theres a search term, add it to the query
if (!empty($search_name)) {
    $conditions[] = " e.name LIKE :search_name";
    $params[":search_name"] = "%" . $search_name . "%";
}

// Need to add filter conditions for drop downs 

if (!empty($filter_department)) {
    $conditions[] = "d.department_name = :filter_department";
    $params[':filter_department'] = $filter_department;
}

if (!empty($filter_role)) {
    $conditions[] = "r.role_name = :filter_role";
    $params[':filter_role'] = $filter_role;
}

if (!empty($filter_start_date)) {
    $conditions[] = "e.hired_date >= :filter_start_date";
    $params[':filter_start_date'] = $filter_start_date;
}

if (!empty($filter_location)) {
    $conditions[] = "CONCAT(l.location_name, ', ', l.city) = :filter_location";
    $params[':filter_location'] = $filter_location;
}



// If we have any conditions, add them to the query with AND
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}



$sql .= " ORDER BY e.name ASC";

// graceful handling

try {

    $stmt = $pdo->prepare($sql);

    // Bind all parameters
    // Loops through key value and assigns actual values
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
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

<!-- Search Form and Filter Form-->
<div class="search-filter-box"> 
    <form method = "GET">
        <!--- Search Section -->
        <div class = "search-section">
            <h3>Search</h3>
            <div class = "search-field">
                <label for="search_name">Employee Name:</label>
                <input
                    type = "text"
                    name = "search_name"
                    placeholder = "Search employee"
                    value = "<?php echo htmlspecialchars($search_name); ?>"
                class="search-input"
            >
            </div>
        </div>

<!--  Filter section-->
        <div class = "filter-section">
            <h3> Filters </h3>

            <!-- Loop through the departments and add them as options in drop down -->

            <div class="filter-field">
                <label for="filter_department">Department:</label>
                <select name="filter_department" id="filter_department" class="filter-select">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo htmlspecialchars($dept); ?>" 
                                <?php echo ($filter_department === $dept) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label for="filter_role">Role:</label>
                <select name="filter_role" id="filter_role" class="filter-select">
                    <option value="">All Roles</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo htmlspecialchars($role); ?>"
                                <?php echo ($filter_role === $role) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($role); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="filter-field">
                <label for="filter_location">Location:</label>
                <select name="filter_location" id="filter_location" class="filter-select">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>"
                                <?php echo ($filter_location === $loc) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($loc); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


             <div class="filter-field">
                <label for="filter_start_date">Hired After:</label>
                <input 
                    type="date" 
                    name="filter_start_date" 
                    id="filter_start_date"
                    value="<?php echo htmlspecialchars($filter_start_date); ?>"
                    class="filter-input"
                >
            </div>  
        </div>

        <div>

        </div>
                    <!-- If any of them are filled give option to clear -->
        
        <button type="submit" class="btn-search">Search and filter</button>
        <?php if (!empty($search_name) || !empty($filter_department) || !empty($filter_role) || !empty($filter_location) || !empty($filter_start_date)): ?>
                <a href="?" class="btn-clear">Clear</a>
            <?php endif; ?>
    </form>

</div>


<!-- Shows how many were found-->
    <div class="results-info">
        <p>
             <?php 
             if (!empty($search_name) || !empty($filter_department) || !empty($filter_role) || !empty($filter_location) || !empty($filter_start_date)){
                 echo $employees_count . " employees found matching " . htmlspecialchars($search_name) . "'";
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























<?php
// Include footer
require_once 'includes/footer.php';
?>