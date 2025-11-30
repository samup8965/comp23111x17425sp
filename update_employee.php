<?php


require_once "db_connect.php";
require_once "includes/header.php";

// State variables

$errors = [];
$success = false;
$employee = null;

// Trying to search for employee by ID
if (isset($_GET["search"]) && !empty($_GET["employee_id"])) {
    $employee_id = trim($_GET["employee_id"]);


    try {
        $sql =  "SELECT 
                        e.employee_id,
                        e.name,
                        e.email,
                        e.dob,
                        e.home_address,
                        e.contract,
                        e.nin,
                        e.role_id,
                        r.role_name,
                        e.location_id,
                        ec.emergency_contact_name,
                        ec.emergency_contact_phone,
                        ec.emergency_contact_relationship,
                        e.hired_date
                    FROM employee e
                    INNER JOIN role r ON e.role_id = r.role_id
                    LEFT JOIN emergency_contact ec ON e.employee_id = ec.employee_id
                    INNER JOIN emer
                    WHERE e.employee_id = ?";

        $stmt = $pdo ->prepare($sql);
        $stmt -> execute([$employee_id]);
        $employee = $stmt->fetch();

        if (!$employee) {
            $errors[] = "Employee with ID '$employee_id' not found";
        }
        
        
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }

   
}

// This is the POST handler

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {

    $employee_id = trim($_POST['employee_id']);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $home_address = trim($_POST['home_address'] ?? '');
    $contract = trim($_POST['contract'] ?? '');
    $nin = trim($_POST['nin'] ?? '');
    $role_name = trim($_POST['role_name'] ?? '');
    $location_id = trim($_POST['location_id'] ?? '');
    $emergency_name = trim($_POST['emergency_name'] ?? '');
    $emergency_phone = trim($_POST['emergency_phone'] ?? '');
    $emergency_relationship = trim($_POST['emergency_relationship'] ?? '');
    $hired_date = trim($_POST['hired_date'] ?? '');


    // SERVER-SIDE VALIDATION equal to add employee

    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($dob)) {
        $errors[] = "Date of birth is required";
    } else {
        $dob_date = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($dob_date)->y;
        
        if ($age < 18) {
            $errors[] = "Employee must be at least 18 years old. Current age: $age";
        }
    }
    
    if (empty($nin)) {
        $errors[] = "National Insurance Number is required";
    } elseif (!preg_match('/^[A-Z]{2}[0-9]{6}[A-Z]$/', $nin)) {
        $errors[] = "Invalid NIN format. Must be 2 letters, 6 digits, 1 letter (e.g., PS152291R)";
    }
    
    if (empty($contract)) {
        $errors[] = "Contract type is required";
    }
    
    if (empty($role_name)) {
        $errors[] = "Role/Position is required";
    }
    
    if (empty($location_id)) {
        $errors[] = "Location is required";
    }
    
    
    if (!empty($hired_date)) {
        $date_obj = DateTime::createFromFormat('Y-m-d', $hired_date);
        if (!$date_obj || $date_obj->format('Y-m-d') !== $hired_date) {
            $errors[] = "Invalid hired date format";
        } else {
            $today = new DateTime();
            if ($date_obj > $today) {
                $errors[] = "Hired date cannot be in the future";
            }
        }
    }
    
    
    if (empty($errors)) {
        try {
            $check_email = $pdo->prepare("SELECT employee_id FROM employee WHERE email = ? AND employee_id != ?");
            $check_email->execute([$email, $employee_id]);
            if ($check_email->fetch()) {
                $errors[] = "Another employee with this email already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Error checking email: " . $e->getMessage();
        }
    }
    
    
    if (empty($errors)) {
        try {
            $check_nin = $pdo->prepare("SELECT employee_id FROM employee WHERE nin = ? AND employee_id != ?");
            $check_nin->execute([$nin, $employee_id]);
            if ($check_nin->fetch()) {
                $errors[] = "Another employee with this NIN already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Error checking NIN: " . $e->getMessage();
        }
    }
    
    
    if (empty($errors)) {
        try {
            $role_stmt = $pdo->prepare("SELECT role_id FROM role WHERE role_name = ?");
            $role_stmt->execute([$role_name]);
            $role = $role_stmt->fetch();
            
            if (!$role) {
                $errors[] = "Selected role does not exist";
            } else {
                $role_id = $role['role_id'];
            }
        } catch (PDOException $e) {
            $errors[] = "Error retrieving role: " . $e->getMessage();
        }
    }

    // If there are no errors we can update the employee

    if (empty($errors)) {
    try {
        // Start a transaction to ensure both updates succeed or both fail
        $pdo->beginTransaction();
        
        // Update employee table 
        $sql = "UPDATE employee SET
            name = ?,
            email = ?,
            dob = ?,
            home_address = ?,
            contract = ?,
            nin = ?,
            role_id = ?,
            location_id = ?,
            hired_date = ?
            WHERE employee_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $name,
            $email,
            $dob,
            $home_address,
            $contract,
            $nin,
            $role_id,
            $location_id,
            $hired_date,
            $employee_id
        ]);
        
        // Update emergency_contact table
        $emergency_sql = "UPDATE emergency_contact SET
            emergency_contact_name = ?,
            emergency_contact_phone = ?,
            emergency_contact_relationship = ?
            WHERE employee_id = ?";
        
        $emergency_stmt = $pdo->prepare($emergency_sql);
        $emergency_stmt->execute([
            $emergency_name,
            $emergency_phone,
            $emergency_relationship,
            $employee_id
        ]);
        
        // Commit the transaction - both updates succeeded
        $pdo->commit();

        $success = true;
    } catch (PDOException $e) {
        // Rollback the transaction if anything failed
        $pdo->rollBack();
        $errors[] = "Error updating employee " . $e->getMessage();
    }
}

}
// Fetch the options for dropdowns

try {
    $roles = $pdo->query("SELECT DISTINCT role_name from role ORDER BY role_name")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $roles = [];
}


try {
    $locations = $pdo->query("SELECT location_id, CONCAT(location_name, ', ', city) as full_location FROM location ORDER BY full_location")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $locations = [];
}

?>


<div class="container">
    <h2>Update Employee Information</h2>
    <p class="subtitle">Search for an employee and update their details</p>
    
    <!-- Success Message -->
    <?php if ($success): ?>
        <div class="success-message">
            <h3> Employee Updated Successfully!</h3>
            <p>Employee <strong><?php echo htmlspecialchars($employee['name']); ?></strong> (ID: <?php echo htmlspecialchars($employee['employee_id']); ?>) has been updated.</p>
            <div class="success-actions">
                <a href="update_employee.php" class="btn-action">Update Another Employee</a>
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
    
    <!-- Search Form so either initial state or after update you want to search another employee -->
    <?php if (!$employee || $success): ?>
    <div class="search-box">
        <form method="GET">
            <h3>Search Employee</h3>
            <div class="search-row">
                <input 
                    type="text" 
                    name="employee_id" 
                    placeholder="Enter Employee ID (e.g., 15210392)" 
                    required
                    value="<?php echo htmlspecialchars($_GET['employee_id'] ?? ''); ?>"
                    class="search-input"
                >
                <button type="submit" name="search" class="btn-search">Search</button>
            </div>
        </form>
    </div>
    <?php endif; ?>
    
    <!-- Update Form (only show if employee found and not just updated) -->
    <?php if ($employee && !$success): ?>
    <form method="POST" class="employee-form">
        <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($employee['employee_id']); ?>">
        
        <div class="employee-id-display">
            <strong>Updating Employee:</strong> <?php echo htmlspecialchars($employee['name']); ?> 
            (ID: <?php echo htmlspecialchars($employee['employee_id']); ?>)
        </div>
        
        <!-- Personal Information Section -->
        <div class="form-section">
            <h3 class="section-title">Personal Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name: <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        minlength="2"
                        value="<?php echo htmlspecialchars($employee['name']); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        value="<?php echo htmlspecialchars($employee['email']); ?>"
                    >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth: <span class="required">*</span></label>
                    <input 
                        type="date" 
                        id="dob" 
                        name="dob" 
                        required
                        max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>"
                        value="<?php echo htmlspecialchars($employee['dob']); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="nin">National Insurance Number: <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="nin" 
                        name="nin" 
                        required
                        pattern="[A-Z]{2}[0-9]{6}[A-Z]"
                        value="<?php echo htmlspecialchars($employee['nin']); ?>"
                        maxlength="9"
                    >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group full-width">
                    <label for="home_address">Home Address: <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="home_address" 
                        name="home_address" 
                        required
                        value="<?php echo htmlspecialchars($employee['home_address']); ?>"
                    >
                </div>
            </div>
        </div>
        
        <!-- Employment Information Section -->
        <div class="form-section">
            <h3 class="section-title">Employment Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="role_name">Position/Role: <span class="required">*</span></label>
                    <select id="role_name" name="role_name" required>
                        <option value="">-- Select Position --</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo htmlspecialchars($role); ?>"
                                    <?php echo ($employee['role_name'] === $role) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="contract">Contract Type: <span class="required">*</span></label>
                    <select id="contract" name="contract" required>
                        <option value="">-- Select Contract Type --</option>
                        <option value="Full-time" <?php echo ($employee['contract'] === 'Full-time') ? 'selected' : ''; ?>>Full-time</option>
                        <option value="Part-time" <?php echo ($employee['contract'] === 'Part-time') ? 'selected' : ''; ?>>Part-time</option>
                        <option value="Freelance" <?php echo ($employee['contract'] === 'Freelance') ? 'selected' : ''; ?>>Freelance</option>
                        <option value="Contract" <?php echo ($employee['contract'] === 'Contract') ? 'selected' : ''; ?>>Contract</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="location_id">Office Location: <span class="required">*</span></label>
                    <select id="location_id" name="location_id" required>
                        <option value="">-- Select Location --</option>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?php echo $location['location_id']; ?>"
                                    <?php echo ($employee['location_id'] == $location['location_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($location['full_location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="hired_date">Hired Date:</label>
                    <input 
                        type="date" 
                        id="hired_date" 
                        name="hired_date"
                        max="<?php echo date('Y-m-d'); ?>"
                        value="<?php echo htmlspecialchars($employee['hired_date'] ?? ''); ?>"
                    >
                </div>
            </div>
        </div>
        
        <!-- Emergency Contact Section -->
        <div class="form-section">
            <h3 class="section-title">Emergency Contact</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="emergency_name">Contact Name:</label>
                    <input 
                        type="text" 
                        id="emergency_name" 
                        name="emergency_name"
                        value="<?php echo htmlspecialchars($employee['emergency_contact_name'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="emergency_relationship">Relationship:</label>
                    <input 
                        type="text" 
                        id="emergency_relationship" 
                        name="emergency_relationship"
                        value="<?php echo htmlspecialchars($employee['emergency_contact_relationship'] ?? ''); ?>"
                    >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="emergency_phone">Contact Phone:</label>
                    <input 
                        type="tel" 
                        id="emergency_phone" 
                        name="emergency_phone"
                        pattern="[0-9]{5}\s?[0-9]{6}"
                        value="<?php echo htmlspecialchars($employee['emergency_contact_phone'] ?? ''); ?>"
                    >
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="form-actions">
            <button type="submit" name="update" class="btn-submit">Update Employee</button>
            <a href="employee_management.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div>