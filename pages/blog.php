<?php require_once '../includes/header.php'; ?>

<!-- Blog Hero -->
<section class="portfolio-hero"> 
    <div class="ph-bg"></div>
    <div class="ph-content">
        <span class="sph-tag"><i class="fa-solid fa-book-open"></i> NOISEUS BLOG</span>
        <h1>Insights & <span class="text-gradient">Resources</span></h1>
        <p>Market trends, deep-dives into our playbook, and the latest digital strategies.</p>
    </div>
</section>

<section class="blog-section">
    <div class="blog-container">
        
        <div class="blog-grid">
            <?php
            // Pull dynamically from the database
            $res = false;
            try {
                $res = @mysqli_query($conn, "SELECT * FROM blogs ORDER BY id DESC");
            } catch (Exception $e) {
                // Ignore exception, fallback will trigger
            }
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $img = htmlspecialchars($row['image_url']);
                    $cat = htmlspecialchars($row['category']);
                    $date = htmlspecialchars($row['date_published']);
                    $time = htmlspecialchars($row['read_time']);
                    $title = htmlspecialchars($row['title']);
                    $excerpt = htmlspecialchars($row['excerpt']);

                    echo "
                    <article class='blog-card'>
                        <div class='blog-img'>
                            <img src='$img' alt='$title' onerror=\"this.src='https://via.placeholder.com/1000x600';\">
                            <span class='blog-cat'>$cat</span>
                        </div>
                        <div class='blog-body'>
                            <div class='blog-meta'>
                                <span><i class='fa-regular fa-calendar'></i> $date</span>
                                <span><i class='fa-regular fa-clock'></i> $time</span>
                            </div>
                            <h2>$title</h2>
                            <p>$excerpt</p>
                            <a href='blog_post.php?id=".$row['id']."' class='read-more'>Read Full Article <i class='fa-solid fa-arrow-right'></i></a>
                        </div>
                    </article>";
                }
            } else {
                echo "<div style='grid-column: 1/-1; text-align:center; padding: 4rem; color: #94a3b8;'>No articles published yet. Check back soon.</div>";
            }
            ?>

        </div>
        
        <div class="pagination">
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn">Next <i class="fa-solid fa-chevron-right"></i></button>
        </div>
        
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
