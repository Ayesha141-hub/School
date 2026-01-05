<?php
require_once '../includes/config.php';
checkRole('admin');
$pageTitle = "Manage Pages";
require_once '../includes/header.php';

// Handle page update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pageId = intval($_POST['page_id']);
    $pageTitle = sanitize($_POST['page_title']);
    $pageContent = $_POST['page_content']; // Don't sanitize as it contains HTML
    
    $stmt = $pdo->prepare("UPDATE pages SET page_title = ?, page_content = ? WHERE id = ?");
    $stmt->execute([$pageTitle, $pageContent, $pageId]);
    $_SESSION['success'] = "Page updated successfully!";
    header('Location: manage_pages.php');
    exit();
}

// Fetch all pages
$stmt = $pdo->query("SELECT * FROM pages ORDER BY page_name");
$pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .pages-container {
        padding: 20px 0;
    }
    
    .page-header {
        margin-bottom: 30px;
    }
    
    .page-header h1 {
        color: var(--primary-blue);
        font-size: 2rem;
    }
    
    .pages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .page-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-left: 5px solid var(--secondary-blue);
        transition: transform 0.3s ease;
    }
    
    .page-card:hover {
        transform: translateY(-5px);
    }
    
    .page-card h3 {
        color: var(--primary-blue);
        margin-bottom: 15px;
        font-size: 1.5rem;
    }
    
    .page-card p {
        color: #666;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    
    .page-meta {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .edit-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--secondary-blue);
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .edit-btn:hover {
        background: var(--primary-blue);
        transform: translateY(-3px);
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1001;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }
    
    .modal-content {
        background-color: white;
        margin: 50px auto;
        padding: 30px;
        border-radius: 10px;
        width: 90%;
        max-width: 800px;
        max-height: 80vh;
        overflow-y: auto;
    }
    
    .close-btn {
        float: right;
        font-size: 28px;
        cursor: pointer;
        color: #aaa;
    }
    
    .close-btn:hover {
        color: #000;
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
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .form-group textarea {
        min-height: 300px;
        resize: vertical;
    }
    
    .save-btn {
        background: linear-gradient(to right, var(--accent-green), #27ae60);
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s;
    }
    
    .save-btn:hover {
        transform: translateY(-3px);
    }
</style>

<div class="pages-container">
    <div class="page-header">
        <h1><i class="fas fa-file-alt"></i> Manage Pages</h1>
        <p>Edit content of website pages. Click on any page to edit its content.</p>
    </div>
    
    <div class="pages-grid">
        <?php foreach ($pages as $page): ?>
        <div class="page-card">
            <h3><?php echo htmlspecialchars($page['page_title']); ?></h3>
            <div class="page-meta">
                <p><strong>Page Name:</strong> <?php echo htmlspecialchars($page['page_name']); ?></p>
                <p><strong>Last Updated:</strong> <?php echo date('M d, Y H:i', strtotime($page['last_updated'])); ?></p>
            </div>
            <div style="max-height: 150px; overflow: hidden; margin-bottom: 20px;">
                <?php echo substr(strip_tags($page['page_content']), 0, 200); ?>...
            </div>
            <button onclick="openEditModal(<?php echo $page['id']; ?>, '<?php echo addslashes($page['page_title']); ?>', `<?php echo addslashes($page['page_content']); ?>`)" 
                    class="edit-btn">
                <i class="fas fa-edit"></i> Edit Page
            </button>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2><i class="fas fa-edit"></i> Edit Page Content</h2>
        <form id="editForm" method="POST">
            <input type="hidden" id="page_id" name="page_id">
            
            <div class="form-group">
                <label for="page_title">Page Title</label>
                <input type="text" id="page_title" name="page_title" required>
            </div>
            
            <div class="form-group">
                <label for="page_content">Page Content (HTML allowed)</label>
                <textarea id="page_content" name="page_content" required></textarea>
            </div>
            
            <button type="submit" class="save-btn">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, title, content) {
        document.getElementById('page_id').value = id;
        document.getElementById('page_title').value = title;
        document.getElementById('page_content').value = content;
        document.getElementById('editModal').style.display = 'block';
    }
    
    function closeModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    
    // Add toolbar for textarea
    document.getElementById('page_content').addEventListener('focus', function() {
        // Simple toolbar implementation
        if (!this.parentNode.querySelector('.editor-toolbar')) {
            const toolbar = document.createElement('div');
            toolbar.className = 'editor-toolbar';
            toolbar.innerHTML = `
                <button type="button" onclick="formatText('bold')"><b>B</b></button>
                <button type="button" onclick="formatText('italic')"><i>I</i></button>
                <button type="button" onclick="formatText('underline')"><u>U</u></button>
                <button type="button" onclick="formatText('heading')">H1</button>
            `;
            this.parentNode.insertBefore(toolbar, this);
        }
    });
    
    function formatText(command) {
        const textarea = document.getElementById('page_content');
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        
        let formattedText = selectedText;
        switch(command) {
            case 'bold':
                formattedText = `<strong>${selectedText}</strong>`;
                break;
            case 'italic':
                formattedText = `<em>${selectedText}</em>`;
                break;
            case 'underline':
                formattedText = `<u>${selectedText}</u>`;
                break;
            case 'heading':
                formattedText = `<h3>${selectedText}</h3>`;
                break;
        }
        
        textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
        textarea.focus();
    }
</script>

<?php
require_once '../includes/footer.php';
?>