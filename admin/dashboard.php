<?php
require_once '../includes/config.php';
checkRole('admin');
$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'teacher'");
$totalTeachers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
$totalStudents = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM admissions WHERE status = 'pending'");
$pendingAdmissions = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM blog_posts");
$totalBlogPosts = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM contacts WHERE status = 'unread'");
$unreadMessages = $stmt->fetch()['total'];
?>

<style>
    .dashboard-container {
        padding: 20px 0;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .dashboard-header h1 {
        color: var(--primary-blue);
        font-size: 2rem;
    }
    
    .welcome-message {
        background: linear-gradient(135deg, var(--secondary-blue), var(--accent-green));
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        font-size: 1.2rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
    }
    
    .stat-card.users::before { background-color: var(--secondary-blue); }
    .stat-card.teachers::before { background-color: var(--accent-orange); }
    .stat-card.students::before { background-color: var(--accent-green); }
    .stat-card.admissions::before { background-color: #e74c3c; }
    .stat-card.blog::before { background-color: #9b59b6; }
    .stat-card.messages::before { background-color: #1abc9c; }
    
    .stat-card h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: var(--primary-blue);
    }
    
    .stat-card p {
        color: #666;
        margin-bottom: 15px;
    }
    
    .stat-card .stat-icon {
        font-size: 2.5rem;
        color: rgba(0,0,0,0.1);
        position: absolute;
        right: 20px;
        bottom: 20px;
    }
    
    .quick-actions {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .quick-actions h2 {
        color: var(--primary-blue);
        margin-bottom: 25px;
        border-bottom: 3px solid var(--accent-orange);
        padding-bottom: 10px;
    }
    
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .action-card {
        background: var(--light-bg);
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .action-card:hover {
        border-color: var(--secondary-blue);
        background: white;
        transform: translateY(-3px);
    }
    
    .action-card i {
        font-size: 2rem;
        color: var(--secondary-blue);
        margin-bottom: 15px;
    }
    
    .action-card h4 {
        color: var(--primary-blue);
        margin-bottom: 10px;
    }
    
    .recent-activities {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .activity-item {
        padding: 15px;
        border-left: 4px solid var(--accent-green);
        margin-bottom: 15px;
        background: var(--light-bg);
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <div class="welcome-message">
            Welcome, <?php echo $_SESSION['full_name']; ?>!
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card users">
            <h3><?php echo $totalUsers; ?></h3>
            <p>Total Users</p>
            <i class="fas fa-users stat-icon"></i>
        </div>
        
        <div class="stat-card teachers">
            <h3><?php echo $totalTeachers; ?></h3>
            <p>Teachers</p>
            <i class="fas fa-chalkboard-teacher stat-icon"></i>
        </div>
        
        <div class="stat-card students">
            <h3><?php echo $totalStudents; ?></h3>
            <p>Students</p>
            <i class="fas fa-user-graduate stat-icon"></i>
        </div>
        
        <div class="stat-card admissions">
            <h3><?php echo $pendingAdmissions; ?></h3>
            <p>Pending Admissions</p>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
        
        <div class="stat-card blog">
            <h3><?php echo $totalBlogPosts; ?></h3>
            <p>Blog Posts</p>
            <i class="fas fa-blog stat-icon"></i>
        </div>
        
        <div class="stat-card messages">
            <h3><?php echo $unreadMessages; ?></h3>
            <p>Unread Messages</p>
            <i class="fas fa-envelope stat-icon"></i>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
        <div class="action-grid">
            <a href="manage_users.php" class="action-card">
                <i class="fas fa-user-cog"></i>
                <h4>Manage Users</h4>
                <p>Add/Edit/Delete users</p>
            </a>
            
            <a href="manage_pages.php" class="action-card">
                <i class="fas fa-file-alt"></i>
                <h4>Manage Pages</h4>
                <p>Edit website content</p>
            </a>
            
            <a href="manage_blog.php" class="action-card">
                <i class="fas fa-blog"></i>
                <h4>Blog Posts</h4>
                <p>Manage blog content</p>
            </a>
            
            <a href="view_admissions.php" class="action-card">
                <i class="fas fa-user-plus"></i>
                <h4>View Admissions</h4>
                <p>Check applications</p>
            </a>
            
            <a href="manage_faqs.php" class="action-card">
                <i class="fas fa-question-circle"></i>
                <h4>Manage FAQs</h4>
                <p>Edit frequently asked questions</p>
            </a>
            
            <a href="../logout.php" class="action-card">
                <i class="fas fa-sign-out-alt"></i>
                <h4>Logout</h4>
                <p>Sign out from system</p>
            </a>
        </div>
    </div>
    
    <div class="recent-activities">
        <h2><i class="fas fa-history"></i> Recent Activities</h2>
        <div class="activity-item">
            <strong>New Admission Application</strong>
            <p>John Doe applied for Grade 5 - Just now</p>
        </div>
        <div class="activity-item">
            <strong>New Blog Post Created</strong>
            <p>"Welcome to New Academic Year" - 2 hours ago</p>
        </div>
        <div class="activity-item">
            <strong>User Registered</strong>
            <p>Sarah Smith registered as student - Today, 10:30 AM</p>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>