<?php require_once '../includes/header.php'; ?>

<!-- Portfolio Hero -->
<section class="portfolio-hero">
    <div class="ph-bg"></div>
    <div class="ph-content">
        <span class="sph-tag"><i class="fa-solid fa-briefcase"></i> SELECTED WORKS</span>
        <h1>Digital Work That <span class="text-gradient">Speaks for Itself</span></h1>
        <p>Explore our latest case studies and see how we drive massive growth for our partners.</p>
    </div>
</section>

<!-- Portfolio Grid Section -->
<section class="portfolio-section">
    <div class="port-container">
        
        <!-- Filter Bar -->
        <div class="port-filters">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <?php
            // Extract unique categories for filters
            $cats = [];
            $res = false;
            try {
                $res = @mysqli_query($conn, "SELECT DISTINCT category FROM portfolio");
            } catch (Exception $e) {
                // Ignore exception, fallback will trigger
            }
            if($res && mysqli_num_rows($res)>0){
                while($c = mysqli_fetch_assoc($res)){
                    $catCode = strtolower(str_replace(' ', '-', $c['category']));
                    $cats[$catCode] = $c['category'];
                }
            }
            foreach($cats as $code => $name) {
                echo "<button class='filter-btn' data-filter='".htmlspecialchars($code)."'>".htmlspecialchars($name)."</button>";
            }
            ?>
        </div>
        
        <div class="port-grid">
            <?php
            $res = false;
            try {
                $res = @mysqli_query($conn, "SELECT * FROM portfolio ORDER BY id DESC");
            } catch (Exception $e) {
                // Ignore exception, fallback will trigger
            }
            if($res && mysqli_num_rows($res)>0){
                while($row = mysqli_fetch_assoc($res)){
                    $catCode = strtolower(str_replace(' ', '-', $row['category']));
                    $title = htmlspecialchars($row['project_name']);
                    $cat = htmlspecialchars($row['category']);
                    $img = htmlspecialchars($row['image_url']);
                    
                    echo "
                    <div class='port-item' data-category='$catCode' onclick=\"window.location.href='case_study.php?id=".$row['id']."';\" style='cursor:pointer;'>
                        <div class='port-img-wrap'>
                            <img src='$img' alt='$title' onerror=\"this.src='https://via.placeholder.com/1000x800';\">
                            <div class='port-overlay'>
                                <a href='case_study.php?id=".$row['id']."' class='view-btn'><i class='fa-solid fa-arrow-right'></i> View Case Study</a>
                            </div>
                        </div>
                        <div class='port-info'>
                            <div class='port-meta'><span class='port-cat'>$cat</span></div>
                            <h3>$title</h3>
                        </div>
                    </div>";
                }
            } else {
                echo "<div style='grid-column: 1/-1; text-align:center; padding: 4rem; color: #94a3b8;'>No portfolio items found. Please add them inside the admin dashboard.</div>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Filter Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portItems = document.querySelectorAll('.port-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // remove active class
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                portItems.forEach(item => {
                    if(filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                        setTimeout(() => item.style.opacity = '1', 50);
                    } else {
                        item.style.opacity = '0';
                        setTimeout(() => item.style.display = 'none', 300);
                    }
                });
            });
        });
    });
</script>

<?php require_once '../includes/footer.php'; ?>
