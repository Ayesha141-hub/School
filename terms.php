<?php
require_once 'includes/config.php';
$pageTitle = "Terms & Conditions";
require_once 'includes/header.php';

$page = getPageContent('terms', $pdo);
?>

<style>
    .terms-hero {
        background: linear-gradient(135deg, rgba(44, 62, 80, 0.9), rgba(155, 89, 182, 0.9)), url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .terms-container {
        max-width: 900px;
        margin: 0 auto;
        padding-bottom: 50px;
    }
    
    .terms-content {
        background: white;
        padding: 50px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .terms-section {
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .terms-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .terms-section h2 {
        color: var(--primary-blue);
        margin-bottom: 20px;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .terms-section h3 {
        color: var(--secondary-blue);
        margin: 25px 0 15px;
        font-size: 1.3rem;
    }
    
    .terms-section p {
        margin-bottom: 15px;
        line-height: 1.8;
        color: #444;
    }
    
    .terms-section ul, 
    .terms-section ol {
        margin: 15px 0 15px 30px;
        color: #444;
    }
    
    .terms-section li {
        margin-bottom: 10px;
        line-height: 1.7;
    }
    
    .highlight-box {
        background: var(--light-bg);
        padding: 25px;
        border-radius: 8px;
        border-left: 5px solid var(--accent-orange);
        margin: 25px 0;
    }
    
    .warning-box {
        background: #fff3cd;
        border-left: 5px solid #ffc107;
        padding: 20px;
        border-radius: 8px;
        margin: 25px 0;
    }
    
    .info-box {
        background: #d1ecf1;
        border-left: 5px solid #17a2b8;
        padding: 20px;
        border-radius: 8px;
        margin: 25px 0;
    }
    
    .toc-navigation {
        background: var(--light-bg);
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 40px;
        position: sticky;
        top: 100px;
        z-index: 100;
    }
    
    .toc-title {
        color: var(--primary-blue);
        margin-bottom: 20px;
        font-size: 1.5rem;
    }
    
    .toc-list {
        list-style: none;
        padding-left: 0;
    }
    
    .toc-list li {
        margin-bottom: 12px;
    }
    
    .toc-list a {
        color: var(--secondary-blue);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-radius: 5px;
        transition: all 0.3s;
    }
    
    .toc-list a:hover {
        background: white;
        color: var(--accent-orange);
        padding-left: 20px;
    }
    
    .last-updated {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-top: 40px;
        border: 2px solid var(--light-bg);
        text-align: center;
    }
    
    .print-btn {
        background: var(--secondary-blue);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 500;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }
    
    .print-btn:hover {
        background: var(--primary-blue);
        transform: translateY(-3px);
    }
    
    @media print {
        header, footer, .toc-navigation, .print-btn {
            display: none;
        }
        
        .terms-content {
            box-shadow: none;
            padding: 0;
        }
    }
</style>

<div class="terms-hero">
    <h1>Terms & Conditions</h1>
    <p>Please read these terms carefully before using our services</p>
</div>

<div class="terms-container">
    <div class="toc-navigation">
        <h3 class="toc-title">Table of Contents</h3>
        <ul class="toc-list">
            <li><a href="#acceptance"><i class="fas fa-check-circle"></i> Acceptance of Terms</a></li>
            <li><a href="#admission"><i class="fas fa-user-plus"></i> Admission Policy</a></li>
            <li><a href="#fees"><i class="fas fa-money-bill-wave"></i> Fee Structure & Payment</a></li>
            <li><a href="#attendance"><i class="fas fa-calendar-check"></i> Attendance Policy</a></li>
            <li><a href="#discipline"><i class="fas fa-gavel"></i> Code of Conduct</a></li>
            <li><a href="#academic"><i class="fas fa-graduation-cap"></i> Academic Policies</a></li>
            <li><a href="#transport"><i class="fas fa-bus"></i> Transport Services</a></li>
            <li><a href="#privacy"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
            <li><a href="#liability"><i class="fas fa-balance-scale"></i> Liability & Disclaimer</a></li>
            <li><a href="#changes"><i class="fas fa-sync-alt"></i> Policy Changes</a></li>
        </ul>
    </div>
    
    <div class="terms-content">
        <?php echo $page['page_content']; ?>
        
        <!-- If no dynamic content, show default terms -->
        <?php if (empty($page['page_content'])): ?>
        
        <div class="terms-section" id="acceptance">
            <h2><i class="fas fa-check-circle"></i> 1. Acceptance of Terms</h2>
            <p>By enrolling your child at BrightFuture School or using our services, you agree to be bound by these Terms & Conditions. These terms constitute a legal agreement between you and BrightFuture School.</p>
            
            <div class="highlight-box">
                <p><strong>Important:</strong> These terms are subject to change without prior notice. It is your responsibility to review them periodically.</p>
            </div>
        </div>
        
        <div class="terms-section" id="admission">
            <h2><i class="fas fa-user-plus"></i> 2. Admission Policy</h2>
            <h3>2.1 Eligibility Criteria</h3>
            <p>Admission is granted based on the following criteria:</p>
            <ul>
                <li>Age eligibility as per the academic year</li>
                <li>Availability of seats in the desired class</li>
                <li>Performance in entrance test (if applicable)</li>
                <li>Submission of all required documents</li>
            </ul>
            
            <h3>2.2 Admission Process</h3>
            <ol>
                <li>Submit completed application form with required documents</li>
                <li>Appear for entrance test/interview (if applicable)</li>
                <li>Receive admission offer letter</li>
                <li>Pay admission fee within specified time</li>
                <li>Complete registration formalities</li>
            </ol>
            
            <div class="warning-box">
                <p><strong>Note:</strong> Admission granted is provisional until all documents are verified and fees are paid in full.</p>
            </div>
        </div>
        
        <div class="terms-section" id="fees">
            <h2><i class="fas fa-money-bill-wave"></i> 3. Fee Structure & Payment</h2>
            
            <h3>3.1 Fee Components</h3>
            <p>The annual fee includes:</p>
            <ul>
                <li>Admission Fee (one-time, non-refundable)</li>
                <li>Tuition Fee</li>
                <li>Development Fee</li>
                <li>Activity Fee</li>
                <li>Examination Fee</li>
            </ul>
            
            <h3>3.2 Payment Schedule</h3>
            <p>Fees can be paid:</p>
            <ul>
                <li>Annually (with 5% discount)</li>
                <li>Half-yearly (with 2% discount)</li>
                <li>Quarterly (no discount)</li>
                <li>Monthly (additional processing fee applies)</li>
            </ul>
            
            <h3>3.3 Late Payment</h3>
            <p>A late fee of 2% per month will be charged for payments delayed beyond the due date.</p>
            
            <div class="highlight-box">
                <p><strong>Refund Policy:</strong> Admission fee is non-refundable. Tuition fee refunds are subject to school's refund policy and are processed within 30 working days.</p>
            </div>
        </div>
        
        <div class="terms-section" id="attendance">
            <h2><i class="fas fa-calendar-check"></i> 4. Attendance Policy</h2>
            
            <h3>4.1 Minimum Attendance</h3>
            <p>Students must maintain at least 75% attendance to be eligible for examinations and promotion to the next class.</p>
            
            <h3>4.2 Leave Application</h3>
            <p>Leave applications must be submitted in advance for planned absences. For medical leave, a doctor's certificate is required.</p>
            
            <h3>4.3 Late Arrival</h3>
            <p>Students arriving after 8:30 AM will be marked late. Three late arrivals count as one absence.</p>
        </div>
        
        <div class="terms-section" id="discipline">
            <h2><i class="fas fa-gavel"></i> 5. Code of Conduct</h2>
            
            <h3>5.1 Student Behavior</h3>
            <p>Students are expected to:</p>
            <ul>
                <li>Respect teachers, staff, and fellow students</li>
                <li>Maintain discipline in classrooms and school premises</li>
                <li>Wear proper school uniform</li>
                <li>Follow school rules and regulations</li>
            </ul>
            
            <h3>5.2 Prohibited Activities</h3>
            <p>The following are strictly prohibited:</p>
            <ul>
                <li>Bullying or harassment of any kind</li>
                <li>Possession of mobile phones during school hours</li>
                <li>Damage to school property</li>
                <li>Use of inappropriate language</li>
                <li>Unauthorized absence from school</li>
            </ul>
            
            <div class="warning-box">
                <p><strong>Disciplinary Action:</strong> Violation of code of conduct may result in warning, suspension, or expulsion depending on severity.</p>
            </div>
        </div>
        
        <div class="terms-section" id="academic">
            <h2><i class="fas fa-graduation-cap"></i> 6. Academic Policies</h2>
            
            <h3>6.1 Assessment & Examinations</h3>
            <p>Students are assessed through:</p>
            <ul>
                <li>Weekly tests</li>
                <li>Term examinations (twice a year)</li>
                <li>Practical assessments</li>
                <li>Project work</li>
            </ul>
            
            <h3>6.2 Promotion Criteria</h3>
            <p>Promotion to next class requires:</p>
            <ul>
                <li>Minimum 40% marks in all subjects</li>
                <li>75% attendance</li>
                <li>Clearance of all dues</li>
            </ul>
            
            <h3>6.3 Re-examination</h3>
            <p>Students failing in up to two subjects may appear for re-examination by paying re-examination fee.</p>
        </div>
        
        <div class="terms-section" id="transport">
            <h2><i class="fas fa-bus"></i> 7. Transport Services</h2>
            
            <h3>7.1 Bus Rules</h3>
            <ul>
                <li>Students must arrive at bus stop 5 minutes before scheduled time</li>
                <li>Follow bus attendant's instructions</li>
                <li>Remain seated while bus is moving</li>
                <li>No eating or drinking in the bus</li>
            </ul>
            
            <h3>7.2 Safety Measures</h3>
            <p>Our buses are equipped with:</p>
            <ul>
                <li>GPS tracking system</li>
                <li>CCTV cameras</li>
                <li>First aid kit</li>
                <li>Female attendant (in girls' buses)</li>
            </ul>
            
            <h3>7.3 Route Changes</h3>
            <p>Transport routes and timings are subject to change based on operational requirements.</p>
        </div>
        
        <div class="terms-section" id="privacy">
            <h2><i class="fas fa-shield-alt"></i> 8. Privacy Policy</h2>
            
            <h3>8.1 Information Collection</h3>
            <p>We collect information for:</p>
            <ul>
                <li>Admission processing</li>
                <li>Academic records maintenance</li>
                <li>Communication with parents</li>
                <li>Emergency contact purposes</li>
            </ul>
            
            <h3>8.2 Data Protection</h3>
            <p>We implement appropriate security measures to protect student and parent data from unauthorized access.</p>
            
            <h3>8.3 Photographs & Media</h3>
            <p>The school may use photographs/videos of students for promotional purposes unless parents specifically object in writing.</p>
        </div>
        
        <div class="terms-section" id="liability">
            <h2><i class="fas fa-balance-scale"></i> 9. Liability & Disclaimer</h2>
            
            <h3>9.1 School Liability</h3>
            <p>The school is not responsible for:</p>
            <ul>
                <li>Loss or damage to personal belongings</li>
                <li>Accidents during sports or physical activities</li>
                <li>Acts of nature or force majeure</li>
            </ul>
            
            <h3>9.2 Parental Responsibility</h3>
            <p>Parents are responsible for:</p>
            <ul>
                <li>Student's punctuality and regular attendance</li>
                <li>Completion of homework and assignments</li>
                <li>Student's behavior outside school premises</li>
                <li>Timely payment of fees</li>
            </ul>
            
            <div class="info-box">
                <p><strong>Medical Emergency:</strong> In case of medical emergency, the school will provide first aid and contact parents. If parents cannot be reached, the school may take the student to the nearest hospital.</p>
            </div>
        </div>
        
        <div class="terms-section" id="changes">
            <h2><i class="fas fa-sync-alt"></i> 10. Policy Changes</h2>
            
            <p>BrightFuture School reserves the right to:</p>
            <ul>
                <li>Modify these terms & conditions at any time</li>
                <li>Change fee structure with prior notice</li>
                <li>Update school policies as required</li>
                <li>Modify academic calendar if necessary</li>
            </ul>
            
            <p>Parents will be notified of significant changes through official communication channels.</p>
            
            <div class="highlight-box">
                <p><strong>Governing Law:</strong> These terms are governed by the laws of the state/country where the school is located. Any disputes shall be subject to the jurisdiction of local courts.</p>
            </div>
        </div>
        
        <?php endif; ?>
        
        <div class="last-updated">
            <p><strong>Last Updated:</strong> <?php echo $page['last_updated'] ? date('F d, Y', strtotime($page['last_updated'])) : date('F d, Y'); ?></p>
            <p>For any questions regarding these terms, please contact the school administration.</p>
            
            <button class="print-btn" onclick="window.print()">
                <i class="fas fa-print"></i> Print Terms
            </button>
            
            <button class="print-btn" onclick="downloadPDF()" style="background: var(--accent-green);">
                <i class="fas fa-download"></i> Download PDF
            </button>
        </div>
    </div>
</div>

<script>
    // Smooth scrolling for table of contents links
    document.querySelectorAll('.toc-list a').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Highlight current section in TOC while scrolling
    const sections = document.querySelectorAll('.terms-section');
    const tocLinks = document.querySelectorAll('.toc-list a');
    
    window.addEventListener('scroll', function() {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            
            if (scrollY >= (sectionTop - 150)) {
                current = section.getAttribute('id');
            }
        });
        
        tocLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').substring(1) === current) {
                link.classList.add('active');
                link.style.background = 'white';
                link.style.color = 'var(--accent-orange)';
                link.style.paddingLeft = '20px';
            } else {
                link.style.background = '';
                link.style.color = '';
                link.style.paddingLeft = '';
            }
        });
    });
    
    // Print/Download functions
    function downloadPDF() {
        alert('In a real implementation, this would generate and download a PDF version of the terms.');
        // In a real app, you would:
        // 1. Generate PDF using a library like jsPDF
        // 2. Or make an API call to generate PDF on server
        // 3. Download the generated PDF
    }
    
    // Add active class to first TOC link
    if (tocLinks.length > 0) {
        tocLinks[0].classList.add('active');
    }
</script>

<?php
require_once 'includes/footer.php';
?>