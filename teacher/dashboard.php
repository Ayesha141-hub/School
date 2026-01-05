<?php
require_once '../includes/config.php';
checkRole('teacher');
$pageTitle = "Teacher Dashboard";
require_once '../includes/header.php';

$teacherId = $_SESSION['user_id'];

// Get teacher's assigned classes
$stmt = $pdo->prepare("SELECT c.* FROM classes c WHERE c.teacher_id = ?");
$stmt->execute([$teacherId]);
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total students
$stmt = $pdo->prepare("SELECT COUNT(cs.id) as total FROM class_students cs 
                       JOIN classes c ON cs.class_id = c.id 
                       WHERE c.teacher_id = ?");
$stmt->execute([$teacherId]);
$totalStudents = $stmt->fetch()['total'];

// Get recent marks uploaded
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM marks WHERE teacher_id = ?");
$stmt->execute([$teacherId]);
$marksUploaded = $stmt->fetch()['total'];
?>

<style>
    .teacher-dashboard {
        padding: 20px 0;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .dashboard-header h1 {
        color: var(--primary-blue);
        font-size: 2rem;
    }
    
    .teacher-info-card {
        background: linear-gradient(135deg, var(--secondary-blue), var(--accent-green));
        color: white;
        padding: 20px 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 15px;
    }
    
    .teacher-avatar {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--secondary-blue);
        font-size: 2rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-top: 5px solid var(--accent-orange);
    }
    
    .stat-card h3 {
        font-size: 2.5rem;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }
    
    .classes-section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .section-header h2 {
        color: var(--primary-blue);
        font-size: 1.8rem;
    }
    
    .classes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .class-card {
        background: var(--light-bg);
        padding: 25px;
        border-radius: 10px;
        border-left: 5px solid var(--accent-green);
        transition: transform 0.3s ease;
    }
    
    .class-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .class-card h4 {
        color: var(--primary-blue);
        margin-bottom: 15px;
        font-size: 1.3rem;
    }
    
    .class-meta {
        margin-bottom: 20px;
    }
    
    .class-meta p {
        margin-bottom: 8px;
        color: #666;
    }
    
    .class-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
    
    .action-btn {
        flex: 1;
        padding: 10px;
        text-align: center;
        background: var(--secondary-blue);
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .action-btn:hover {
        background: var(--primary-blue);
        transform: translateY(-2px);
    }
    
    .action-btn.orange {
        background: var(--accent-orange);
    }
    
    .action-btn.green {
        background: var(--accent-green);
    }
    
    .quick-actions {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
</style>

<div class="teacher-dashboard">
    <div class="dashboard-header">
        <h1><i class="fas fa-chalkboard-teacher"></i> Teacher Dashboard</h1>
        <div class="teacher-info-card">
            <div class="teacher-avatar">
                <i class="fas fa-user-tie"></i>
            </div>
            <div>
                <h3><?php echo $_SESSION['full_name']; ?></h3>
                <p>Teacher | <?php echo count($classes); ?> Classes</p>
            </div>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo count($classes); ?></h3>
            <p>Assigned Classes</p>
            <i class="fas fa-chalkboard"></i>
        </div>
        
        <div class="stat-card">
            <h3><?php echo $totalStudents; ?></h3>
            <p>Total Students</p>
            <i class="fas fa-user-graduate"></i>
        </div>
        
        <div class="stat-card">
            <h3><?php echo $marksUploaded; ?></h3>
            <p>Marks Uploaded</p>
            <i class="fas fa-chart-bar"></i>
        </div>
        
        <div class="stat-card">
            <h3>100%</h3>
            <p>Attendance Today</p>
            <i class="fas fa-calendar-check"></i>
        </div>
    </div>
    
    <div class="classes-section">
        <div class="section-header">
            <h2><i class="fas fa-book-open"></i> My Classes</h2>
            <a href="upload_marks.php" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload Marks
            </a>
        </div>
        
        <?php if (count($classes) > 0): ?>
        <div class="classes-grid">
            <?php foreach ($classes as $class): ?>
            <div class="class-card">
                <h4><?php echo htmlspecialchars($class['class_name']); ?></h4>
                <div class="class-meta">
                    <p><i class="fas fa-door-open"></i> Room: <?php echo htmlspecialchars($class['room_number']); ?></p>
                    <p><i class="fas fa-calendar-alt"></i> Year: <?php echo htmlspecialchars($class['academic_year']); ?></p>
                    <p><i class="fas fa-clock"></i> Schedule: <?php echo htmlspecialchars($class['schedule']); ?></p>
                </div>
                <div class="class-actions">
                    <a href="class_students.php?class_id=<?php echo $class['id']; ?>" class="action-btn">
                        <i class="fas fa-users"></i> Students
                    </a>
                    <a href="take_attendance.php?class_id=<?php echo $class['id']; ?>" class="action-btn orange">
                        <i class="fas fa-clipboard-check"></i> Attendance
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 10px;">
            <i class="fas fa-chalkboard-teacher" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3>No Classes Assigned</h3>
            <p>You haven't been assigned any classes yet. Please contact the administrator.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="quick-actions">
        <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
        <div class="actions-grid">
            <a href="upload_marks.php" class="action-btn">
                <i class="fas fa-upload"></i> Upload Marks
            </a>
            <a href="view_attendance.php" class="action-btn orange">
                <i class="fas fa-clipboard-list"></i> View Attendance
            </a>
            <a href="view_schedule.php" class="action-btn green">
                <i class="fas fa-calendar-alt"></i> My Schedule
            </a>
            <a href="../logout.php" class="action-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
