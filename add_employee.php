<?php

require_once "db_connect.php";
require_once "includes/header.php";

function generateEmployeeID($pdo, $role_name) {
    // Map roles to department codes
    $dept_codes = [
        'Factory Worker' => '122',
        'Delivery Driver' => '123',
        'Health & Safety Officer' => '121',
        'Front End Developer' => '151',
        'Back End Developer' => '152',
        'Full Stack Developer' => '153',
        'Junior Developer' => '154',        
        'Cyber Security' => '155',
        'CEO' => '112',
        'COO' => '112',                    
        'CFO' => '112',                    
        'CMO' => '112',
        'CTO' => '112',
        'PA' => '112',
        'Financial Analyst' => '132',
        'Accountant' => '131',             
        'Brand Developer' => '141',
        'Industry Researcher' => '142',
        'Product Designer' => '143'
    ];


    $dept_code = $dept_codes[$role_name];

    $attempts = 0;
    do {
        $random_suffix = str_pad(rand(0, 99999), 5, "0", STR_PAD_LEFT);
        $employee_id = $dept_code . $random_suffix;

        $check = $pdo->prepare("SELECT employee_id FROM employee WHERE employee_id = ?");
        $check->execute([$employee_id]);
        $exists = $check->fetch();

        $attempts++;
    } while ($exists && $attempts < 100);

    if ($attempts >= 100) {
        throw new Exception("Could not generate unique employee ID after 100 attempts");
    }

    return $employee_id;
}


$errors = [];
$success = false;

// Process the form submission

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $home_address = trim($_POST['home_address'] ?? '');
    $contract = trim($_POST['contract'] ?? '');
    $nin = trim($_POST['nin'] ?? '');
    $role_name = trim($_POST['role_name'] ?? '');
    $location_id = trim($_POST['location_id'] ?? '');
    $emergency_name = trim($_POST['emergency_name'] ?? '');
    $emergency_phone = trim($_POST['emergency_phone'] ?? '');
    $emergency_relationship = trim($_POST['emergency_relationship'] ?? '');
    $hired_date = trim($_POST['hired_date'] ?? '');


    // SERVER SIDE VALIDATION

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
        // Validate age (must be 18+)
        $dob_date = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($dob_date)->y;


        echo "<pre>";
        echo "DOB entered: " . $dob . "\n";
        echo "DOB parsed as: " . $dob_date  . "\n";
        echo "Today's date: " . $today. "\n";
        echo "Calculated age: " . $age . "\n";
        echo "Full diff: ";
        print_r($today->diff($dob_date));
        echo "</pre>";



        if ($age < 18) {
            $errors[] = "Employee must be at least 18 years old. Current age: $age";
        }
    }

    if (empty($salary)) {
        $errors[] = "Salary is required";
    } elseif ($salary <= 0) {
        $errors[] = "Salary must be greater than 0";
    }

    if (empty($nin)) {
        $errors[] = "National Insurance Number is required";
    } elseif (!preg_match('/^[A-Z]{2}[0-9]{6}[A-D]$/', $nin)) {
        $errors[] = "Invalid NIN format. Must be 2 letters, 6 digits, 1 letter and the last must be A,B,C,D";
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
    // Validate date format
    $date_obj = DateTime::createFromFormat('Y-m-d', $hired_date);
    if (!$date_obj || $date_obj->format('Y-m-d') !== $hired_date) {
        $errors[] = "Invalid hired date format";
    } else {
        // Check it's not in the future
        $today = new DateTime();
        if ($date_obj > $today) {
            $errors[] = "Hired date cannot be in the future";
        }
    }
}

    // Checks whether NIN already exists in the database

    if (empty($errors)) {
        try {
            $check_nin = $pdo->prepare("SELECT employee_id FROM employee WHERE nin = ?");
            $check_nin->execute([$nin]);
            if ($check_nin->fetch()) {
                $errors[] = "An employee with this National Insurance Number already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Error checking NIN: " . $e->getMessage();
        }
    }

    if (empty($errors)) {
        try {
            $check_email = $pdo->prepare("SELECT employee_id FROM employee WHERE email = ?");
            $check_email->execute([$email]);
            if ($check_email->fetch()) {
                $errors[] = "An employee with this email already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Error checking email: " . $e->getMessage();
        }
    }

    // Gets role id from selected role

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


// If there are no errors, we just insert the employee

    if (empty($errors)) {
    try {
        // Start a transaction to ensure both inserts succeed or both fail
        $pdo->beginTransaction();
        
        $employee_id = generateEmployeeID($pdo, $role_name);
        
        // Insert into employee table (without emergency contact fields)
        $insert_sql = "INSERT INTO employee (
            employee_id,
            name, 
            email, 
            dob, 
            salary, 
            home_address, 
            contract, 
            nin, 
            role_id, 
            location_id,
            hired_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $insert_stmt = $pdo->prepare($insert_sql);
        $insert_stmt->execute([
            $employee_id,
            $name,
            $email,
            $dob,
            $salary,
            $home_address,
            $contract,
            $nin,
            $role_id,
            $location_id,
            $hired_date
        ]);
        
        // Insert into emergency_contact table
        $emergency_sql = "INSERT INTO emergency_contact (
            employee_id,
            emergency_contact_name,
            emergency_contact_relationship,
            emergency_contact_phone
        ) VALUES (?, ?, ?, ?)";
        
        $emergency_stmt = $pdo->prepare($emergency_sql);
        $emergency_stmt->execute([
            $employee_id,
            $emergency_name,
            $emergency_relationship,
            $emergency_phone
        ]);
        
        // Commit the transaction - both inserts succeeded
        $pdo->commit();
        
        $success = true;
    } catch (PDOException $e) {
        // Rollback the transaction if anything failed
        $pdo->rollBack();
        $errors[] = "Error inserting employee: " . $e->getMessage();
    }
}
}

// Fetch options for the dropdowns

// Fetch departments for dropdown
try {
    $departments = $pdo->query("SELECT DISTINCT department_name FROM department ORDER BY department_name")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $departments = [];
}

// Fetch roles for dropdown
try {
    $roles = $pdo->query("SELECT DISTINCT role_name FROM role ORDER BY role_name")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $roles = [];
}

// Fetch locations for dropdown
try {
    $locations = $pdo->query("SELECT location_id, CONCAT(location_name, ', ', city) as full_location FROM location ORDER BY location_name")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $locations = [];
}
?>


<div class="container">
    <h2>Add New Employee</h2>
    <p class="subtitle">Register a new employee to the system</p>
    
    <?php if ($success): ?>
        <div class="success-message">
            <h3> Employee Added Successfully!</h3>
            <p>Employee <strong><?php echo htmlspecialchars($name); ?></strong> has been added to the system.</p>
            <p>Employee ID: <strong><?php echo $employee_id; ?></strong></p>
            <div class="success-actions">
                <a href="add_employee.php" class="btn-action">Add Another Employee</a>
                <a href="employee_directory.php" class="btn-secondary">View Directory</a>
                <a href="employee_management.php" class="btn-secondary">Back to Management</a>
            </div>
        </div>
    <?php endif; ?>
    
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
    
    <?php if (!$success): ?>
    <form method="POST" class="employee-form" id="addEmployeeForm">
        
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
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        placeholder="e.g., Malissia Jonsson"
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        placeholder="e.g., malissia.jonsson@company.com"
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
                        value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>"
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
                        value="<?php echo htmlspecialchars($_POST['nin'] ?? ''); ?>"
                        placeholder="e.g., PS152291A"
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
                        value="<?php echo htmlspecialchars($_POST['home_address'] ?? ''); ?>"
                        placeholder="e.g., 29416 Grover Alley, London"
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
                                    <?php echo (isset($_POST['role_name']) && $_POST['role_name'] === $role) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
            
            <div class="form-row">
                <div class="form-group">
                    <label for="salary">Annual Salary (£): <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="salary" 
                        name="salary" 
                        required
                        min="1"
                        step="1"
                        value="<?php echo htmlspecialchars($_POST['salary'] ?? ''); ?>"
                        placeholder="e.g., 39000"
                    >
                </div>
                
                <div class="form-group">
                    <label for="contract">Contract Type: <span class="required">*</span></label>
                    <select id="contract" name="contract" required>
                        <option value="">-- Select Contract Type --</option>
                        <option value="Full-time" <?php echo (isset($_POST['contract']) && $_POST['contract'] === 'Full-time') ? 'selected' : ''; ?>>Full-time</option>
                        <option value="Part-time" <?php echo (isset($_POST['contract']) && $_POST['contract'] === 'Part-time') ? 'selected' : ''; ?>>Part-time</option>
                        <option value="Freelance" <?php echo (isset($_POST['contract']) && $_POST['contract'] === 'Freelance') ? 'selected' : ''; ?>>Freelance</option>
                        <option value="Contract" <?php echo (isset($_POST['contract']) && $_POST['contract'] === 'Contract') ? 'selected' : ''; ?>>Contract</option>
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
                                    <?php echo (isset($_POST['location_id']) && $_POST['location_id'] == $location['location_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($location['full_location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>


            <div class="form-group">
                <label for="hired_date">Hired Date: <span class="required">*</span></label>
                <input 
                type="date" 
                id="hired_date" 
                name="hired_date" 
                required
                max="<?php echo date('Y-m-d'); ?>"
                value="<?php echo htmlspecialchars($_POST['hired_date'] ?? date('Y-m-d')); ?>"
            >
            </div>

        </div>
        
        <!-- Emergency Contact Section -->
        <div class="form-section">
            <h3 class="section-title">Emergency Contact</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="emergency_name">Contact Name: <span class="required"></span></label>
                    <input 
                        type="text" 
                        id="emergency_name" 
                        name="emergency_name" 
                        value="<?php echo htmlspecialchars($_POST['emergency_name'] ?? ''); ?>"
                        placeholder="e.g., Marylynne Jonsson"
                    >
                </div>
                
                <div class="form-group">
                    <label for="emergency_relationship">Relationship:</label>
                    <input 
                        type="text" 
                        id="emergency_relationship" 
                        name="emergency_relationship"
                        value="<?php echo htmlspecialchars($_POST['emergency_relationship'] ?? ''); ?>"
                        placeholder="e.g., Mother, Spouse, Friend"
                    >
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="emergency_phone">Contact Phone: <span class="required"></span></label>
                    <input 
                        type="tel" 
                        id="emergency_phone" 
                        name="emergency_phone" 
                        pattern="[0-9]{5}\s?[0-9]{6}"
                        value="<?php echo htmlspecialchars($_POST['emergency_phone'] ?? ''); ?>"
                        placeholder="e.g., 07437 831717"
                    >
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">Add Employee</button>
            <a href="employee_management.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div>



