<?php
require_once 'includes/config.php';
$pageTitle = "Admissions";
require_once 'includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_name = sanitize($_POST['student_name']);
    $father_name = sanitize($_POST['father_name']);
    $mother_name = sanitize($_POST['mother_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $previous_school = sanitize($_POST['previous_school']);
    $grade_applying_for = $_POST['grade_applying_for'];
    
    // Basic validation
    if (empty($student_name) || empty($father_name) || empty($date_of_birth) || 
        empty($gender) || empty($email) || empty($grade_applying_for)) {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO admissions (student_name, father_name, mother_name, date_of_birth, gender, email, phone, address, previous_school, grade_applying_for) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$student_name, $father_name, $mother_name, $date_of_birth, $gender, $email, $phone, $address, $previous_school, $grade_applying_for]);
            
            $success = "Admission application submitted successfully! We'll contact you soon.";
            
            $_POST = array();
            
        } catch(Exception $e) {
            $error = "Something went wrong. Please try again later.";
        }
    }
}

$page = getPageContent('admission', $pdo);
?>

<style>
    .admission-hero {
        background: linear-gradient(135deg, rgba(39, 174, 96, 0.9), rgba(52, 152, 219, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .admission-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin: 50px 0;
    }
    
    .step-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        position: relative;
        transition: transform 0.3s ease;
    }
    
    .step-card:hover {
        transform: translateY(-10px);
    }
    
    .step-number {
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        background: var(--accent-orange);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .step-card i {
        font-size: 3rem;
        color: var(--secondary-blue);
        margin-bottom: 20px;
    }
    
    .requirements {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .requirements-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .requirement-item {
        padding: 20px;
        background: var(--light-bg);
        border-radius: 8px;
        border-left: 4px solid var(--accent-green);
    }
    
    .fee-structure {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        color: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
    }
    
    .fee-table {
        background: white;
        color: #333;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }
    
    .fee-table table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .fee-table th {
        background: var(--accent-green);
        color: white;
        padding: 15px;
        text-align: left;
    }
    
    .fee-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .fee-table tr:hover {
        background-color: #f9f9f9;
    }
    
    .admission-form {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .form-section {
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 2px solid var(--light-bg);
    }
    
    .form-section:last-child {
        border-bottom: none;
    }
    
    .form-section h3 {
        color: var(--primary-blue);
        margin-bottom: 25px;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--primary-blue);
        font-weight: 500;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .required::after {
        content: " *";
        color: #e74c3c;
    }
    
    .submit-btn {
        background: linear-gradient(to right, var(--accent-green), #27ae60);
        color: white;
        padding: 15px 50px;
        border: none;
        border-radius: 5px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .age-calculator {
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 0.9rem;
    }
    
    .scholarship-info {
        background: linear-gradient(135deg, #f39c12, #e74c3c);
        color: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        text-align: center;
    }
    
    .faq-section {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .faq-item {
        margin-bottom: 20px;
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .faq-question {
        padding: 20px;
        background: var(--light-bg);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .faq-answer {
        padding: 20px;
        display: none;
    }
    
    .important-dates {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .date-item {
        display: flex;
        justify-content: space-between;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .date-item:last-child {
        border-bottom: none;
    }
</style>

<div class="admission-hero">
    <h1>Admissions Open for 2024-25</h1>
    <p>Give your child the gift of quality education at BrightFuture School</p>
    <a href="#apply" class="btn btn-orange" style="margin-top: 20px;">Apply Now</a>
</div>

<div class="about-content">
    <?php echo $page['page_content']; ?>
</div>

<div class="admission-steps">
    <div class="step-card">
        <div class="step-number">1</div>
        <i class="fas fa-file-alt"></i>
        <h3>Submit Application</h3>
        <p>Fill the online application form with required details</p>
    </div>
    
    <div class="step-card">
        <div class="step-number">2</div>
        <i class="fas fa-calendar-check"></i>
        <h3>Entrance Test</h3>
        <p>Appear for entrance test and interview (if applicable)</p>
    </div>
    
    <div class="step-card">
        <div class="step-number">3</div>
        <i class="fas fa-file-invoice-dollar"></i>
        <h3>Fee Payment</h3>
        <p>Complete admission fee payment online or at campus</p>
    </div>
    
    <div class="step-card">
        <div class="step-number">4</div>
        <i class="fas fa-user-check"></i>
        <h3>Confirmation</h3>
        <p>Receive admission confirmation and welcome kit</p>
    </div>
</div>

<div class="important-dates">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Important Dates</h2>
    <div class="date-item">
        <span>Admission Process Begins</span>
        <strong>January 15, 2024</strong>
    </div>
    <div class="date-item">
        <span>Last Date for Applications</span>
        <strong>March 31, 2024</strong>
    </div>
    <div class="date-item">
        <span>Entrance Tests</span>
        <strong>April 10-20, 2024</strong>
    </div>
    <div class="date-item">
        <span>Result Declaration</span>
        <strong>April 30, 2024</strong>
    </div>
    <div class="date-item">
        <span>Session Commences</span>
        <strong>June 1, 2024</strong>
    </div>
</div>

<div class="requirements">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Admission Requirements</h2>
    <div class="requirements-list">
        <div class="requirement-item">
            <h4><i class="fas fa-check-circle" style="color: var(--accent-green);"></i> Age Criteria</h4>
            <p>Minimum age for Nursery: 3+ years as of June 1</p>
        </div>
        
        <div class="requirement-item">
            <h4><i class="fas fa-check-circle" style="color: var(--accent-green);"></i> Documents Required</h4>
            <p>Birth certificate, previous school report card, passport photos</p>
        </div>
        
        <div class="requirement-item">
            <h4><i class="fas fa-check-circle" style="color: var(--accent-green);"></i> Transfer Certificate</h4>
            <p>Required for admission to Grade 2 and above</p>
        </div>
        
        <div class="requirement-item">
            <h4><i class="fas fa-check-circle" style="color: var(--accent-green);"></i> Medical Certificate</h4>
            <p>Medical fitness certificate from registered doctor</p>
        </div>
    </div>
</div>

<div class="fee-structure">
    <h2 style="margin-bottom: 30px; text-align: center;">Fee Structure 2024-25</h2>
    <div class="fee-table">
        <table>
            <thead>
                <tr>
                    <th>Grade</th>
                    <th>Admission Fee</th>
                    <th>Annual Tuition</th>
                    <th>Total Annual</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nursery - KG</td>
                    <td>$500</td>
                    <td>$3,000</td>
                    <td>$3,500</td>
                </tr>
                <tr>
                    <td>Grade 1-5</td>
                    <td>$600</td>
                    <td>$3,500</td>
                    <td>$4,100</td>
                </tr>
                <tr>
                    <td>Grade 6-8</td>
                    <td>$700</td>
                    <td>$4,000</td>
                    <td>$4,700</td>
                </tr>
                <tr>
                    <td>Grade 9-12</td>
                    <td>$800</td>
                    <td>$4,500</td>
                    <td>$5,300</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p style="margin-top: 20px; text-align: center; font-size: 0.9rem;">* Fees are subject to change. Installment plans available.</p>
</div>

<div class="scholarship-info" id="scholarship">
    <h2>Scholarships Available</h2>
    <p style="margin: 20px 0; font-size: 1.2rem;">Merit-based scholarships up to 100% for exceptional students</p>
    <a href="contact.php" class="btn btn-orange">Contact for Scholarship Details</a>
</div>

<div class="admission-form" id="apply">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Online Admission Form</h2>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-section">
            <h3><i class="fas fa-user-graduate"></i> Student Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="student_name" class="required">Student Full Name</label>
                    <input type="text" id="student_name" name="student_name" required 
                           value="<?php echo $_POST['student_name'] ?? ''; ?>"
                           placeholder="Enter student's full name">
                </div>
                
                <div class="form-group">
                    <label for="date_of_birth" class="required">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required 
                           value="<?php echo $_POST['date_of_birth'] ?? ''; ?>"
                           max="<?php echo date('Y-m-d'); ?>">
                    <div class="age-calculator" id="ageCalculator">
                        Age will be calculated automatically
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="gender" class="required">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo ($_POST['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($_POST['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($_POST['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="grade_applying_for" class="required">Grade Applying For</label>
                    <select id="grade_applying_for" name="grade_applying_for" required>
                        <option value="">Select Grade</option>
                        <option value="Nursery" <?php echo ($_POST['grade_applying_for'] ?? '') == 'Nursery' ? 'selected' : ''; ?>>Nursery</option>
                        <option value="KG" <?php echo ($_POST['grade_applying_for'] ?? '') == 'KG' ? 'selected' : ''; ?>>KG</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="Grade <?php echo $i; ?>" <?php echo ($_POST['grade_applying_for'] ?? '') == "Grade $i" ? 'selected' : ''; ?>>
                                Grade <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h3><i class="fas fa-users"></i> Parent/Guardian Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="father_name" class="required">Father's Name</label>
                    <input type="text" id="father_name" name="father_name" required 
                           value="<?php echo $_POST['father_name'] ?? ''; ?>"
                           placeholder="Enter father's full name">
                </div>
                
                <div class="form-group">
                    <label for="mother_name">Mother's Name</label>
                    <input type="text" id="mother_name" name="mother_name" 
                           value="<?php echo $_POST['mother_name'] ?? ''; ?>"
                           placeholder="Enter mother's full name">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="required">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo $_POST['email'] ?? ''; ?>"
                           placeholder="Enter parent's email">
                </div>
                
                <div class="form-group">
                    <label for="phone" class="required">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required 
                           value="<?php echo $_POST['phone'] ?? ''; ?>"
                           placeholder="Enter parent's phone number">
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h3><i class="fas fa-home"></i> Contact Information</h3>
            <div class="form-group">
                <label for="address" class="required">Complete Address</label>
                <textarea id="address" name="address" required 
                          placeholder="Enter complete address with city, state, and zip code"><?php echo $_POST['address'] ?? ''; ?></textarea>
            </div>
        </div>
        
        <div class="form-section">
            <h3><i class="fas fa-school"></i> Previous School Information</h3>
            <div class="form-group">
                <label for="previous_school">Previous School Name (if any)</label>
                <input type="text" id="previous_school" name="previous_school" 
                       value="<?php echo $_POST['previous_school'] ?? ''; ?>"
                       placeholder="Name of previous school attended">
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i> Submit Application
            </button>
            <p style="margin-top: 20px; color: #666; font-size: 0.9rem;">
                By submitting this form, you agree to our <a href="terms.php" style="color: var(--secondary-blue);">Terms & Conditions</a>
            </p>
        </div>
    </form>
</div>

<div class="faq-section">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Admission FAQs</h2>
    
    <div class="faq-item">
        <div class="faq-question">
            What is the age criteria for admission?
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>The minimum age for Nursery is 3+ years as of June 1 of the academic year. For Grade 1, the minimum age is 5+ years.</p>
        </div>
    </div>
    
    <div class="faq-item">
        <div class="faq-question">
            What documents are required for admission?
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Required documents include: Birth certificate, previous school report card, transfer certificate (for Grade 2+), passport photos, and medical certificate.</p>
        </div>
    </div>
    
    <div class="faq-item">
        <div class="faq-question">
            Is there an entrance test?
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Yes, for Grade 1 and above, students need to appear for an entrance test covering basic subjects. For Nursery and KG, there's a simple interaction session.</p>
        </div>
    </div>
    
    <div class="faq-item">
        <div class="faq-question">
            Are scholarships available?
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Yes, we offer merit-based scholarships up to 100% for exceptional students. Contact our admission office for details.</p>
        </div>
    </div>
</div>

<script>
    // Age calculator
    document.getElementById('date_of_birth').addEventListener('change', function() {
        const dob = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        
        document.getElementById('ageCalculator').innerHTML = `Age: ${age} years`;
    });
    
    // FAQ toggle
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const icon = this.querySelector('i');
            
            if (answer.style.display === 'block') {
                answer.style.display = 'none';
                icon.className = 'fas fa-chevron-down';
            } else {
                answer.style.display = 'block';
                icon.className = 'fas fa-chevron-up';
            }
        });
    });
    
    // Grade selection validation
    document.getElementById('grade_applying_for').addEventListener('change', function() {
        const grade = this.value;
        const dobField = document.getElementById('date_of_birth');
        
        if (grade === 'Nursery' || grade === 'KG') {
            dobField.max = '<?php echo date('Y-m-d'); ?>';
        } else {
            // For higher grades, adjust max date
            const year = new Date().getFullYear() - 5;
            dobField.max = year + '-12-31';
        }
    });
</script>

<?php
require_once 'includes/footer.php';
?>