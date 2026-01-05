    </main>
    
    <footer style="background: linear-gradient(135deg, var(--primary-blue), #1a252f); color: white; padding: 40px 0 20px; margin-top: 50px;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 30px;">
                <div>
                    <h3 style="color: var(--accent-orange); margin-bottom: 20px; font-size: 1.5rem;">BrightFuture School</h3>
                    <p style="margin-bottom: 15px;">Providing quality education since 2000. Our mission is to nurture young minds for a better tomorrow.</p>
                    <div style="display: flex; gap: 15px; margin-top: 20px;">
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 style="color: var(--accent-green); margin-bottom: 20px;">Quick Links</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 10px;"><a href="index.php" style="color: #ddd; text-decoration: none; transition: color 0.3s;">Home</a></li>
                        <li style="margin-bottom: 10px;"><a href="about.php" style="color: #ddd; text-decoration: none; transition: color 0.3s;">About Us</a></li>
                        <li style="margin-bottom: 10px;"><a href="admission.php" style="color: #ddd; text-decoration: none; transition: color 0.3s;">Admissions</a></li>
                        <li style="margin-bottom: 10px;"><a href="transport.php" style="color: #ddd; text-decoration: none; transition: color 0.3s;">Transport</a></li>
                        <li style="margin-bottom: 10px;"><a href="blog.php" style="color: #ddd; text-decoration: none; transition: color 0.3s;">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 style="color: var(--accent-green); margin-bottom: 20px;">Important Pages</h4>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 10px;"><a href="faq.php" style="color: #ddd; text-decoration: none;">FAQ</a></li>
                        <li style="margin-bottom: 10px;"><a href="terms.php" style="color: #ddd; text-decoration: none;">Terms & Conditions</a></li>
                        <li style="margin-bottom: 10px;"><a href="privacy.php" style="color: #ddd; text-decoration: none;">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 style="color: var(--accent-green); margin-bottom: 20px;">Contact Info</h4>
                    <p style="margin-bottom: 10px;"><i class="fas fa-map-marker-alt" style="color: var(--accent-orange); margin-right: 10px;"></i> 123 Education Street, City</p>
                    <p style="margin-bottom: 10px;"><i class="fas fa-phone" style="color: var(--accent-orange); margin-right: 10px;"></i> (123) 456-7890</p>
                    <p style="margin-bottom: 10px;"><i class="fas fa-envelope" style="color: var(--accent-orange); margin-right: 10px;"></i> info@brightfuture.edu</p>
                    <p><i class="fas fa-clock" style="color: var(--accent-orange); margin-right: 10px;"></i> Mon-Fri: 8:00 AM - 4:00 PM</p>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; text-align: center;">
                <p>&copy; <?php echo date('Y'); ?> BrightFuture School Management System. All rights reserved.</p>
                <p style="margin-top: 10px; font-size: 0.9rem; color: #aaa;">Developed with ❤️ for better education</p>
            </div>
        </div>
    </footer>
    
    <script>
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('show');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (!navMenu.contains(event.target) && !menuToggle.contains(event.target)) {
                navMenu.classList.remove('show');
            }
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>