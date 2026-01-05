<?php
require_once 'includes/config.php';
$pageTitle = "Home";
require_once 'includes/header.php';

// Get homepage content from database
$page = getPageContent('home', $pdo);
?>

<style>
    .hero {
        background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(52, 152, 219, 0.8)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
        animation: fadeInUp 1s ease;
    }
    
    .hero p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto 30px;
        animation: fadeInUp 1.3s ease;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin: 50px 0;
    }
    
    .feature-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .feature-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        color: var(--secondary-blue);
    }
    
    .feature-card h3 {
        color: var(--primary-blue);
        margin-bottom: 15px;
    }
    
    .announcements {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin-top: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .announcement-item {
        padding: 15px;
        border-left: 4px solid var(--accent-orange);
        margin-bottom: 15px;
        background: var(--light-bg);
    }
    
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }
    
    .stat-card {
        background: linear-gradient(135deg, var(--secondary-blue), var(--accent-green));
        color: white;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
    }
    
    .stat-card h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
</style>

<div class="hero">
    <h1>Welcome to BrightFuture School</h1>
    <p>Where young minds are nurtured to become tomorrow's leaders. Excellence in education since 2000.</p>
    <a href="admission.php" class="btn btn-orange">Apply for Admission</a>
</div>

<div class="quick-stats">
    <div class="stat-card">
        <h3>1500+</h3>
        <p>Students</p>
    </div>
    <div class="stat-card">
        <h3>100+</h3>
        <p>Qualified Teachers</p>
    </div>
    <div class="stat-card">
        <h3>25+</h3>
        <p>Years Experience</p>
    </div>
    <div class="stat-card">
        <h3>98%</h3>
        <p>Pass Rate</p>
    </div>
</div>

<div class="features">
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h3>Quality Education</h3>
        <p>Best-in-class curriculum with modern teaching methods</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-users"></i>
        </div>
        <h3>Experienced Faculty</h3>
        <p>Highly qualified and dedicated teaching staff</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-futbol"></i>
        </div>
        <h3>Sports Facilities</h3>
        <p>State-of-the-art sports infrastructure</p>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Safe Environment</h3>
        <p>24/7 security and CCTV surveillance</p>
    </div>
</div>

<div class="announcements">
    <h2 style="color: var(--primary-blue); margin-bottom: 20px; border-bottom: 3px solid var(--accent-orange); padding-bottom: 10px;">
        <i class="fas fa-bullhorn"></i> Latest Announcements
    </h2>
    
    <div class="announcement-item">
        <h4>Annual Sports Day 2024</h4>
        <p>Sports day will be held on December 15, 2024. All parents are invited.</p>
        <small><i class="far fa-calendar"></i> December 15, 2024</small>
    </div>
    
    <div class="announcement-item">
        <h4>Parent-Teacher Meeting</h4>
        <p>PTM scheduled for December 20, 2024 from 10:00 AM to 2:00 PM.</p>
        <small><i class="far fa-calendar"></i> December 20, 2024</small>
    </div>
    
    <div class="announcement-item">
        <h4>Winter Vacation</h4>
        <p>School will remain closed for winter vacation from December 25, 2024 to January 5, 2025.</p>
        <small><i class="far fa-calendar"></i> December 25, 2024 - January 5, 2025</small>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>