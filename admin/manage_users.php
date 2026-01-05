<?php
require_once '../includes/config.php';
checkRole('admin');
$pageTitle = "Manage Users";
require_once '../includes/header.php';

// Handle user deletion
if (isset($_GET['delete'])) {
    $userId = intval($_GET['delete']);
    if ($userId != $_SESSION['user_id']) { // Prevent self-deletion
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $_SESSION['success'] = "User deleted successfully!";
        header('Location: manage_users.php');
        exit();
    }
}

// Handle user status update
if (isset($_GET['toggle_status'])) {
    $userId = intval($_GET['toggle_status']);
    $stmt = $pdo->prepare("UPDATE users SET status = IF(status='active','inactive','active') WHERE id = ?");
    $stmt->execute([$userId]);
    $_SESSION['success'] = "User status updated!";
    header('Location: manage_users.php');
    exit();
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .manage-container {
        padding: 20px 0;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .page-header h1 {
        color: var(--primary-blue);
        font-size: 2rem;
    }
    
    .add-btn {
        background: linear-gradient(to right, var(--accent-green), #2ecc71);
        color: white;
        padding: 12px 25px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .add-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .users-table {
        width: 100%;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .users-table table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .users-table th {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        color: white;
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }
    
    .users-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .users-table tr:hover {
        background-color: #f9f9f9;
    }
    
    .role-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .role-admin { background: #e74c3c; color: white; }
    .role-teacher { background: #3498db; color: white; }
    .role-student { background: #2ecc71; color: white; }
    
    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .status-active { background: #d4edda; color: #155724; }
    .status-inactive { background: #f8d7da; color: #721c24; }
    
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    
    .action-btn {
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    
    .edit-btn { background: #3498db; color: white; }
    .delete-btn { background: #e74c3c; color: white; }
    .status-btn { background: #f39c12; color: white; }
    
    .action-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .search-box {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
    }
    
    .search-box input {
        flex: 1;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
    }
    
    .search-btn {
        background: var(--secondary-blue);
        color: white;
        border: none;
        padding: 0 25px;
        border-radius: 5px;
        cursor: pointer;
    }
</style>

<div class="manage-container">
    <div class="page-header">
        <h1><i class="fas fa-users-cog"></i> Manage Users</h1>
        <a href="add_user.php" class="add-btn">
            <i class="fas fa-user-plus"></i> Add New User
        </a>
    </div>
    
    <div class="search-box">
        <input type="text" placeholder="Search users by name, email, or role..." id="searchInput">
        <button class="search-btn"><i class="fas fa-search"></i></button>
    </div>
    
    <div class="users-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <span class="role-badge role-<?php echo $user['role']; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $user['status']; ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td class="action-buttons">
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="action-btn edit-btn">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="?toggle_status=<?php echo $user['id']; ?>" 
                           class="action-btn status-btn"
                           onclick="return confirm('Change user status?')">
                            <i class="fas fa-sync-alt"></i> Status
                        </a>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?php echo $user['id']; ?>" 
                           class="action-btn delete-btn"
                           onclick="return confirm('Are you sure? This cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('.users-table tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
    
    // Confirm before deletion
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
</script>

<?php
require_once '../includes/footer.php';
?>