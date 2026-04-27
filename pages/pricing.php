<?php require_once '../includes/header.php'; ?>

<!-- Pricing Hero -->
<section class="pricing-hero">
    <div class="ph-content">
        <h1 class="pricing-title">
            Pricing & Plan 
            <span class="title-icon"><i class="fa-solid fa-arrow-right"></i></span>
        </h1>
        <p class="pricing-hero-desc">Transparent, scalable packaging designed for explosive brand growth.</p>
    </div>
</section>

<section class="pricing-tabs-section">
    <div class="pt-container">
        <?php
        // Create table safely if missing on live site
        @mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pricing_plans (id INT AUTO_INCREMENT PRIMARY KEY, category VARCHAR(255), plan_name VARCHAR(255), price VARCHAR(100), badge VARCHAR(100), description VARCHAR(255), features TEXT, is_popular TINYINT(1) DEFAULT 0)");
        
        $categories = [];
        $res = @mysqli_query($conn, "SELECT DISTINCT category FROM pricing_plans");
        if($res && mysqli_num_rows($res)>0){
            while($c = mysqli_fetch_assoc($res)){
                $categories[] = $c['category'];
            }
        }
        
        if(!empty($categories)){
            echo '<div class="pricing-tabs-nav">';
            $first = true;
            foreach($categories as $cat) {
                $slug_cat = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $cat));
                $active = $first ? 'active' : '';
                echo "<button class='pt-tab $active' data-target='tab-$slug_cat'>".htmlspecialchars($cat)."</button>";
                $first = false;
            }
            echo '</div><div class="pricing-tabs-content">';
            
            $first = true;
            foreach($categories as $cat) {
                $slug_cat = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $cat));
                $active = $first ? 'active' : '';
                echo "<div class='pt-pane $active' id='tab-$slug_cat'><div class='pricing-cards-grid'>";
                
                $safe_cat = mysqli_real_escape_string($conn, $cat);
                $plans_res = @mysqli_query($conn, "SELECT * FROM pricing_plans WHERE category='$safe_cat' ORDER BY is_popular ASC, id ASC");
                
                while($plan = mysqli_fetch_assoc($plans_res)){
                    $is_pop = $plan['is_popular'] == 1 ? 'popular' : '';
                    $badge = !empty($plan['badge']) ? "<div class='pc-badge'>".$plan['badge']."</div>" : "";
                    $btn_act = $plan['is_popular'] == 1 ? 'active-btn' : '';
                    
                    echo "
                    <div class='pricing-card $is_pop'>
                        $badge
                        <div class='pc-head'>
                            <h3>".htmlspecialchars($plan['plan_name'])."</h3>
                            <div class='pc-price'>".$plan['price']."</div>
                            <p>".htmlspecialchars($plan['description'])."</p>
                        </div>
                        <ul class='pc-features'>
                            ".$plan['features']."
                        </ul>
                        <a href='".$base_url."pages/contact.php' class='pc-btn $btn_act'>Get Started</a>
                    </div>";
                }
                echo "</div></div>";
                $first = false;
            }
            echo '</div>'; // End tabs content
        } else {
             echo "<div style='text-align:center; padding: 4rem; color:#94a3b8; font-size:1.1rem;'>No pricing plans active. Please configure packages inside the Admin Dashboard.</div>";
        }
        ?>
    </div>
</section>

<!-- Vanilla JS for Tabs -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const tabs = document.querySelectorAll('.pt-tab');
    const panes = document.querySelectorAll('.pt-pane');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove active from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            // Add active to clicked tab
            tab.classList.add('active');

            // Hide all panes
            panes.forEach(pane => pane.classList.remove('active'));
            // Show corresponding pane
            const targetId = tab.getAttribute('data-target');
            document.getElementById(targetId).classList.add('active');
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
