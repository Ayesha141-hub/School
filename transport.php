<?php
require_once 'includes/config.php';
$pageTitle = "School Transport";
require_once 'includes/header.php';

$page = getPageContent('transport', $pdo);
?>

<style>
    .transport-hero {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(231, 126, 34, 0.9)), url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 40px;
    }
    
    .features-grid {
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
        border-top: 5px solid var(--secondary-blue);
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .feature-card i {
        font-size: 3rem;
        color: var(--secondary-blue);
        margin-bottom: 20px;
    }
    
    .routes-section {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .routes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .route-card {
        background: var(--light-bg);
        padding: 25px;
        border-radius: 10px;
        border-left: 5px solid var(--accent-orange);
    }
    
    .route-card h4 {
        color: var(--primary-blue);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .route-stops {
        margin-top: 15px;
    }
    
    .stop-item {
        padding: 8px;
        border-bottom: 1px dashed #ddd;
        display: flex;
        justify-content: space-between;
    }
    
    .stop-item:last-child {
        border-bottom: none;
    }
    
    .fee-structure {
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        color: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
    }
    
    .fee-table {
        background: white;
        color: #333;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }
    
    .fee-table table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .fee-table th {
        background: var(--accent-green);
        color: white;
        padding: 15px;
        text-align: left;
    }
    
    .fee-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .safety-features {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .safety-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .safety-item {
        text-align: center;
        padding: 25px;
        background: var(--light-bg);
        border-radius: 8px;
        border: 2px solid transparent;
        transition: all 0.3s;
    }
    
    .safety-item:hover {
        border-color: var(--accent-green);
        transform: translateY(-5px);
    }
    
    .safety-item i {
        font-size: 2.5rem;
        color: var(--accent-green);
        margin-bottom: 15px;
    }
    
    .registration-form {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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
    .form-group select:focus {
        border-color: var(--secondary-blue);
        outline: none;
    }
    
    .required::after {
        content: " *";
        color: #e74c3c;
    }
    
    .submit-btn {
        background: linear-gradient(to right, var(--accent-orange), #e67e22);
        color: white;
        padding: 15px 50px;
        border: none;
        border-radius: 5px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .bus-fleet {
        background: white;
        padding: 40px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .bus-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .bus-card {
        background: var(--light-bg);
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .bus-card:hover {
        transform: translateY(-10px);
    }
    
    .bus-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    
    .timings-table {
        background: white;
        padding: 30px;
        border-radius: 10px;
        margin: 50px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .timings-table table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .timings-table th {
        background: var(--secondary-blue);
        color: white;
        padding: 15px;
        text-align: left;
    }
    
    .timings-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .route-map {
        margin: 50px 0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .route-map iframe {
        width: 100%;
        height: 400px;
        border: none;
    }
</style>

<div class="transport-hero">
    <h1>Safe & Reliable School Transport</h1>
    <p>Ensuring safe commute for your children with modern facilities</p>
</div>

<div class="about-content">
    <?php echo $page['page_content']; ?>
</div>

<div class="features-grid">
    <div class="feature-card">
        <i class="fas fa-shield-alt"></i>
        <h3>GPS Tracking</h3>
        <p>Real-time GPS tracking of all buses with live location</p>
    </div>
    
    <div class="feature-card">
        <i class="fas fa-user-shield"></i>
        <h3>Trained Staff</h3>
        <p>Experienced drivers and trained attendants in each bus</p>
    </div>
    
    <div class="feature-card">
        <i class="fas fa-cctv"></i>
        <h3>CCTV Cameras</h3>
        <p>24/7 CCTV surveillance in all buses for safety</p>
    </div>
    
    <div class="feature-card">
        <i class="fas fa-first-aid"></i>
        <h3>First Aid Kit</h3>
        <p>First aid kits and emergency equipment available</p>
    </div>
</div>

<div class="bus-fleet">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Our Bus Fleet</h2>
    <div class="bus-grid">
        <div class="bus-card">
            <div style="width: 100%; height: 150px; background: linear-gradient(135deg, #3498db, #2c3e50); border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                <i class="fas fa-bus"></i>
            </div>
            <h4>Standard Buses</h4>
            <p>Capacity: 40-45 students<br>AC/Non-AC options available</p>
        </div>
        
        <div class="bus-card">
            <div style="width: 100%; height: 150px; background: linear-gradient(135deg, #e67e22, #d35400); border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                <i class="fas fa-bus-alt"></i>
            </div>
            <h4>Mini Buses</h4>
            <p>Capacity: 20-25 students<br>For smaller groups and routes</p>
        </div>
        
        <div class="bus-card">
            <div style="width: 100%; height: 150px; background: linear-gradient(135deg, #27ae60, #229954); border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                <i class="fas fa-bus"></i>
            </div>
            <h4>AC Buses</h4>
            <p>Capacity: 35-40 students<br>Air-conditioned comfortable buses</p>
        </div>
    </div>
</div>

<div class="routes-section">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Transport Routes</h2>
    <div class="routes-grid">
        <div class="route-card">
            <h4><i class="fas fa-route"></i> Route A: North Zone</h4>
            <p><strong>Bus Number:</strong> BF-101</p>
            <p><strong>Timing:</strong> 7:00 AM - 8:00 AM (Pickup)</p>
            <div class="route-stops">
                <div class="stop-item">
                    <span>North Point</span>
                    <span>7:00 AM</span>
                </div>
                <div class="stop-item">
                    <span>Green Valley</span>
                    <span>7:15 AM</span>
                </div>
                <div class="stop-item">
                    <span>Sunrise Apartments</span>
                    <span>7:30 AM</span>
                </div>
                <div class="stop-item">
                    <span>Central Plaza</span>
                    <span>7:45 AM</span>
                </div>
            </div>
        </div>
        
        <div class="route-card">
            <h4><i class="fas fa-route"></i> Route B: South Zone</h4>
            <p><strong>Bus Number:</strong> BF-102</p>
            <p><strong>Timing:</strong> 7:15 AM - 8:15 AM (Pickup)</p>
            <div class="route-stops">
                <div class="stop-item">
                    <span>South Park</span>
                    <span>7:15 AM</span>
                </div>
                <div class="stop-item">
                    <span>River View</span>
                    <span>7:30 AM</span>
                </div>
                <div class="stop-item">
                    <span>Hill Top</span>
                    <span>7:45 AM</span>
                </div>
                <div class="stop-item">
                    <span>Downtown</span>
                    <span>8:00 AM</span>
                </div>
            </div>
        </div>
        
        <div class="route-card">
            <h4><i class="fas fa-route"></i> Route C: East Zone</h4>
            <p><strong>Bus Number:</strong> BF-103</p>
            <p><strong>Timing:</strong> 7:30 AM - 8:30 AM (Pickup)</p>
            <div class="route-stops">
                <div class="stop-item">
                    <span>East End</span>
                    <span>7:30 AM</span>
                </div>
                <div class="stop-item">
                    <span>Garden City</span>
                    <span>7:45 AM</span>
                </div>
                <div class="stop-item">
                    <span>University Road</span>
                    <span>8:00 AM</span>
                </div>
                <div class="stop-item">
                    <span>Business District</span>
                    <span>8:15 AM</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="timings-table">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Daily Timings</h2>
    <table>
        <thead>
            <tr>
                <th>Session</th>
                <th>Pickup Time</th>
                <th>Drop Time</th>
                <th>Route Coverage</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Morning Session</td>
                <td>7:00 AM - 8:00 AM</td>
                <td>2:00 PM - 3:00 PM</td>
                <td>All Zones</td>
            </tr>
            <tr>
                <td>Afternoon Session</td>
                <td>12:00 PM - 1:00 PM</td>
                <td>5:00 PM - 6:00 PM</td>
                <td>Main Routes Only</td>
            </tr>
            <tr>
                <td>Weekend Classes</td>
                <td>8:00 AM - 9:00 AM</td>
                <td>1:00 PM - 2:00 PM</td>
                <td>On Request</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="fee-structure">
    <h2 style="margin-bottom: 30px; text-align: center;">Transport Fee Structure 2024-25</h2>
    <div class="fee-table">
        <table>
            <thead>
                <tr>
                    <th>Zone/Distance</th>
                    <th>Monthly Fee</th>
                    <th>Quarterly Fee</th>
                    <th>Annual Fee</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Within 5 km</td>
                    <td>$50</td>
                    <td>$140</td>
                    <td>$500</td>
                </tr>
                <tr>
                    <td>5-10 km</td>
                    <td>$75</td>
                    <td>$210</td>
                    <td>$750</td>
                </tr>
                <tr>
                    <td>10-15 km</td>
                    <td>$100</td>
                    <td>$280</td>
                    <td>$1,000</td>
                </tr>
                <tr>
                    <td>Above 15 km</td>
                    <td>$125</td>
                    <td>$350</td>
                    <td>$1,250</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p style="margin-top: 20px; text-align: center; font-size: 0.9rem;">
        * AC Bus: Additional $20 per month<br>
        ** Sibling discount: 20% for second child
    </p>
</div>

<div class="safety-features">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Safety Features</h2>
    <div class="safety-grid">
        <div class="safety-item">
            <i class="fas fa-satellite-dish"></i>
            <h4>GPS Tracking</h4>
            <p>Real-time location tracking</p>
        </div>
        
        <div class="safety-item">
            <i class="fas fa-video"></i>
            <h4>CCTV Cameras</h4>
            <p>360° surveillance system</p>
        </div>
        
        <div class="safety-item">
            <i class="fas fa-mobile-alt"></i>
            <h4>Mobile App</h4>
            <p>Parent tracking application</p>
        </div>
        
        <div class="safety-item">
            <i class="fas fa-bell"></i>
            <h4>Speed Alerts</h4>
            <p>Automatic speed monitoring</p>
        </div>
        
        <div class="safety-item">
            <i class="fas fa-user-md"></i>
            <h4>First Aid</h4>
            <p>Medical kit in each bus</p>
        </div>
        
        <div class="safety-item">
            <i class="fas fa-fire-extinguisher"></i>
            <h4>Fire Safety</h4>
            <p>Fire extinguishers installed</p>
        </div>
    </div>
</div>

<div class="route-map">
    <iframe src="https://www.google.com/maps/d/embed?mid=1qQ6Y0X7ZQ9ZQ9ZQ9ZQ9ZQ9ZQ9ZQ9ZQ9Z&hl=en&ehbc=2E312F" 
            allowfullscreen="" loading="lazy"></iframe>
</div>

<div class="registration-form">
    <h2 style="color: var(--primary-blue); margin-bottom: 30px; text-align: center;">Transport Registration Form</h2>
    
    <form method="POST" action="contact.php">
        <div class="form-row">
            <div class="form-group">
                <label for="student_name" class="required">Student Name</label>
                <input type="text" id="student_name" name="student_name" required 
                       placeholder="Enter student's full name">
            </div>
            
            <div class="form-group">
                <label for="grade" class="required">Grade/Class</label>
                <select id="grade" name="grade" required>
                    <option value="">Select Grade</option>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="Grade <?php echo $i; ?>">Grade <?php echo $i; ?></option>
                    <?php endfor; ?>
                    <option value="KG">KG</option>
                    <option value="Nursery">Nursery</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="parent_name" class="required">Parent/Guardian Name</label>
                <input type="text" id="parent_name" name="parent_name" required 
                       placeholder="Enter parent's name">
            </div>
            
            <div class="form-group">
                <label for="parent_phone" class="required">Contact Number</label>
                <input type="tel" id="parent_phone" name="parent_phone" required 
                       placeholder="Enter contact number">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="address" class="required">Pickup Address</label>
                <input type="text" id="address" name="address" required 
                       placeholder="Enter complete pickup address">
            </div>
            
            <div class="form-group">
                <label for="zone" class="required">Zone</label>
                <select id="zone" name="zone" required>
                    <option value="">Select Zone</option>
                    <option value="North">North Zone</option>
                    <option value="South">South Zone</option>
                    <option value="East">East Zone</option>
                    <option value="West">West Zone</option>
                    <option value="Central">Central Zone</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="bus_type" class="required">Bus Type Preference</label>
                <select id="bus_type" name="bus_type" required>
                    <option value="">Select Bus Type</option>
                    <option value="Standard">Standard Bus</option>
                    <option value="AC">AC Bus (+$20/month)</option>
                    <option value="Mini">Mini Bus</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="sessions" class="required">Session</label>
                <select id="sessions" name="sessions" required>
                    <option value="">Select Session</option>
                    <option value="Morning">Morning (7 AM - 3 PM)</option>
                    <option value="Afternoon">Afternoon (12 PM - 6 PM)</option>
                    <option value="Both">Both Sessions</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="special_requirements">Special Requirements</label>
            <textarea id="special_requirements" name="special_requirements" 
                      placeholder="Any special requirements or medical conditions..."></textarea>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <button type="submit" class="submit-btn">
                <i class="fas fa-bus"></i> Register for Transport
            </button>
            <p style="margin-top: 20px; color: #666; font-size: 0.9rem;">
                Our transport coordinator will contact you within 24 hours for confirmation.
            </p>
        </div>
    </form>
</div>

<div style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white; padding: 40px; border-radius: 10px; margin-top: 50px; text-align: center;">
    <h2>Need Help With Transport?</h2>
    <p style="margin: 20px 0; font-size: 1.2rem;">Contact our Transport Department for any queries or assistance</p>
    <div style="display: inline-flex; align-items: center; gap: 20px; margin-top: 20px;">
        <div>
            <i class="fas fa-phone-alt"></i>
            <p style="margin-top: 10px;">(123) 456-7893</p>
        </div>
        <div>
            <i class="fas fa-envelope"></i>
            <p style="margin-top: 10px;">transport@brightfuture.edu</p>
        </div>
        <div>
            <i class="fas fa-clock"></i>
            <p style="margin-top: 10px;">Mon-Fri: 8 AM - 4 PM</p>
        </div>
    </div>
</div>

<script>
    // Calculate fee based on selections
    function calculateFee() {
        const zone = document.getElementById('zone').value;
        const busType = document.getElementById('bus_type').value;
        const session = document.getElementById('sessions').value;
        
        let baseFee = 0;
        let extra = 0;
        
        // Base fee based on zone
        switch(zone) {
            case 'North':
            case 'South':
            case 'East':
            case 'West':
                baseFee = 75; // 5-10 km
                break;
            case 'Central':
                baseFee = 50; // Within 5 km
                break;
        }
        
        // Extra for AC bus
        if (busType === 'AC') {
            extra += 20;
        }
        
        // Extra for both sessions
        if (session === 'Both') {
            extra += baseFee * 0.5; // 50% extra
        }
        
        const total = baseFee + extra;
        
        // Display estimated fee (in a real app, this would update a display element)
        console.log(`Estimated monthly fee: $${total}`);
    }
    
    // Attach event listeners
    document.getElementById('zone').addEventListener('change', calculateFee);
    document.getElementById('bus_type').addEventListener('change', calculateFee);
    document.getElementById('sessions').addEventListener('change', calculateFee);
</script>

<?php
require_once 'includes/footer.php';
?>