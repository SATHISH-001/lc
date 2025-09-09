<?php
session_start();
require_once './includes/db.php';
require_once './includes/functions.php';

// Initialize database connection
try {
    $pdo = getPDO(); // Use the function from db.php to get the connection
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

$pageTitle = "Blood Donation";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donor_type = sanitizeInput($_POST['donor_type']);
    $name = sanitizeInput($_POST['name']);
    $age = sanitizeInput($_POST['age']);
    $blood_group = sanitizeInput($_POST['blood_group']);
    $dob = sanitizeInput($_POST['dob']);
    $phone = sanitizeInput($_POST['phone']);
    $willing_to_donate = isset($_POST['willing_to_donate']) ? 1 : 0;
    $contact_anytime = isset($_POST['contact_anytime']) ? 1 : 0;
    
    // Additional fields based on donor type
    if ($donor_type == 'college_student') {
        $department = sanitizeInput($_POST['department']);
        $year = sanitizeInput($_POST['year']);
        $other_info = json_encode(['department' => $department, 'year' => $year]);
    } else {
        $occupation = sanitizeInput($_POST['occupation']);
        $address = sanitizeInput($_POST['address']);
        $other_info = json_encode(['occupation' => $occupation, 'address' => $address]);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO blood_donors (donor_type, name, age, blood_group, dob, phone, willing_to_donate, contact_anytime, other_info) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$donor_type, $name, $age, $blood_group, $dob, $phone, $willing_to_donate, $contact_anytime, $other_info]);
        
        $success = "Thank you for your registration! Your information has been saved.";
    } catch (PDOException $e) {
        $error = "Database error. Please try again later.";
        error_log("Blood donation registration error: " . $e->getMessage());
    }
}

// Include header
require_once './includes/header.php';
?>

<style>
    .blood-donation-section {
        background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 245, 245, 0.9)), 
                   url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
        background-size: cover;
        background-position: center;
        padding: 3rem 0;
        min-height: 100vh;
    }
    
    .donation-card {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        background: white;
    }
    
    .donation-header {
        background: linear-gradient(135deg, #ff6b6b, #c0392b);
        color: white;
        padding: 1.5rem;
        text-align: center;
    }
    
    .donation-body {
        padding: 2rem;
    }
    
    .nav-pills .nav-link {
        border-radius: 8px;
        padding: 12px 20px;
        margin: 0 5px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #ff6b6b, #c0392b);
    }
    
    .form-section {
        display: none;
        padding: 20px 0;
    }
    
    .form-section.active {
        display: block;
        animation: fadeIn 0.5s;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #ff6b6b;
        box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.25);
    }
    
    .btn-donate {
        background: linear-gradient(135deg, #ff6b6b, #c0392b);
        border: none;
        border-radius: 8px;
        padding: 12px 30px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        width: 100%;
        color: white;
    }
    
    .btn-donate:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }
    
    .toggle-switch {
        display: flex;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 5px;
        margin-bottom: 20px;
    }
    
    .toggle-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        cursor: pointer;
        border-radius: 6px;
        transition: all 0.3s;
    }
    
    .toggle-option.active {
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        font-weight: 600;
        color: #ff6b6b;
    }
    
    .checkbox-label {
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    
    .checkbox-label input {
        margin-right: 10px;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<section class="blood-donation-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="donation-card">
                    <div class="donation-header">
                        <h2 class="mb-0"><i class="fas fa-tint me-2"></i>Blood Donation Registration</h2>
                        <p class="mb-0">Your donation can save lives. Register today!</p>
                    </div>
                    
                    <div class="donation-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success animate__animated animate__fadeInDown">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger animate__animated animate__shakeX">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="toggle-switch mb-4">
                            <div class="toggle-option active" data-target="college-student">College Student</div>
                            <div class="toggle-option" data-target="other-people">Other People</div>
                        </div>
                        
                        <form action="blood-donate.php" method="POST">
                            <input type="hidden" name="donor_type" id="donorType" value="college_student">
                            
                            <!-- Common Fields -->
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="age" class="form-label">Age *</label>
                                    <input type="number" class="form-control" id="age" name="age" min="18" max="65" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="blood_group" class="form-label">Blood Group *</label>
                                    <select class="form-select" id="blood_group" name="blood_group" required>
                                        <option value="">Select</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4 mb-3">
                                    <label for="dob" class="form-label">Date of Birth *</label>
                                    <input type="date" class="form-control" id="dob" name="dob" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10}" required>
                                </div>
                                <div class="col-md-4 mb-3 d-flex align-items-end">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="contact_anytime" name="contact_anytime" value="1">
                                        <label class="form-check-label" for="contact_anytime">Contact me anytime if needed</label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- College Student Section -->
                            <div id="college-student-section" class="form-section active">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label for="department" class="form-label">Department *</label>
                                        <select class="form-select" id="department" name="department" required>
                                            <option value="">Select Department</option>
                                            <option value="CSE">Computer Science Engineering</option>
                                            <option value="ECE">Electronics and Communication Engineering</option>
                                            <option value="EEE">Electrical and Electronics Engineering</option>
                                            <option value="MECH">Mechanical Engineering</option>
                                            <option value="CIVIL">Civil Engineering</option>
                                            <option value="IT">Information Technology</option>
                                            <option value="AIDS">Artificial Intelligence and Data Science</option>
                                            <option value="AIML">Artificial Intelligence and Machine Learning</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="year" class="form-label">Year *</label>
                                        <select class="form-select" id="year" name="year" required>
                                            <option value="">Select Year</option>
                                            <option value="1">First Year</option>
                                            <option value="2">Second Year</option>
                                            <option value="3">Third Year</option>
                                            <option value="4">Fourth Year</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Other People Section -->
                            <div id="other-people-section" class="form-section">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label for="occupation" class="form-label">Occupation *</label>
                                        <input type="text" class="form-control" id="occupation" name="occupation">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Address *</label>
                                        <textarea class="form-control" id="address" name="address" rows="1"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="willing_to_donate" name="willing_to_donate" value="1" required>
                                        <label class="form-check-label" for="willing_to_donate">
                                            I am willing to donate blood when needed
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-donate">
                                        <i class="fas fa-heartbeat me-2"></i>Register as Blood Donor
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle between college student and other people
        const toggleOptions = document.querySelectorAll('.toggle-option');
        const donorTypeInput = document.getElementById('donorType');
        const collegeSection = document.getElementById('college-student-section');
        const otherSection = document.getElementById('other-people-section');
        
        toggleOptions.forEach(option => {
            option.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                
                // Update active class
                toggleOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                
                // Show/hide sections
                if (target === 'college-student') {
                    collegeSection.classList.add('active');
                    otherSection.classList.remove('active');
                    donorTypeInput.value = 'college_student';
                    
                    // Make college fields required
                    document.getElementById('department').setAttribute('required', 'required');
                    document.getElementById('year').setAttribute('required', 'required');
                    
                    // Remove required from other fields
                    document.getElementById('occupation').removeAttribute('required');
                    document.getElementById('address').removeAttribute('required');
                } else {
                    collegeSection.classList.remove('active');
                    otherSection.classList.add('active');
                    donorTypeInput.value = 'other_people';
                    
                    // Make other fields required
                    document.getElementById('occupation').setAttribute('required', 'required');
                    document.getElementById('address').setAttribute('required', 'required');
                    
                    // Remove required from college fields
                    document.getElementById('department').removeAttribute('required');
                    document.getElementById('year').removeAttribute('required');
                }
            });
        });
        
        // Age validation based on DOB
        const dobInput = document.getElementById('dob');
        const ageInput = document.getElementById('age');
        
        dobInput.addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }
            
            if (age >= 18 && age <= 65) {
                ageInput.value = age;
            } else {
                alert('You must be between 18 and 65 years old to donate blood.');
                this.value = '';
                ageInput.value = '';
            }
        });
    });
</script>

<?php
// Include footer
require_once './includes/footer.php';
?>