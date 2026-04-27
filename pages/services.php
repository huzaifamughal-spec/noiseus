<?php require_once '../includes/header.php'; ?>

<!-- Hero Section for Services -->
<section class="services-page-hero">
    <div class="sph-bg"></div>
    <div class="sph-content">
        <span class="sph-tag"><i class="fa-solid fa-bolt"></i> OUR EXPERTISE</span>
        <h1>Digital Services Engineered to Scale</h1>
        <p>Combining bold creativity with data-driven strategy to dominate your market.</p>
    </div>
</section>

<!-- Services List Section -->
<section class="srv-list-section">
    <div class="srv-list-container">
        <?php
        // Fetch all services
        $query = "SELECT * FROM services ORDER BY id ASC";
        $result = mysqli_query($conn, $query);

        // Pre-map icons and beautiful background images 
        $icons = [
            'social-media-management' => 'fa-hashtag',
            'performance-marketing' => 'fa-chart-line',
            'website-design-development' => 'fa-code',
            'seo-aeo-geo' => 'fa-magnifying-glass'
        ];

        $images = [
            'social-media-management' => '../assets/images/smm-bg.png',
            'performance-marketing' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1000&auto=format&fit=crop',
            'website-design-development' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1000&auto=format&fit=crop',
            'seo-aeo-geo' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?q=80&w=1000&auto=format&fit=crop'
        ];

        $counter = 0;
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $slug = $row['slug'];
                
                $icon_class = !empty($row['icon_class']) ? $row['icon_class'] : (isset($icons[$slug]) ? $icons[$slug] : 'fa-bolt');
                $img_url = !empty($row['image_url']) ? $row['image_url'] : (isset($images[$slug]) ? $images[$slug] : 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=1000&auto=format&fit=crop');
                
                $is_reversed = ($counter % 2 !== 0) ? 'row-reversed' : '';
                $counter++;
                ?>
                <div class="srv-detailed-row <?php echo $is_reversed; ?>" id="<?php echo htmlspecialchars($slug); ?>">
                    <div class="srv-visual-col">
                        <div class="srv-row-visual">
                            <img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($row['service_name']); ?>" class="srv-row-img">
                            <div class="srv-row-icon">
                                <i class="fa-solid <?php echo $icon_class; ?>"></i>
                            </div>
                        </div>
                        <div class="srv-visual-cta" style="margin-top: 3.5rem; text-align: center;">
                            <a href="<?php echo $base_url; ?>pages/contact.php" class="srv-row-cta" style="margin-top: 0; padding: 0.8rem 2rem; background: linear-gradient(135deg, var(--accent-cyan), var(--accent-purple)); color: #fff; border-radius: 50px; text-decoration: none; display: inline-flex; border-bottom: none; box-shadow: 0 10px 25px rgba(0,213,255,0.25);">
                                Get a Proposal <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="srv-row-content">
                        <h2 class="srv-row-title"><?php echo htmlspecialchars($row['service_name']); ?></h2>
                        <h4 class="srv-row-short"><?php echo htmlspecialchars($row['short_description']); ?></h4>
                        <div class="srv-row-full">
                            <?php 
                            $full_desc = trim($row['full_description']);
                            if(empty($full_desc)) {
                                $full_desc = "We deliver premium, results-oriented solutions specifically designed to help your brand grow and succeed in this digital landscape. Our experts handle everything end-to-end to ensure the highest return on investment.";
                            }
                            // Allow HTML tags because we are injecting formatted text (ul, li, strong)
                            echo "<div class='srv-desc-content'>" . nl2br($full_desc) . "</div>";
                            ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center;'>No services found.</p>";
        }
        ?>
    </div>
</section>

<?php 
// Scroll fix for when user navigates using dropdown links ?slug=...
if(isset($_GET['slug'])) {
    $target = htmlspecialchars($_GET['slug']);
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            var targetEl = document.getElementById('$target');
            if(targetEl) {
                const yOffset = -120; // Account for fixed navbar
                const y = targetEl.getBoundingClientRect().top + window.pageYOffset + yOffset;
                window.scrollTo({top: y, behavior: 'smooth'});
            }
        });
    </script>";
}
?>

<?php require_once '../includes/footer.php'; ?>
