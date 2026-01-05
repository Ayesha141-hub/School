<?php
require_once 'includes/config.php';
$pageTitle = "Register";
require_once 'includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $role = sanitize($_POST['role']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        try {
            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Username or email already exists!";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new user (default role is student)
                $default_role = ($role == 'teacher') ? 'teacher' : 'student';
                
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, full_name, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $email, $hashed_password, $default_role, $full_name, $phone, $address]);
                
                $success = "Registration successful! You can now login.";
                $_POST = array(); // Clear form
            }
        } catch(Exception $e) {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<style>
    .register-container {
        max-width: 500px;
        margin: 50px auto;
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .register-container h2 {
        text-align: center;
        color: var(--primary-blue);
        margin-bottom: 30px;
        font-size: 2rem;
    }
    
    .register-tabs {
        display: flex;
        margin-bottom: 30px;
        border-bottom: 2px solid #eee;
    }
    
    .tab-btn {
        flex: 1;
        padding: 15px;
        background: none;
        border: none;
        font-size: 1.1rem;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        transition: all 0.3s;
        border-bottom: 3px solid transparent;
    }
    
    .tab-btn.active {
        color: var(--secondary-blue);
        border-bottom: 3px solid var(--secondary-blue);
    }
    
    .form-group {
        margin-bottom: 25px;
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
    
    .password-strength {
        margin-top: 5px;
        font-size: 0.85rem;
    }
    
    .strength-weak { color: #e74c3c; }
    .strength-medium { color: #f39c12; }
    .strength-strong { color: #27ae60; }
    
    .required::after {
        content: " *";
        color: #e74c3c;
    }
    
    .register-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(to right, var(--accent-green), #27ae60);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
    }
    
    .register-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .login-link {
        text-align: center;
        margin-top: 25px;
        color: #666;
    }
    
    .login-link a {
        color: var(--secondary-blue);
        text-decoration: none;
        font-weight: 600;
    }
    
    .role-selection {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .role-option {
        flex: 1;
        text-align: center;
        padding: 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .role-option:hover {
        border-color: var(--secondary-blue);
    }
    
    .role-option.active {
        border-color: var(--accent-green);
        background: rgba(39, 174, 96, 0.1);
    }
    
    .role-option i {
        font-size: 2rem;
        margin-bottom: 10px;
        display: block;
    }
    
    .terms-agreement {
        margin: 25px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .terms-agreement label {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
    }
    
    .terms-agreement input[type="checkbox"] {
        margin-top: 4px;
    }
    
    .password-requirements {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 0.9rem;
    }
    
    .password-requirements ul {
        margin: 10px 0 0 20px;
    }
</style>

<div class="register-container">
    <h2><i class="fas fa-user-plus"></i> Create Account</h2>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="register-tabs">
        <button class="tab-btn active" data-tab="student">Student</button>
        <button class="tab-btn" data-tab="teacher">Teacher</button>
    </div>
    
    <form method="POST" action="">
        <div class="role-selection">
            <div class="role-option active" data-role="student">
                <i class="fas fa-user-graduate"></i>
                <h4>Student</h4>
                <p>For students</p>
            </div>
            <div class="role-option" data-role="teacher">
                <i class="fas fa-chalkboard-teacher"></i>
                <h4>Teacher</h4>
                <p>For teachers</p>
            </div>
        </div>
        
        <input type="hidden" id="role" name="role" value="student">
        
        <div class="form-group">
            <label for="full_name" class="required">Full Name</label>
            <input type="text" id="full_name" name="full_name" required 
                   value="<?php echo $_POST['full_name'] ?? ''; ?>"
                   placeholder="Enter your full name">
        </div>
        
        <div class="form-group">
            <label for="username" class="required">Username</label>
            <input type="text" id="username" name="username" required 
                   value="<?php echo $_POST['username'] ?? ''; ?>"
                   placeholder="Choose a username">
            <small style="color: #666;">Only letters, numbers, and underscores allowed</small>
        </div>
        
        <div class="form-group">
            <label for="email" class="required">Email Address</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo $_POST['email'] ?? ''; ?>"
                   placeholder="Enter your email">
        </div>
        
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" 
                   value="<?php echo $_POST['phone'] ?? ''; ?>"
                   placeholder="Enter phone number">
        </div>
        
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" 
                      placeholder="Enter your address"><?php echo $_POST['address'] ?? ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="password" class="required">Password</label>
            <input type="password" id="password" name="password" required 
                   placeholder="Create a password"
                   onkeyup="checkPasswordStrength(this.value)">
            <div id="passwordStrength" class="password-strength"></div>
            
            <div class="password-requirements">
                <p><strong>Password must contain:</strong></p>
                <ul>
                    <li id="lengthReq">At least 6 characters</li>
                    <li id="uppercaseReq">One uppercase letter</li>
                    <li id="lowercaseReq">One lowercase letter</li>
                    <li id="numberReq">One number</li>
                </ul>
            </div>
        </div>
        
        <div class="form-group">
            <label for="confirm_password" class="required">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required 
                   placeholder="Confirm your password"
                   onkeyup="checkPasswordMatch()">
            <div id="passwordMatch" class="password-strength"></div>
        </div>
        
        <div class="terms-agreement">
            <label>
                <input type="checkbox" name="terms" required>
                <span>I agree to the <a href="terms.php" style="color: var(--secondary-blue);">Terms & Conditions</a> and <a href="privacy.php" style="color: var(--secondary-blue);">Privacy Policy</a></span>
            </label>
        </div>
        
        <button type="submit" class="register-btn">
            <i class="fas fa-user-plus"></i> Create Account
        </button>
    </form>
    
    <div class="login-link">
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<script>
    // Tab functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const roleOptions = document.querySelectorAll('.role-option');
    const roleInput = document.getElementById('role');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tab = this.dataset.tab;
            
            // Update tabs
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Update role selection
            roleOptions.forEach(opt => opt.classList.remove('active'));
            document.querySelector(`.role-option[data-role="${tab}"]`).classList.add('active');
            roleInput.value = tab;
        });
    });
    
    roleOptions.forEach(option => {
        option.addEventListener('click', function() {
            const role = this.dataset.role;
            
            // Update role selection
            roleOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            
            // Update tabs
            tabBtns.forEach(btn => btn.classList.remove('active'));
            document.querySelector(`.tab-btn[data-tab="${role}"]`).classList.add('active');
            roleInput.value = role;
        });
    });
    
    // Password strength checker
    function checkPasswordStrength(password) {
        const strengthDiv = document.getElementById('passwordStrength');
        const lengthReq = document.getElementById('lengthReq');
        const uppercaseReq = document.getElementById('uppercaseReq');
        const lowercaseReq = document.getElementById('lowercaseReq');
        const numberReq = document.getElementById('numberReq');
        
        let strength = 0;
        let messages = [];
        
        // Check length
        if (password.length >= 6) {
            strength++;
            lengthReq.style.color = '#27ae60';
            lengthReq.innerHTML = '✓ At least 6 characters';
        } else {
            lengthReq.style.color = '#e74c3c';
            lengthReq.innerHTML = 'At least 6 characters';
        }
        
        // Check uppercase
        if (/[A-Z]/.test(password)) {
            strength++;
            uppercaseReq.style.color = '#27ae60';
            uppercaseReq.innerHTML = '✓ One uppercase letter';
        } else {
            uppercaseReq.style.color = '#e74c3c';
            uppercaseReq.innerHTML = 'One uppercase letter';
        }
        
        // Check lowercase
        if (/[a-z]/.test(password)) {
            strength++;
            lowercaseReq.style.color = '#27ae60';
            lowercaseReq.innerHTML = '✓ One lowercase letter';
        } else {
            lowercaseReq.style.color = '#e74c3c';
            lowercaseReq.innerHTML = 'One lowercase letter';
        }
        
        // Check number
        if (/[0-9]/.test(password)) {
            strength++;
            numberReq.style.color = '#27ae60';
            numberReq.innerHTML = '✓ One number';
        } else {
            numberReq.style.color = '#e74c3c';
            numberReq.innerHTML = 'One number';
        }
        
        // Update strength display
        if (password.length === 0) {
            strengthDiv.textContent = '';
            strengthDiv.className = 'password-strength';
        } else if (strength <= 2) {
            strengthDiv.textContent = 'Weak password';
            strengthDiv.className = 'password-strength strength-weak';
        } else if (strength === 3) {
            strengthDiv.textContent = 'Medium password';
            strengthDiv.className = 'password-strength strength-medium';
        } else {
            strengthDiv.textContent = 'Strong password';
            strengthDiv.className = 'password-strength strength-strong';
        }
    }
    
    // Password match checker
    function checkPasswordMatch() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const matchDiv = document.getElementById('passwordMatch');
        
        if (confirmPassword.length === 0) {
            matchDiv.textContent = '';
            matchDiv.className = 'password-strength';
        } else if (password === confirmPassword) {
            matchDiv.textContent = 'Passwords match';
            matchDiv.className = 'password-strength strength-strong';
        } else {
            matchDiv.textContent = 'Passwords do not match';
            matchDiv.className = 'password-strength strength-weak';
        }
    }
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const terms = document.querySelector('input[name="terms"]').checked;
        
        if (!terms) {
            e.preventDefault();
            alert('You must agree to the Terms & Conditions');
            return;
        }
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return;
        }
        
        if (password.length < 6) {
            e.preventDefault();
            alert('Password must be at least 6 characters long!');
            return;
        }
    });
    
    // Auto-focus first field
    document.getElementById('full_name').focus();
</script>

<?php
require_once 'includes/footer.php';
?>