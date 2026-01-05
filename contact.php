<?php
require_once 'includes/config.php';
$pageTitle = "Contact Us";
require_once 'includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        try {
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            
            // Send email notification (configure for your server)
            $to = "info@brightfuture.edu";
            $email_subject = "New Contact Form Submission: $subject";
            $email_body = "Name: $name\n";
            $email_body .= "Email: $email\n";
            $email_body .= "Phone: $phone\n";
            $email_body .= "Subject: $subject\n";
            $email_body .= "Message:\n$message\n";
            
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            
            // Uncomment to actually send email (configure SMTP first)
            // mail($to, $email_subject, $email_body, $headers);
            
            $success = "Thank you for contacting us! We'll get back to you soon.";
            
            // Clear form
            $_POST = array();
            
        } catch(Exception $e) {
            $error = "Something went wrong. Please try again later.";
        }
    }
}

$page = getPageContent('contact', $pdo);
?>

<style>
    .contact-hero {
        background: linear-gradient(135deg, rgba(231, 126, 34, 0.9), rgba(52, 152, 219, 0.9)), url('https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .contact-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        margin-bottom: 50px;
    }
    
    .contact-form {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .contact-info {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
        transition: border-color 0.3s;
    }
    
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }
    
    .required::after {
        content: " *";
        color: #e74c3c;
    }
    
    .submit-btn {
        background: linear-gradient(to right, var(--accent-orange), #e67e22);
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        width: 100%;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .contact-info h3 {
        color: var(--primary-blue);
        margin-bottom: 30px;
        font-size: 1.8rem;
    }
    
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        background: var(--light-bg);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-orange);
        font-size: 1.5rem;
    }
    
    .info-content h4 {
        color: var(--primary-blue);
        margin-bottom: 5px;
    }
    
    .map-container {
        margin-top: 50px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .map-container iframe {
        width: 100%;
        height: 400px;
        border: none;
    }
    
    .contact-methods {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }
    
    .method-card {
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .method-card:hover {
        transform: translateY(-10px);
    }
    
    .method-card i {
        font-size: 2.5rem;
        color: var(--secondary-blue);
        margin-bottom: 20px;
    }
    
    .working-hours {
        background: var(--light-bg);
        padding: 25px;
        border-radius: 10px;
        margin-top: 30px;
    }
    
    .hour-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #ddd;
    }
    
    .hour-item:last-child {
        border-bottom: none;
    }
</style>

<div class="contact-hero">
    <h1>Get in Touch With Us</h1>
    <p>We're here to help and answer any questions you might have</p>
</div>

<div class="contact-container">
    <div class="contact-form">
        <h2 style="color: var(--primary-blue); margin-bottom: 30px;">Send Us a Message</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name" class="required">Full Name</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo $_POST['name'] ?? ''; ?>"
                       placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email" class="required">Email Address</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo $_POST['email'] ?? ''; ?>"
                       placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo $_POST['phone'] ?? ''; ?>"
                       placeholder="Enter your phone number">
            </div>
            
            <div class="form-group">
                <label for="subject" class="required">Subject</label>
                <select id="subject" name="subject" required>
                    <option value="">Select a subject</option>
                    <option value="Admission Inquiry" <?php echo ($_POST['subject'] ?? '') == 'Admission Inquiry' ? 'selected' : ''; ?>>Admission Inquiry</option>
                    <option value="General Inquiry" <?php echo ($_POST['subject'] ?? '') == 'General Inquiry' ? 'selected' : ''; ?>>General Inquiry</option>
                    <option value="Academic Support" <?php echo ($_POST['subject'] ?? '') == 'Academic Support' ? 'selected' : ''; ?>>Academic Support</option>
                    <option value="Feedback" <?php echo ($_POST['subject'] ?? '') == 'Feedback' ? 'selected' : ''; ?>>Feedback</option>
                    <option value="Other" <?php echo ($_POST['subject'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="message" class="required">Message</label>
                <textarea id="message" name="message" required 
                          placeholder="Type your message here..."><?php echo $_POST['message'] ?? ''; ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
        </form>
    </div>
    
    <div class="contact-info">
        <h3>Contact Information</h3>
        
        <div class="info-item">
            <div class="info-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-content">
                <h4>Our Address</h4>
                <p>123 Education Street<br>Bright City, BC 12345<br>Country</p>
            </div>
        </div>
        
        <div class="info-item">
            <div class="info-icon">
                <i class="fas fa-phone"></i>
            </div>
            <div class="info-content">
                <h4>Phone Numbers</h4>
                <p>Main Office: (123) 456-7890<br>Admissions: (123) 456-7891<br>Fax: (123) 456-7892</p>
            </div>
        </div>
        
        <div class="info-item">
            <div class="info-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="info-content">
                <h4>Email Addresses</h4>
                <p>General: info@brightfuture.edu<br>Admissions: admissions@brightfuture.edu<br>Support: support@brightfuture.edu</p>
            </div>
        </div>
        
        <div class="working-hours">
            <h4 style="color: var(--primary-blue); margin-bottom: 20px;">Working Hours</h4>
            <div class="hour-item">
                <span>Monday - Friday</span>
                <span>8:00 AM - 4:00 PM</span>
            </div>
            <div class="hour-item">
                <span>Saturday</span>
                <span>9:00 AM - 1:00 PM</span>
            </div>
            <div class="hour-item">
                <span>Sunday</span>
                <span>Closed</span>
            </div>
        </div>
    </div>
</div>

<div class="contact-methods">
    <div class="method-card">
        <i class="fas fa-phone-volume"></i>
        <h4>Call Us</h4>
        <p>Speak directly with our staff during working hours</p>
        <a href="tel:+1234567890" style="color: var(--secondary-blue); text-decoration: none; font-weight: 600;">(123) 456-7890</a>
    </div>
    
    <div class="method-card">
        <i class="fas fa-envelope-open-text"></i>
        <h4>Email Us</h4>
        <p>Send us an email anytime, we reply within 24 hours</p>
        <a href="mailto:info@brightfuture.edu" style="color: var(--secondary-blue); text-decoration: none; font-weight: 600;">info@brightfuture.edu</a>
    </div>
    
    <div class="method-card">
        <i class="fas fa-comments"></i>
        <h4>Live Chat</h4>
        <p>Chat with our support team during business hours</p>
        <button class="btn btn-orange" style="margin-top: 10px;">Start Chat</button>
    </div>
    
    <div class="method-card">
        <i class="fas fa-calendar-check"></i>
        <h4>Visit Campus</h4>
        <p>Schedule a campus tour to see our facilities</p>
        <a href="admission.php#tour" class="btn btn-green" style="margin-top: 10px;">Book Tour</a>
    </div>
</div>

<div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316e6231b5%3A0x7c3b3e5b6c8c8f8f!2s123%20Education%20St%2C%20New%20York%2C%20NY%2010001!5e0!3m2!1sen!2sus!4v1627983456789!5m2!1sen!2sus" 
            allowfullscreen="" loading="lazy"></iframe>
</div>

<div style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white; padding: 40px; border-radius: 10px; margin-top: 50px; text-align: center;">
    <h2>Emergency Contact</h2>
    <p style="margin: 20px 0; font-size: 1.2rem;">For emergencies during school hours, call our emergency line</p>
    <div style="background: #e74c3c; display: inline-block; padding: 15px 30px; border-radius: 50px; font-size: 1.5rem; font-weight: 600;">
        <i class="fas fa-phone-alt"></i> (123) 911-0000
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>