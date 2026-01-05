<?php
require_once 'includes/config.php';
$pageTitle = "FAQs";
require_once 'includes/header.php';

// Get all FAQs
$stmt = $pdo->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY sort_order, category");
$faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group FAQs by category
$faqsByCategory = [];
foreach ($faqs as $faq) {
    $category = $faq['category'] ?: 'General';
    if (!isset($faqsByCategory[$category])) {
        $faqsByCategory[$category] = [];
    }
    $faqsByCategory[$category][] = $faq;
}
?>

<style>
    .faq-hero {
        background: linear-gradient(135deg, rgba(39, 174, 96, 0.9), rgba(52, 152, 219, 0.9)), url('https://images.unsplash.com/photo-1542744094-3a31f272c490?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .faq-container {
        max-width: 900px;
        margin: 0 auto;
        padding-bottom: 50px;
    }
    
    .faq-categories {
        display: flex;
        gap: 15px;
        margin-bottom: 40px;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .category-btn {
        padding: 12px 25px;
        background: white;
        border: 2px solid var(--secondary-blue);
        color: var(--secondary-blue);
        border-radius: 30px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .category-btn:hover,
    .category-btn.active {
        background: var(--secondary-blue);
        color: white;
    }
    
    .faq-section {
        margin-bottom: 50px;
    }
    
    .section-title {
        color: var(--primary-blue);
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 3px solid var(--accent-orange);
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .faq-item {
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
        background: white;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    
    .faq-item:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .faq-question {
        padding: 25px;
        background: var(--light-bg);
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--primary-blue);
        font-size: 1.1rem;
    }
    
    .faq-question i {
        transition: transform 0.3s;
    }
    
    .faq-answer {
        padding: 0 25px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .faq-item.active .faq-answer {
        padding: 25px;
        max-height: 1000px;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    .ask-question {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin-top: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
    }
    
    .ask-question h2 {
        color: var(--primary-blue);
        margin-bottom: 20px;
    }
    
    .contact-links {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 40px;
    }
    
    .contact-card {
        padding: 25px;
        background: var(--light-bg);
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s;
    }
    
    .contact-card:hover {
        transform: translateY(-5px);
    }
    
    .contact-card i {
        font-size: 2.5rem;
        color: var(--secondary-blue);
        margin-bottom: 15px;
    }
    
    .search-faq {
        margin: 40px 0;
        position: relative;
    }
    
    .search-faq input {
        width: 100%;
        padding: 15px 50px 15px 20px;
        border: 2px solid #ddd;
        border-radius: 50px;
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    
    .search-faq button {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--secondary-blue);
        font-size: 1.2rem;
        cursor: pointer;
    }
    
    .no-results {
        text-align: center;
        padding: 40px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .popular-questions {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        color: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
    }
    
    .popular-list {
        margin-top: 30px;
    }
    
    .popular-item {
        padding: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .popular-item:hover {
        background: rgba(255,255,255,0.1);
    }
    
    .popular-item:last-child {
        border-bottom: none;
    }
</style>

<div class="faq-hero">
    <h1>Frequently Asked Questions</h1>
    <p>Find quick answers to common questions about our school</p>
</div>

<div class="faq-container">
    <div class="search-faq">
        <input type="text" id="faqSearch" placeholder="Search for questions...">
        <button type="button"><i class="fas fa-search"></i></button>
    </div>
    
    <div class="faq-categories">
        <button class="category-btn active" data-category="all">All Questions</button>
        <?php foreach (array_keys($faqsByCategory) as $category): ?>
            <button class="category-btn" data-category="<?php echo htmlspecialchars($category); ?>">
                <?php echo htmlspecialchars($category); ?>
            </button>
        <?php endforeach; ?>
    </div>
    
    <div class="popular-questions">
        <h2 style="text-align: center; margin-bottom: 30px;">Most Popular Questions</h2>
        <div class="popular-list">
            <?php 
            $popularFaqs = array_slice($faqs, 0, 5);
            foreach ($popularFaqs as $index => $faq): 
            ?>
                <div class="popular-item" onclick="scrollToFaq(<?php echo $faq['id']; ?>)">
                    <strong><?php echo ($index + 1) . '. ' . htmlspecialchars($faq['question']); ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php if (count($faqs) > 0): ?>
        <?php foreach ($faqsByCategory as $category => $categoryFaqs): ?>
            <div class="faq-section" data-category="<?php echo htmlspecialchars($category); ?>">
                <h2 class="section-title">
                    <i class="fas fa-folder"></i> <?php echo htmlspecialchars($category); ?>
                </h2>
                
                <?php foreach ($categoryFaqs as $faq): ?>
                    <div class="faq-item" id="faq-<?php echo $faq['id']; ?>">
                        <div class="faq-question">
                            <?php echo htmlspecialchars($faq['question']); ?>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-results">
            <i class="fas fa-question-circle" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3>No FAQs Available</h3>
            <p>Check back soon for frequently asked questions.</p>
        </div>
    <?php endif; ?>
    
    <div class="ask-question">
        <h2>Still Have Questions?</h2>
        <p>Can't find what you're looking for? Contact us directly and we'll be happy to help!</p>
        
        <div class="contact-links">
            <div class="contact-card">
                <i class="fas fa-phone-alt"></i>
                <h4>Call Us</h4>
                <p>(123) 456-7890</p>
                <a href="tel:+1234567890" class="btn btn-primary" style="margin-top: 15px;">Call Now</a>
            </div>
            
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h4>Email Us</h4>
                <p>info@brightfuture.edu</p>
                <a href="contact.php" class="btn btn-orange" style="margin-top: 15px;">Send Email</a>
            </div>
            
            <div class="contact-card">
                <i class="fas fa-comments"></i>
                <h4>Live Chat</h4>
                <p>Chat with our support team</p>
                <button class="btn btn-green" style="margin-top: 15px;">Start Chat</button>
            </div>
        </div>
    </div>
</div>

<script>
    // FAQ Toggle functionality
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const icon = this.querySelector('i');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-item.active').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });
            
            // Toggle current FAQ
            faqItem.classList.toggle('active');
            
            // Update icon
            if (faqItem.classList.contains('active')) {
                icon.className = 'fas fa-chevron-up';
            } else {
                icon.className = 'fas fa-chevron-down';
            }
        });
    });
    
    // Category filtering
    const categoryButtons = document.querySelectorAll('.category-btn');
    const faqSections = document.querySelectorAll('.faq-section');
    
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active button
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Show/hide sections
            faqSections.forEach(section => {
                if (category === 'all' || section.dataset.category === category) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('faqSearch');
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
            
            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                item.style.display = 'block';
                
                // Expand if it contains search term
                if (searchTerm && !item.classList.contains('active')) {
                    item.classList.add('active');
                    item.querySelector('.faq-question i').className = 'fas fa-chevron-up';
                }
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show/hide sections based on visible items
        faqSections.forEach(section => {
            const visibleItems = section.querySelectorAll('.faq-item[style="display: block"]');
            if (visibleItems.length > 0) {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        });
    });
    
    // Scroll to specific FAQ
    function scrollToFaq(faqId) {
        const faqElement = document.getElementById('faq-' + faqId);
        if (faqElement) {
            faqElement.scrollIntoView({ behavior: 'smooth' });
            faqElement.classList.add('active');
            faqElement.querySelector('.faq-question i').className = 'fas fa-chevron-up';
        }
    }
    
    // Open first FAQ by default
    if (faqQuestions.length > 0) {
        faqQuestions[0].click();
    }
</script>

<?php
require_once 'includes/footer.php';
?>