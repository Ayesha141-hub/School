<?php
require_once 'includes/config.php';
$pageTitle = "Login";
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] == 'active') {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            
            // Redirect based on role
            if ($user['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } elseif ($user['role'] == 'teacher') {
                header('Location: teacher/dashboard.php');
            } else {
                header('Location: student/dashboard.php');
            }
            exit();
        } else {
            $error = "Your account is inactive. Please contact administrator.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<style>
    .login-container {
        max-width: 400px;
        margin: 50px auto;
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .login-container h2 {
        text-align: center;
        color: var(--primary-blue);
        margin-bottom: 30px;
        font-size: 2rem;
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
    
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .login-btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(to right, var(--secondary-blue), var(--accent-green));
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s;
    }
    
    .login-btn:hover {
        transform: translateY(-3px);
    }
    
    .login-links {
        text-align: center;
        margin-top: 20px;
    }
    
    .login-links a {
        color: var(--secondary-blue);
        text-decoration: none;
    }
    
    .role-selection {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .role-btn {
        flex: 1;
        padding: 10px;
        text-align: center;
        border: 2px solid #ddd;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .role-btn.active {
        background-color: var(--secondary-blue);
        color: white;
        border-color: var(--secondary-blue);
    }
    
    .demo-credentials {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-top: 20px;
        border-left: 4px solid var(--accent-orange);
    }
</style>

<div class="login-container">
    <h2><i class="fas fa-sign-in-alt"></i> Login to Your Account</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="demo-credentials">
        <h4>Demo Credentials:</h4>
        <p><strong>Admin:</strong> admin / admin123</p>
        <p><strong>Teacher:</strong> teacher1 / admin123</p>
        <p><strong>Student:</strong> student1 / admin123</p>
    </div>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="username"><i class="fas fa-user"></i> Username or Email</label>
            <input type="text" id="username" name="username" required placeholder="Enter username or email">
        </div>
        
        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Password</label>
            <input type="password" id="password" name="password" required placeholder="Enter password">
        </div>
        
        <button type="submit" class="login-btn">Login</button>
    </form>
    
    <div class="login-links">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <p><a href="#">Forgot Password?</a></p>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>