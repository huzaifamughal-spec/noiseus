<?php 
// 1. First, include just the database connection (required for the SQL insert)
require_once '../includes/db.php'; 

$message_status = '';

// 2. Handle Form Submission logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, test_input($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, test_input($_POST['email'] ?? ''));
    $phone = mysqli_real_escape_string($conn, test_input($_POST['phone'] ?? ''));
    $address = mysqli_real_escape_string($conn, test_input($_POST['address'] ?? ''));
    $service = mysqli_real_escape_string($conn, test_input($_POST['service'] ?? ''));
    $message = mysqli_real_escape_string($conn, test_input($_POST['message'] ?? ''));
    
    // Attempt inserting into DB safely ignoring duplication exception
    try {
        @mysqli_query($conn, "ALTER TABLE contact_messages ADD COLUMN address VARCHAR(255) DEFAULT '' AFTER phone");
    } catch (Exception $e) {
        // Safe to ignore, column exists
    }
    $query = "INSERT INTO contact_messages (name, email, phone, address, service, message) VALUES ('$name', '$email', '$phone', '$address', '$service', '$message')";
    $result = @mysqli_query($conn, $query); 
    
    // Redirect to Thank You page directly after successful submission.
    header("Location: thankyou.php");
    exit;
}

function test_input($data) {
    if(!$data) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// 3. NOW that logic/redirects are done, we can output the HTML via header.php
require_once '../includes/header.php'; 
?>

<!-- Contact Hero Section -->
<section class="contact-hero">
    <div class="ch-bg"></div>
    <div class="ch-content">
        <span class="sph-tag"><i class="fa-solid fa-paper-plane"></i> GET IN TOUCH</span>
        <h1>Let's Build Something <span class="text-gradient">Extraordinary</span></h1>
        <p>Whether you have a question, a project in mind, or just want to say hi, our inbox is always open.</p>
    </div>
</section>

<!-- Contact Form & Info Section -->
<section class="contact-section">
    <div class="contact-container">
        
        <!-- Contact Info (Left Side) -->
        <div class="contact-info-col">
            <h2>Reach Out Directly</h2>
            <p class="ci-desc">We'd love to hear from you. Our team is always ready to discuss your digital growth and performance goals.</p>
            
            <div class="ci-details">
                <div class="ci-item">
                    <div class="ci-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="ci-text">
                        <h4>Email Us</h4>
                        <a href="mailto:hello@noiseus.com">hello@noiseus.com</a>
                    </div>
                </div>
                <div class="ci-item">
                    <div class="ci-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="ci-text">
                        <h4>Call Us</h4>
                        <a href="tel:+923342076069" style="display:block; margin-bottom:0.2rem; white-space:nowrap;">+923342076069</a>
                        <a href="tel:+923140210109" style="display:block; white-space:nowrap;">+92-314-0210109</a>
                    </div>
                </div>
                <div class="ci-item">
                    <div class="ci-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="ci-text">
                        <h4>Global Headquarters</h4>
                        <p>Office # 11, 2nd Floor, Golden Tower<br>DHA Phase-I, Karachi.</p>
                    </div>
                </div>
            </div>
            
            <div class="ci-socials">
                <p>Follow our journey:</p>
                <div class="ci-social-links">
                    <a href="https://www.linkedin.com/company/noiseus/" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="https://www.instagram.com/noiseus.official/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <!-- Contact Form (Right Side) -->
        <div class="contact-form-col">
            <div class="cf-glass">
                <h3>Start a Conversation</h3>
                <?php echo $message_status; ?>
                <form action="contact.php" method="POST" class="noiseus-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="john@company.com" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number (Optional)</label>
                            <div class="input-wrap">
                                <i class="fa-solid fa-mobile-screen"></i>
                                <input type="tel" id="phone" name="phone" placeholder="+1 (555) 000-0000">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address">Full Address / Location</label>
                            <div class="input-wrap">
                                <i class="fa-solid fa-location-dot"></i>
                                <input type="text" id="address" name="address" placeholder="123 Corporate Ave, City, Country" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="service">Interested Service</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-layer-group"></i>
                            <select id="service" name="service" required>
                                <option value="" disabled selected>Select a Service...</option>
                                <option value="Performance Marketing">Performance Marketing</option>
                                <option value="Social Media Management">Social Media Management</option>
                                <option value="Website Design & Development">Website Design & Development</option>
                                <option value="SEO/AEO/GEO">SEO / AEO / GEO</option>
                                <option value="Other">Other / General Inquiry</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <div class="input-wrap text-wrap">
                            <textarea id="message" name="message" rows="5" placeholder="Tell us about your project, goals, and timeline... (Optional)"></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit_contact" class="btn-submit">
                        Send Message <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
