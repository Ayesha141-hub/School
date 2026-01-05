<?php
require_once 'includes/config.php';
$pageTitle = "School Blog";
require_once 'includes/header.php';

// Get blog posts
$stmt = $pdo->query("SELECT bp.*, u.full_name as author_name 
                     FROM blog_posts bp 
                     LEFT JOIN users u ON bp.author_id = u.id 
                     WHERE bp.status = 'published' 
                     ORDER BY bp.created_at DESC 
                     LIMIT 10");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories
$stmt = $pdo->query("SELECT DISTINCT category FROM blog_posts WHERE category IS NOT NULL AND category != ''");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get recent posts for sidebar
$recentStmt = $pdo->query("SELECT id, title, slug, created_at FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 5");
$recentPosts = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle comment submission
if (isset($_POST['submit_comment'])) {
    $post_id = intval($_POST['post_id']);
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $comment = sanitize($_POST['comment']);
    
    if (empty($name) || empty($email) || empty($comment)) {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        $stmt = $pdo->prepare("INSERT INTO blog_comments (post_id, user_id, name, email, comment) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$post_id, $user_id, $name, $email, $comment]);
        
        $_SESSION['success'] = "Comment submitted successfully! It will appear after approval.";
        header("Location: blog.php");
        exit();
    }
}

// Get comments for a specific post
function getPostComments($pdo, $post_id) {
    $stmt = $pdo->prepare("SELECT * FROM blog_comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
    $stmt->execute([$post_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<style>
    .blog-hero {
        background: linear-gradient(135deg, rgba(155, 89, 182, 0.9), rgba(52, 152, 219, 0.9)), url('https://images.unsplash.com/photo-1497636577773-f1231844b336?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .blog-container {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 40px;
        margin-bottom: 50px;
    }
    
    @media (max-width: 768px) {
        .blog-container {
            grid-template-columns: 1fr;
        }
    }
    
    .blog-posts {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }
    
    .blog-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .blog-card:hover {
        transform: translateY(-10px);
    }
    
    .blog-image {
        width: 100%;
        height: 250px;
        background: linear-gradient(135deg, var(--secondary-blue), var(--accent-orange));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
    }
    
    .blog-content {
        padding: 30px;
    }
    
    .blog-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
        color: #666;
        font-size: 0.9rem;
    }
    
    .blog-meta i {
        margin-right: 5px;
        color: var(--secondary-blue);
    }
    
    .blog-title {
        color: var(--primary-blue);
        margin-bottom: 15px;
        font-size: 1.8rem;
    }
    
    .blog-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .blog-title a:hover {
        color: var(--accent-orange);
    }
    
    .blog-excerpt {
        color: #555;
        margin-bottom: 20px;
        line-height: 1.7;
    }
    
    .read-more {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--accent-orange);
        text-decoration: none;
        font-weight: 600;
        transition: gap 0.3s;
    }
    
    .read-more:hover {
        gap: 12px;
    }
    
    .blog-sidebar {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }
    
    .sidebar-widget {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .widget-title {
        color: var(--primary-blue);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid var(--accent-orange);
        font-size: 1.3rem;
    }
    
    .categories-list {
        list-style: none;
    }
    
    .categories-list li {
        margin-bottom: 12px;
    }
    
    .categories-list a {
        color: #555;
        text-decoration: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-radius: 5px;
        transition: all 0.3s;
    }
    
    .categories-list a:hover {
        background: var(--light-bg);
        color: var(--secondary-blue);
        padding-left: 20px;
    }
    
    .recent-posts {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .recent-post {
        display: flex;
        gap: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .recent-post:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    .recent-post-content h4 {
        margin-bottom: 5px;
        font-size: 1rem;
    }
    
    .recent-post-content h4 a {
        color: var(--primary-blue);
        text-decoration: none;
    }
    
    .recent-post-content h4 a:hover {
        color: var(--accent-orange);
    }
    
    .recent-post-date {
        color: #666;
        font-size: 0.85rem;
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box input {
        width: 100%;
        padding: 12px 45px 12px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
    }
    
    .search-box button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--secondary-blue);
        cursor: pointer;
        font-size: 1.2rem;
    }
    
    .comment-section {
        margin-top: 50px;
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .comments-list {
        margin-top: 30px;
    }
    
    .comment-item {
        padding: 20px;
        background: var(--light-bg);
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid var(--secondary-blue);
    }
    
    .comment-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    
    .comment-author {
        font-weight: 600;
        color: var(--primary-blue);
    }
    
    .comment-date {
        color: #666;
        font-size: 0.9rem;
    }
    
    .comment-form {
        margin-top: 40px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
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
    .form-group textarea:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }
    
    .submit-btn {
        background: linear-gradient(to right, var(--secondary-blue), var(--accent-green));
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .pagination {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 50px;
    }
    
    .page-link {
        padding: 10px 18px;
        background: white;
        color: var(--primary-blue);
        text-decoration: none;
        border-radius: 5px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .page-link:hover,
    .page-link.active {
        background: var(--secondary-blue);
        color: white;
    }
</style>

<div class="blog-hero">
    <h1>BrightFuture School Blog</h1>
    <p>Insights, updates, and stories from our school community</p>
</div>

<div class="blog-container">
    <div class="blog-posts">
        <?php if (count($posts) > 0): ?>
            <?php foreach ($posts as $post): 
                $comments = getPostComments($pdo, $post['id']);
            ?>
            <div class="blog-card">
                <div class="blog-image">
                    <?php if ($post['featured_image']): ?>
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <i class="fas fa-newspaper"></i>
                    <?php endif; ?>
                </div>
                
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar"></i> <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                        <span><i class="far fa-user"></i> <?php echo htmlspecialchars($post['author_name']); ?></span>
                        <span><i class="far fa-comments"></i> <?php echo count($comments); ?> Comments</span>
                        <?php if ($post['category']): ?>
                            <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($post['category']); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <h2 class="blog-title">
                        <a href="blog_single.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                    </h2>
                    
                    <div class="blog-excerpt">
                        <?php echo $post['excerpt'] ?: substr(strip_tags($post['content']), 0, 200) . '...'; ?>
                    </div>
                    
                    <a href="blog_single.php?slug=<?php echo $post['slug']; ?>" class="read-more">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <i class="fas fa-newspaper" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                <h3>No Blog Posts Yet</h3>
                <p>Check back soon for updates from our school!</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="blog-sidebar">
        <div class="sidebar-widget search-box">
            <h3 class="widget-title">Search Blog</h3>
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Search posts...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <div class="sidebar-widget">
            <h3 class="widget-title">Categories</h3>
            <ul class="categories-list">
                <?php foreach ($categories as $category): ?>
                    <li>
                        <a href="?category=<?php echo urlencode($category); ?>">
                            <?php echo htmlspecialchars($category); ?>
                            <span><i class="fas fa-chevron-right"></i></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="sidebar-widget">
            <h3 class="widget-title">Recent Posts</h3>
            <div class="recent-posts">
                <?php foreach ($recentPosts as $recent): ?>
                    <div class="recent-post">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--secondary-blue), var(--accent-orange)); border-radius: 5px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="recent-post-content">
                            <h4><a href="blog_single.php?slug=<?php echo $recent['slug']; ?>"><?php echo htmlspecialchars($recent['title']); ?></a></h4>
                            <div class="recent-post-date"><?php echo date('M d, Y', strtotime($recent['created_at'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="sidebar-widget">
            <h3 class="widget-title">Subscribe</h3>
            <p style="margin-bottom: 15px;">Get the latest posts delivered to your inbox.</p>
            <form method="POST" action="">
                <div class="form-group">
                    <input type="email" name="subscribe_email" placeholder="Your email address" required>
                </div>
                <button type="submit" class="submit-btn" style="width: 100%;">Subscribe</button>
            </form>
        </div>
    </div>
</div>

<div class="comment-section">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px;">Leave a Comment</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <input type="hidden" name="post_id" value="<?php echo $posts[0]['id'] ?? ''; ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo $_POST['name'] ?? ''; ?>"
                       placeholder="Enter your name">
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo $_POST['email'] ?? ''; ?>"
                       placeholder="Enter your email">
            </div>
        </div>
        
        <div class="form-group">
            <label for="comment">Comment *</label>
            <textarea id="comment" name="comment" required 
                      placeholder="Write your comment here..."><?php echo $_POST['comment'] ?? ''; ?></textarea>
        </div>
        
        <button type="submit" name="submit_comment" class="submit-btn">
            <i class="fas fa-paper-plane"></i> Post Comment
        </button>
    </form>
</div>

<div class="pagination">
    <a href="#" class="page-link active">1</a>
    <a href="#" class="page-link">2</a>
    <a href="#" class="page-link">3</a>
    <a href="#" class="page-link">4</a>
    <a href="#" class="page-link">Next <i class="fas fa-arrow-right"></i></a>
</div>

<script>
    // Blog search functionality
    const searchForm = document.querySelector('.search-box form');
    const searchInput = searchForm.querySelector('input[name="search"]');
    
    searchForm.addEventListener('submit', function(e) {
        if (!searchInput.value.trim()) {
            e.preventDefault();
            searchInput.focus();
        }
    });
    
    // Comment form validation
    const commentForm = document.querySelector('.comment-section form');
    commentForm.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const comment = document.getElementById('comment').value.trim();
        
        if (!name || !email || !comment) {
            e.preventDefault();
            alert('Please fill all required fields!');
        }
    });
    
    // Load more posts functionality (simplified)
    let currentPage = 1;
    function loadMorePosts() {
        // In a real application, this would make an AJAX request
        console.log('Loading more posts...');
    }
</script>

<?php
require_once 'includes/footer.php';
?>