<?php
// Start session for admin/login states if needed
// session_start();
// Include the database connection securely
require_once __DIR__ . '/db.php';

// Base URL for linking assets securely
// Dynamic Base URL detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
// Get the directory containing the project (handles localhost/Noiseus/ or live domain)
$script_name = $_SERVER['SCRIPT_NAME'];
$dir = str_replace('\\', '/', dirname($script_name));
// Ensure it ends with a slash and handle root directory
if($dir !== '/') $dir .= '/';
// Specific override if needed, otherwise dynamic:
$base_url = "$protocol://$host" . $dir;

// If you are in a subdirectory like /pages/, we need to go up one level for the base URL
if (strpos($_SERVER['PHP_SELF'], '/pages/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    $base_url = "$protocol://$host" . str_replace(['/pages/', '/admin/'], '/', $dir);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noiseus | Performance Marketing & Design Agency</title>
    
    <meta name="description" content="Noiseus is a cutting-edge digital marketing agency specializing in Performance Marketing, Website Design, and modern SEO/GEO strategies.">
    
    <!-- Modern Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Outfit:wght@400;600;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <!-- Brand Logo (Top Left Corner) -->
            <a href="<?php echo $base_url; ?>index.php" class="brand-logo">
                <img src="<?php echo $base_url; ?>assets/images/logo.jpg" alt="Noiseus Logo" class="logo-img" onerror="this.onerror=null; this.src='<?php echo $base_url; ?>assets/images/logo.png';">
                <span class="logo-text">NOISEUS</span>
            </a>
            
            <!-- Navigation Links (Middle) -->
            <div class="nav-links">
                <a href="<?php echo $base_url; ?>index.php" class="active">Home</a>
                
                <div class="dropdown">
                    <!-- Dropdown Trigger -->
                    <span class="dropbtn">Expertise <i class="fa-solid fa-chevron-down" style="font-size: 0.8em; margin-left:5px;"></i></span>
                    <div class="dropdown-content">
                        <?php
                        $nav_icons = [
                            'social-media-management' => 'fa-hashtag',
                            'performance-marketing' => 'fa-bullseye',
                            'website-design-development' => 'fa-code',
                            'seo-aeo-geo' => 'fa-magnifying-glass'
                        ];

                        // Dynamically pull top 5 services from DB
                        if (isset($conn)) {
                            $dropdown_query = "SELECT service_name, slug FROM services ORDER BY id ASC LIMIT 5";
                            $dropdown_result = mysqli_query($conn, $dropdown_query);
                            if ($dropdown_result && mysqli_num_rows($dropdown_result) > 0) {
                                while($s_row = mysqli_fetch_assoc($dropdown_result)) {
                                    $s_slug = $s_row['slug'];
                                    $i_class = isset($nav_icons[$s_slug]) ? $nav_icons[$s_slug] : 'fa-bolt';
                                    
                                    echo '<a href="'.$base_url.'pages/services.php?slug='.urlencode($s_slug).'" class="dropdown-item">';
                                    echo '<div class="dd-icon"><i class="fa-solid '.$i_class.'"></i></div>';
                                    echo '<div class="dd-text">'.htmlspecialchars($s_row['service_name']).'</div>';
                                    echo '</a>';
                                }
                            }
                        }
                        ?>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo $base_url; ?>pages/services.php" class="view-all dropdown-item">
                            <div class="dd-icon"><i class="fa-solid fa-arrow-right"></i></div>
                            <div class="dd-text">View All Services</div>
                        </a>
                    </div>
                </div>

                <a href="<?php echo $base_url; ?>pages/portfolio.php">Portfolio</a>
                <a href="<?php echo $base_url; ?>pages/blog.php">Blogs</a>
                <!-- Pricing -->
                <a href="<?php echo $base_url; ?>pages/pricing.php">Pricing</a>
            </div>
            
            <!-- CTA Button (Top Right Corner) -->
            <div class="nav-actions">
                <a href="<?php echo $base_url; ?>pages/contact.php" class="nav-cta">
                    Get in touch <span class="cta-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
    <script>
        // Simple mobile menu toggle script
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobileMenuBtn');
            const navLinks = document.querySelector('.nav-links');
            if (btn && navLinks) {
                btn.addEventListener('click', () => {
                    navLinks.classList.toggle('mobile-active');
                    const icon = btn.querySelector('i');
                    if(navLinks.classList.contains('mobile-active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-xmark');
                    } else {
                        icon.classList.remove('fa-xmark');
                        icon.classList.add('fa-bars');
                    }
                });
            }
        });
    </script>
