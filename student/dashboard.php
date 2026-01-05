<?php
require_once '../includes/config.php';
checkRole('student');
$pageTitle = "Student Dashboard";
require_once '../includes/header.php';

$studentId = $_SESSION['user_id'];

// Get student's class
$stmt = $pdo->prepare("SELECT c.* FROM classes c 
                       JOIN class_students cs ON c.id = cs.class_id 
                       WHERE cs.student_id = ?");
$stmt->execute([$studentId]);
$studentClass = $stmt->fetch(PDO::FETCH_ASSOC);

// Get student's marks
$stmt = $pdo->prepare("SELECT * FROM marks WHERE student_id = ? ORDER BY exam_date DESC LIMIT 5");
$stmt->execute([$studentId]);
$recentMarks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get attendance summary
$stmt = $pdo->prepare("SELECT 
    COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
    COUNT(CASE WHEN status = 'late' THEN 1 END) as late,
    COUNT(*) as total
    FROM attendance WHERE student_id = ? AND MONTH(attendance_date) = MONTH(CURRENT_DATE())");
$stmt->execute([$studentId]);
$attendance = $stmt->fetch(PDO::FETCH_ASSOC);

// Calculate attendance percentage
$attendancePercentage = $attendance['total'] > 0 ? 
    round(($attendance['present'] / $attendance['total']) * 100, 2) : 0;
?>

<style>
    .student-dashboard {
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
    
    .student-info-card {
        background: linear-gradient(135deg, var(--accent-green), #2ecc71);
        color: white;
        padding: 20px 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 15px;
    }
    
    .student-avatar {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-green);
        font-size: 2rem;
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
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-top: 5px solid var(--secondary-blue);
    }
    
    .stat-card h3 {
        font-size: 2.5rem;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }
    
    .attendance-card {
        border-top-color: var(--accent-green);
    }
    
    .marks-card {
        border-top-color: var(--accent-orange);
    }
    
    .class-card {
        border-top-color: #9b59b6;
    }
    
    .info-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .info-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .info-card h3 {
        color: var(--primary-blue);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid var(--accent-orange);
        font-size: 1.5rem;
    }
    
    .marks-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .marks-table th {
        background: var(--light-bg);
        padding: 12px;
        text-align: left;
        color: var(--primary-blue);
        font-weight: 600;
    }
    
    .marks-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    
    .marks-table tr:hover {
        background-color: #f9f9f9;
    }
    
    .grade-excellent { color: var(--accent-green); font-weight: 600; }
    .grade-good { color: #3498db; font-weight: 600; }
    .grade-average { color: #f39c12; font-weight: 600; }
    .grade-poor { color: #e74c3c; font-weight: 600; }
    
    .attendance-details {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    
    .attendance-item {
        flex: 1;
        text-align: center;
        padding: 15px;
        border-radius: 8px;
    }
    
    .present { background: #d4edda; color: #155724; }
    .absent { background: #f8d7da; color: #721c24; }
    .late { background: #fff3cd; color: #856404; }
    
    .class-info p {
        margin-bottom: 15px;
        padding: 10px;
        background: var(--light-bg);
        border-radius: 5px;
        border-left: 4px solid var(--secondary-blue);
    }
    
    .class-info i {
        color: var(--secondary-blue);
        margin-right: 10px;
        width: 20px;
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
    
    .action-btn {
        padding: 15px;
        background: var(--secondary-blue);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
    
    .action-btn:hover {
        background: var(--primary-blue);
        transform: translateY(-3px);
    }
    
    .action-btn i {
        font-size: 1.5rem;
    }
    
    .action-btn.orange { background: var(--accent-orange); }
    .action-btn.green { background: var(--accent-green); }
    .action-btn.purple { background: #9b59b6; }
</style>

<div class="student-dashboard">
    <div class="dashboard-header">
        <h1><i class="fas fa-user-graduate"></i> Student Dashboard</h1>
        <div class="student-info-card">
            <div class="student-avatar">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <h3><?php echo $_SESSION['full_name']; ?></h3>
                <p><?php echo $studentClass ? htmlspecialchars($studentClass['class_name']) : 'No class assigned'; ?></p>
            </div>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card attendance-card">
            <h3><?php echo $attendancePercentage; ?>%</h3>
            <p>Attendance (This Month)</p>
            <i class="fas fa-calendar-check"></i>
        </div>
        
        <div class="stat-card marks-card">
            <h3><?php echo count($recentMarks); ?></h3>
            <p>Recent Exams</p>
            <i class="fas fa-chart-line"></i>
        </div>
        
        <div class="stat-card class-card">
            <h3><?php echo $studentClass ? $studentClass['class_name'] : 'N/A'; ?></h3>
            <p>Current Class</p>
            <i class="fas fa-school"></i>
        </div>
    </div>
    
    <div class="info-cards">
        <div class="info-card">
            <h3><i class="fas fa-chart-bar"></i> Recent Marks</h3>
            <?php if (count($recentMarks) > 0): ?>
            <table class="marks-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Total</th>
                        <th>Percentage</th>
                        <th>Exam Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMarks as $mark): 
                        $percentage = ($mark['marks_obtained'] / $mark['total_marks']) * 100;
                        $gradeClass = '';
                        if ($percentage >= 80) $gradeClass = 'grade-excellent';
                        elseif ($percentage >= 60) $gradeClass = 'grade-good';
                        elseif ($percentage >= 40) $gradeClass = 'grade-average';
                        else $gradeClass = 'grade-poor';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($mark['subject']); ?></td>
                        <td><?php echo $mark['marks_obtained']; ?></td>
                        <td><?php echo $mark['total_marks']; ?></td>
                        <td class="<?php echo $gradeClass; ?>"><?php echo round($percentage, 2); ?>%</td>
                        <td><?php echo htmlspecialchars($mark['exam_type']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="view_marks.php" style="display: inline-block; margin-top: 15px; color: var(--secondary-blue); text-decoration: none;">
                <i class="fas fa-eye"></i> View All Marks
            </a>
            <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #666;">No marks available yet.</p>
            <?php endif; ?>
        </div>
        
        <div class="info-card">
            <h3><i class="fas fa-user-clock"></i> Attendance Details</h3>
            <div class="attendance-details">
                <div class="attendance-item present">
                    <h4><?php echo $attendance['present']; ?></h4>
                    <p>Present</p>
                </div>
                <div class="attendance-item absent">
                    <h4><?php echo $attendance['absent']; ?></h4>
                    <p>Absent</p>
                </div>
                <div class="attendance-item late">
                    <h4><?php echo $attendance['late']; ?></h4>
                    <p>Late</p>
                </div>
            </div>
            
            <h4 style="margin-top: 25px; color: var(--primary-blue);">Class Information</h4>
            <?php if ($studentClass): ?>
            <div class="class-info">
                <p><i class="fas fa-door-open"></i> Room: <?php echo htmlspecialchars($studentClass['room_number']); ?></p>
                <p><i class="fas fa-calendar-alt"></i> Academic Year: <?php echo htmlspecialchars($studentClass['academic_year']); ?></p>
                <p><i class="fas fa-clock"></i> Schedule: <?php echo htmlspecialchars($studentClass['schedule']); ?></p>
            </div>
            <?php else: ?>
            <p style="text-align: center; padding: 20px; color: #666;">Not assigned to any class.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="quick-actions">
        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        <div class="actions-grid">
            <a href="view_marks.php" class="action-btn">
                <i class="fas fa-chart-line"></i>
                <span>View All Marks</span>
            </a>
            <a href="view_attendance.php" class="action-btn orange">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance Record</span>
            </a>
            <a href="view_schedule.php" class="action-btn green">
                <i class="fas fa-calendar-alt"></i>
                <span>Class Schedule</span>
            </a>
            <a href="../logout.php" class="action-btn purple">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>