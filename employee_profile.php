<?php

require_once "db_connect.php";
require_once "includes/header.php";

$employee_id = isset($_GET["id"]) ? $_GET["id"] : null;

// If no ID is provided redirect back to directory
if (empty($employee_id)) {
    header("Location: employee_directory.php");
    exit();
}

try {

    // Main employee query with all details
    $sql = "SELECT 
                e.employee_id,
                e.name,
                e.email,
                e.dob,
                e.hired_date,
                e.salary,
                e.home_address,
                e.nin,
                e.contract,
                e.emergency_contact_name,
                e.emergency_contact_phone,
                e.emergency_contact_relationship,
                r.role_name,
                d.department_name,
                l.location_name,
                l.city,
                l.address AS office_address
            FROM employee e
            INNER JOIN role r ON e.role_id = r.role_id
            INNER JOIN department d ON r.department_id = d.department_id
            INNER JOIN location l ON e.location_id = l.location_id
            WHERE e.employee_id = :employee_id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':employee_id', $employee_id, PDO::PARAM_INT);
    $stmt->execute();
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // If employee not found, redirect back
    if (!$employee) {
        header("Location: employee_directory.php");
        exit();
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}


// Helper function to format currency
function formatCurrency($amount) {
    return '£' . number_format($amount, 2);
}

// Helper function to format date
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}
?>

<div class="container">
    <div class="profile-header">
        <h2>Employee Profile</h2>
        <a href="employee_directory.php" class="btn-back">← Back to Directory</a>
    </div>
    
    <div class="profile-card">

        <!-- Basic Information Section -->
        <div class="profile-section">
            <h3 class="section-title">Basic Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['name']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Employee ID:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['employee_id']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Date of Birth:</span>
                    <span class="info-value"><?= formatDate($employee['dob']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">National Insurance Number:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['nin']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Contact Details Section -->
        <div class="profile-section">
            <h3 class="section-title">Contact Details</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value">
                        <a href="mailto:<?= htmlspecialchars($employee['email']); ?>">
                            <?= htmlspecialchars($employee['email']); ?>
                        </a>
                    </span>
                </div>
                
                
                <div class="info-item">
                    <span class="info-label">Home Address:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['home_address']); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Employment Information Section -->
        <div class="profile-section">
            <h3 class="section-title">Employment Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Role:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['role_name']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Department:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['department_name']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Hired Date:</span>
                    <span class="info-value"><?= formatDate($employee['hired_date']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Contract Type:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['contract']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Current Salary:</span>
                    <span class="info-value"><?= formatCurrency($employee['salary']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Office Location:</span>
                    <span class="info-value">
                        <?= htmlspecialchars($employee['location_name']) . ', ' . htmlspecialchars($employee['city']); ?>
                    </span>
                </div>
                
                <?php if (!empty($employee['office_address'])): ?>
                <div class="info-item">
                    <span class="info-label">Office Address:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['office_address']); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Emergency Contact Section -->
        <div class="profile-section">
            <h3 class="section-title">Emergency Contact</h3>

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Contact Name:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['emergency_contact_name']); ?></span>
                </div>

                 <div class="info-item">
                    <span class="info-label">Contact Relationship:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['emergency_contact_relationship']); ?></span>
                </div>

                
                <div class="info-item">
                    <span class="info-label">Contact Phone:</span>
                    <span class="info-value"><?= htmlspecialchars($employee['emergency_contact_phone']); ?></span>
                </div>
            </div>
        </div>

