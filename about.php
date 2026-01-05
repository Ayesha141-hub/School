<?php
require_once 'includes/config.php';
$pageTitle = "About Us";
require_once 'includes/header.php';

// Get about page content from database
$page = getPageContent('about', $pdo);
?>

<style>
    .page-hero {
        background: linear-gradient(135deg, rgba(44, 62, 80, 0.9), rgba(52, 152, 219, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .page-hero h1 {
        font-size: 3rem;
        margin-bottom: 20px;
        animation: fadeInUp 1s ease;
    }
    
    .about-content {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 40px;
    }
    
    .mission-vision {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }
    
    .mission-card, .vision-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .mission-card:hover, .vision-card:hover {
        transform: translateY(-10px);
    }
    
    .mission-card {
        border-top: 5px solid var(--accent-green);
    }
    
    .vision-card {
        border-top: 5px solid var(--accent-orange);
    }
    
    .mission-card i, .vision-card i {
        font-size: 3rem;
        margin-bottom: 20px;
    }
    
    .mission-card i {
        color: var(--accent-green);
    }
    
    .vision-card i {
        color: var(--accent-orange);
    }
    
    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        margin: 50px 0;
    }
    
    .stat-item {
        text-align: center;
        padding: 30px;
        background: linear-gradient(135deg, var(--secondary-blue), var(--accent-green));
        color: white;
        border-radius: 10px;
    }
    
    .stat-item h3 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    
    .team-section {
        margin: 60px 0;
    }
    
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .team-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .team-img {
        width: 120px;
        height: 120px;
        margin: 0 auto 20px;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid var(--secondary-blue);
    }
    
    .team-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .team-card h4 {
        color: var(--primary-blue);
        margin-bottom: 10px;
    }
    
    .team-card p {
        color: #666;
        margin-bottom: 15px;
    }
    
    .facilities {
        margin: 60px 0;
    }
    
    .facilities-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .facility-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-top: 5px solid var(--accent-orange);
    }
    
    .facility-card i {
        font-size: 2.5rem;
        color: var(--accent-orange);
        margin-bottom: 20px;
    }
    
    .timeline {
        margin: 60px 0;
        position: relative;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 5%;
        transform: translateX(-50%);
        width: 3px;
        height: 95%;
        background: var(--secondary-blue);
    }
    
    .timeline-item {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin: 30px 0;
        position: relative;
        width: 45%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .timeline-item:nth-child(odd) {
        margin-left: 0;
        margin-right: auto;
    }
    
    .timeline-item:nth-child(even) {
        margin-left: auto;
        margin-right: 0;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        background: var(--accent-orange);
        border-radius: 50%;
        top: 30px;
    }
    
    .timeline-item:nth-child(odd)::before {
        right: -50px;
    }
    
    .timeline-item:nth-child(even)::before {
        left: -50px;
    }
    
    .timeline-year {
        color: var(--accent-orange);
        font-weight: 600;
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
</style>

<div class="page-hero">
    <h1>About BrightFuture School</h1>
    <p>Shaping futures since 2000 with excellence in education</p>
</div>

<div class="about-content">
    <?php echo $page['page_content']; ?>
</div>

<div class="mission-vision">
    <div class="mission-card">
        <i class="fas fa-bullseye"></i>
        <h3>Our Mission</h3>
        <p>To provide a nurturing environment that fosters intellectual growth, character development, and lifelong learning for every student.</p>
    </div>
    
    <div class="vision-card">
        <i class="fas fa-eye"></i>
        <h3>Our Vision</h3>
        <p>To be the premier educational institution that empowers students to become responsible global citizens and leaders of tomorrow.</p>
    </div>
</div>

<div class="stats-section">
    <div class="stat-item">
        <h3>25+</h3>
        <p>Years of Excellence</p>
    </div>
    <div class="stat-item">
        <h3>1500+</h3>
        <p>Happy Students</p>
    </div>
    <div class="stat-item">
        <h3>100+</h3>
        <p>Expert Faculty</p>
    </div>
    <div class="stat-item">
        <h3>98%</h3>
        <p>Pass Rate</p>
    </div>
</div>

<div class="facilities">
    <h2 style="color: var(--primary-blue); text-align: center; margin-bottom: 30px; font-size: 2rem;">Our Facilities</h2>
    <div class="facilities-grid">
        <div class="facility-card">
            <i class="fas fa-flask"></i>
            <h4>Science Labs</h4>
            <p>Well-equipped laboratories for Physics, Chemistry, and Biology</p>
        </div>
        
        <div class="facility-card">
            <i class="fas fa-laptop-code"></i>
            <h4>Computer Lab</h4>
            <p>Modern computer lab with high-speed internet</p>
        </div>
        
        <div class="facility-card">
            <i class="fas fa-book"></i>
            <h4>Library</h4>
            <p>Extensive collection of books and digital resources</p>
        </div>
        
        <div class="facility-card">
            <i class="fas fa-futbol"></i>
            <h4>Sports Complex</h4>
            <p>Basketball, football, cricket, and indoor sports facilities</p>
        </div>
    </div>
</div>

<div class="team-section">
    <h2 style="color: var(--primary-blue); text-align: center; margin-bottom: 30px; font-size: 2rem;">Our Leadership Team</h2>
    <div class="team-grid">
        <div class="team-card">
            <div class="team-img">
                <i class="fas fa-user-tie" style="font-size: 5rem; color: var(--secondary-blue); line-height: 120px;"></i>
            </div>
            <h4>Dr. Sarah Johnson</h4>
            <p>Principal</p>
            <p>PhD in Education, 20+ years experience</p>
        </div>
        
        <div class="team-card">
            <div class="team-img">
                <i class="fas fa-user-tie" style="font-size: 5rem; color: var(--secondary-blue); line-height: 120px;"></i>
            </div>
            <h4>Mr. David Smith</h4>
            <p>Vice Principal</p>
            <p>MA in Educational Leadership</p>
        </div>
        
        <div class="team-card">
            <div class="team-img">
                <i class="fas fa-user-tie" style="font-size: 5rem; color: var(--secondary-blue); line-height: 120px;"></i>
            </div>
            <h4>Mrs. Emily Brown</h4>
            <p>Academic Coordinator</p>
            <p>M.Ed, 15+ years teaching experience</p>
        </div>
    </div>
</div>

<div class="timeline">
    <h2 style="color: var(--primary-blue); text-align: center; margin-bottom: 50px; font-size: 2rem;">Our Journey</h2>
    
    <div class="timeline-item">
        <div class="timeline-year">2000</div>
        <h4>School Founded</h4>
        <p>BrightFuture School was established with 50 students and 5 teachers</p>
    </div>
    
    <div class="timeline-item">
        <div class="timeline-year">2005</div>
        <h4>First Batch Graduated</h4>
        <p>Our first batch of 100 students graduated with 95% pass rate</p>
    </div>
    
    <div class="timeline-item">
        <div class="timeline-year">2010</div>
        <h4>New Campus Built</h4>
        <p>Expanded to new 5-acre campus with modern facilities</p>
    </div>
    
    <div class="timeline-item">
        <div class="timeline-year">2020</div>
        <h4>Digital Transformation</h4>
        <p>Implemented online learning platform and smart classrooms</p>
    </div>
    
    <div class="timeline-item">
        <div class="timeline-year">2024</div>
        <h4>Excellence Award</h4>
        <p>Received "Best School of the Year" award</p>
    </div>
</div>

<div style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white; padding: 40px; border-radius: 10px; text-align: center; margin-top: 50px;">
    <h2>Join Our Community</h2>
    <p style="margin: 20px 0; font-size: 1.2rem;">Be part of a school that values excellence, character, and innovation</p>
    <a href="admission.php" class="btn btn-orange" style="font-size: 1.1rem; padding: 15px 30px;">
        <i class="fas fa-user-plus"></i> Apply for Admission
    </a>
</div>

<?php
require_once 'includes/footer.php';
?>