<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

// Initialize database connection
try {
    $pdo = getPDO(); // Use the function from db.php to get the connection
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location:../login.php");
    exit();
}

$pageTitle = "Blood Donation Admin";

// Handle actions (delete, export)
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM blood_donors WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: admin-blood-donate.php?deleted=1");
        exit();
    }
    
    if ($_GET['action'] == 'export') {
        // Export to PDF functionality would be implemented here
        // This is a placeholder for the export functionality
        header("Content-type: application/pdf");
        header("Content-Disposition: attachment; filename=blood-donors.pdf");
        // PDF generation code would go here
        exit();
    }
}

// Search and filter
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$blood_group = isset($_GET['blood_group']) ? sanitizeInput($_GET['blood_group']) : '';

// Build query
$query = "SELECT * FROM blood_donors WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($blood_group)) {
    $query .= " AND blood_group = ?";
    $params[] = $blood_group;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$donors = $stmt->fetchAll();

// Include admin header
require_once 'heading.php';
?>

<style>
    .admin-section {
        padding: 2rem 0;
        min-height: 100vh;
        background-color: #f8f9fa;
    }
    
    .admin-card {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        background: white;
        margin-bottom: 20px;
    }
    
    .admin-header {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 1.5rem;
        border-radius: 10px 10px 0 0;
    }
    
    .admin-body {
        padding: 1.5rem;
    }
    
    .search-form {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
    
    .table th {
        background: linear-gradient(135deg, #ff6b6b, #c0392b);
        color: white;
        border: none;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge-student {
        background: #3498db;
    }
    
    .badge-other {
        background: #9b59b6;
    }
    
    .btn-action {
        padding: 5px 10px;
        margin: 0 2px;
        border-radius: 4px;
    }
    
    .btn-view {
        background: #3498db;
        color: white;
    }
    
    .btn-edit {
        background: #f39c12;
        color: white;
    }
    
    .btn-delete {
        background: #e74c3c;
        color: white;
    }
    
    .btn-export {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
    }
    
    .modal-content {
        border-radius: 10px;
    }
    
    .donor-details {
        padding: 15px;
    }
    
    .detail-item {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .detail-label {
        font-weight: 600;
        color: #2c3e50;
    }
</style>

<section class="admin-section">
    <div class="container">
        <div class="admin-card">
            <div class="admin-header">
                <h2 class="mb-0"><i class="fas fa-tint me-2"></i>Blood Donation Management</h2>
                <p class="mb-0">Manage blood donor registrations</p>
            </div>
            
            <div class="admin-body">
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success animate__animated animate__fadeInDown">
                        <i class="fas fa-check-circle me-2"></i>Donor record deleted successfully.
                    </div>
                <?php endif; ?>
                
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="search-form">
                            <form method="GET" class="row g-3">
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="search" placeholder="Search by name or phone" value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="blood_group">
                                        <option value="">All Blood Groups</option>
                                        <option value="A+" <?php echo $blood_group == 'A+' ? 'selected' : ''; ?>>A+</option>
                                        <option value="A-" <?php echo $blood_group == 'A-' ? 'selected' : ''; ?>>A-</option>
                                        <option value="B+" <?php echo $blood_group == 'B+' ? 'selected' : ''; ?>>B+</option>
                                        <option value="B-" <?php echo $blood_group == 'B-' ? 'selected' : ''; ?>>B-</option>
                                        <option value="AB+" <?php echo $blood_group == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                                        <option value="AB-" <?php echo $blood_group == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                                        <option value="O+" <?php echo $blood_group == 'O+' ? 'selected' : ''; ?>>O+</option>
                                        <option value="O-" <?php echo $blood_group == 'O-' ? 'selected' : ''; ?>>O-</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="admin-blood-donate.php?action=export" class="btn btn-export">
                            <i class="fas fa-file-pdf me-2"></i>Export to PDF
                        </a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Blood Group</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Willing to Donate</th>
                                <th>Registered On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($donors) > 0): ?>
                                <?php foreach ($donors as $donor): 
                                    $other_info = json_decode($donor['other_info'], true);
                                ?>
                                    <tr>
                                        <td><?php echo $donor['id']; ?></td>
                                        <td><?php echo htmlspecialchars($donor['name']); ?></td>
                                        <td><?php echo $donor['age']; ?></td>
                                        <td><span class="badge bg-danger"><?php echo $donor['blood_group']; ?></span></td>
                                        <td><?php echo htmlspecialchars($donor['phone']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $donor['donor_type'] == 'college_student' ? 'badge-student' : 'badge-other'; ?>">
                                                <?php echo $donor['donor_type'] == 'college_student' ? 'Student' : 'Other'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($donor['willing_to_donate']): ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($donor['created_at'])); ?></td>
                                        <td>
                                            <button class="btn btn-action btn-view" data-bs-toggle="modal" data-bs-target="#viewModal" data-id="<?php echo $donor['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="edit-donor.php?id=<?php echo $donor['id']; ?>" class="btn btn-action btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="admin-blood-donate.php?action=delete&id=<?php echo $donor['id']; ?>" class="btn btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this donor?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">No donor records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Donor Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="donorDetails">
                <!-- Details will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // View donor details
        const viewButtons = document.querySelectorAll('.btn-view');
        const donorDetails = document.getElementById('donorDetails');
        
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const donorId = this.getAttribute('data-id');
                
                // Fetch donor details via AJAX
                fetch('get-donor-details.php?id=' + donorId)
                    .then(response => response.text())
                    .then(data => {
                        donorDetails.innerHTML = data;
                    })
                    .catch(error => {
                        donorDetails.innerHTML = '<div class="alert alert-danger">Error loading donor details.</div>';
                    });
            });
        });
    });
</script>

<?php
// Include admin footer
require_once 'footer.php';
?>