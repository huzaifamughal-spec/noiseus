<?php require_once 'includes/admin_header.php'; 

// Check if table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pricing_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(255),
    plan_name VARCHAR(255),
    price VARCHAR(100),
    badge VARCHAR(100),
    description VARCHAR(255),
    features TEXT,
    is_popular TINYINT(1) DEFAULT 0
)");

// Quick seeding to prevent empty live page on first load
$count_chk = @mysqli_query($conn, "SELECT COUNT(*) as c FROM pricing_plans");
if($count_chk) {
    if(mysqli_fetch_assoc($count_chk)['c'] == 0) {
        // Only seed if table is completely empty.
        $seed_data = [
            // SEO
            ['Search Engine Optimization', 'Growth', 'Rs. 29,000<span>/Monthly</span>', '', 'Perfect for startups looking to dominate local search.', "<li><i class='fa-solid fa-check'></i> Keyword Research (10 Keywords)</li><li><i class='fa-solid fa-check'></i> Website & Technical SEO Audit</li><li><i class='fa-solid fa-check'></i> On Page SEO (Upto 25 pages)</li><li><i class='fa-solid fa-check'></i> Setup of Google Analytics, Tag Manager & Search Console</li><li><i class='fa-solid fa-check'></i> Off Page SEO (Link Building on 50 Relevent Websites)</li><li><i class='fa-solid fa-check'></i> Blogs Submission (1 Blogs, upto 1000 words total)</li><li><i class='fa-solid fa-check'></i> Local Search Optimization</li><li><i class='fa-solid fa-check'></i> Google my business Setup & Image Upload (upto 5 images)</li><li><i class='fa-solid fa-check'></i> Customer Review Support (Upto 03)</li><li><i class='fa-solid fa-check'></i> Basic Competitor Overview</li><li><i class='fa-solid fa-check'></i> Monthly Report with insights</li>", 0],
            ['Search Engine Optimization', 'Booster', 'Rs. 44,000<span>/monthly</span>', 'Most Popular', 'Advanced strategy for national reach and high competition.', "<li><i class='fa-solid fa-check'></i> Keyword Research (25 Keywords)</li><li><i class='fa-solid fa-check'></i> In-Depth Technical + Content SEO Audit</li><li><i class='fa-solid fa-check'></i> On Page SEO (Upto 50 pages)</li><li><i class='fa-solid fa-check'></i> Setup of Google Analytics, Tag Manager & Search Console</li><li><i class='fa-solid fa-check'></i> Off Page SEO (Link Building on 75 Relevent Websites)</li><li><i class='fa-solid fa-check'></i> Blogs Submission (2 Blogs, upto 2000 words total)</li><li><i class='fa-solid fa-check'></i> Local Search Optimization</li><li><i class='fa-solid fa-check'></i> Google my business Setup & Image Upload (upto 10 images)</li><li><i class='fa-solid fa-check'></i> Customer Review Support (Upto 05)</li><li><i class='fa-solid fa-check'></i> Basic Competitor Overview</li><li><i class='fa-solid fa-check'></i> Monthly Report with Recommendations</li>", 1],
            // SMM
            ['Social Media Management', 'Growth', 'Rs. 45,000<span>/Monthly</span>', '', 'Establish a professional and engaging social presence.', "<li><i class='fa-solid fa-check'></i> Social Media Audit</li><li><i class='fa-solid fa-check'></i> Select 4 (Facebook | Instagram | linkedin | Pinterest | Twitter | Youtube | Tiktok)</li><li><i class='fa-solid fa-check'></i> Strategy Development</li><li><i class='fa-solid fa-check'></i> Upto 12 Monthly Creative Image Posts</li><li><i class='fa-solid fa-check'></i> Upto 02 Monthly 2D Animated/ Video Posts</li><li><i class='fa-solid fa-check'></i> Cover Image Design</li><li><i class='fa-solid fa-check'></i> Content Writing</li><li><i class='fa-solid fa-check'></i> Community Management (Inbox Monitoring)</li><li><i class='fa-solid fa-check'></i> Social Media Analytics & Reporting</li>", 0],
            ['Social Media Management', 'Booster', 'Rs. 75,000<span>/Monthly</span>', 'Most Popular', 'Full-scale management for viral growth and engagement.', "<li><i class='fa-solid fa-check'></i> Social Media Audit</li><li><i class='fa-solid fa-check'></i> All Platforms Included (Facebook | Instagram | linkedin | Pinterest | Twitter | Youtube | Tiktok)</li><li><i class='fa-solid fa-check'></i> Strategy Development</li><li><i class='fa-solid fa-check'></i> Upto 16 Monthly Creative Image Posts</li><li><i class='fa-solid fa-check'></i> Upto 04 Monthly 2D Animated/ Video Posts</li><li><i class='fa-solid fa-check'></i> Cover Image Design</li><li><i class='fa-solid fa-check'></i> Content Writing</li><li><i class='fa-solid fa-check'></i> Community Management (Comment / Inbox Monitoring)</li><li><i class='fa-solid fa-check'></i> Social Media Analytics & Reporting</li>", 1],
            // PM
            ['Performance Marketing', 'Growth', 'Rs. 30,000<span>/Monthly</span>', '', 'Essential performance marketing for social media.', "<li><i class='fa-solid fa-check'></i> 6 Ad Creatives (Static or Carousel)</li><li><i class='fa-solid fa-check'></i> Platforms Included (Facebook | Instagram)</li><li><i class='fa-solid fa-check'></i> 2 Basic Gif Ads</li><li><i class='fa-solid fa-check'></i> Ad Copywriting for all Creatives</li><li><i class='fa-solid fa-check'></i> Graphic Design (Meta Ads Specs)</li><li><i class='fa-solid fa-check'></i> Audience Targeting Strategy</li><li><i class='fa-solid fa-check'></i> Campaign Structure & Launch (One-time)</li><li><i class='fa-solid fa-check'></i> Meta Pixel Setup (If Needed)</li><li><i class='fa-solid fa-check'></i> Ad Account Access Assistance</li>", 0],
            ['Performance Marketing', 'Booster', 'Rs. 50,000<span>/Monthly</span>', 'Omni-Channel', 'Aggressive multi-channel marketing to maximize ROAS.', "<li><i class='fa-solid fa-check'></i> 12 Ad Creatives (Static or Carousel)</li><li><i class='fa-solid fa-check'></i> Platforms Included (Facebook | Instagram | Google Ads | Tiktok)</li><li><i class='fa-solid fa-check'></i> 2 Animated Video Ads (15 Sec, 2D)</li><li><i class='fa-solid fa-check'></i> 4 Basic Gif Ads</li><li><i class='fa-solid fa-check'></i> Copywriting & Design (All Platforms)</li><li><i class='fa-solid fa-check'></i> Advance Audience & Retargeting Setup</li><li><i class='fa-solid fa-check'></i> A/B Testing For 2 Meta/Google Creatives</li><li><i class='fa-solid fa-check'></i> Conversion Tracking (Google Tag/Tiktok Pixel/Meta Pixel)</li><li><i class='fa-solid fa-check'></i> Monthly Performance Report with key insights</li><li><i class='fa-solid fa-check'></i> Access Setup on all Platforms</li>", 1],
            // Web
            ['Website Design & Development', 'Basic Plan', 'PKR 65,000<span>/One Time</span>', "<i class='fa-solid fa-stopwatch'></i> Get in Just 24 Hours", 'Best for startups and small businesses.', "<li><i class='fa-solid fa-check'></i> Ready-to-launch e-commerce website</li><li><i class='fa-solid fa-check'></i> Up to 5 pages website</li><li><i class='fa-solid fa-check'></i> Mobile responsive design</li><li><i class='fa-solid fa-check'></i> Secure checkout setup</li><li><i class='fa-solid fa-check'></i> Basic product category setup</li><li><i class='fa-solid fa-check'></i> Basic SEO setup for product pages</li><li><i class='fa-solid fa-check'></i> Order management system</li><li><i class='fa-solid fa-check'></i> Payment gateway integration (Bank Transfer / COD / Local gateways) (Cost not included)</li><li><i class='fa-solid fa-check'></i> 1 month technical support</li>", 0],
            ['Website Design & Development', 'Advanced Plan', 'PKR 100,000<span>/One Time</span>', 'Custom E-Commerce', 'Ideal for businesses looking for a professional and scalable online store.', "<li><i class='fa-solid fa-check'></i> Custom e-commerce website design</li><li><i class='fa-solid fa-check'></i> Up to 50+ products uploaded</li><li><i class='fa-solid fa-check'></i> Advanced UI/UX design</li><li><i class='fa-solid fa-check'></i> Payment gateway integration</li><li><i class='fa-solid fa-check'></i> Shipping & delivery setup</li><li><i class='fa-solid fa-check'></i> Discount coupon system</li><li><i class='fa-solid fa-check'></i> Inventory management</li><li><i class='fa-solid fa-check'></i> Advanced SEO optimization</li><li><i class='fa-solid fa-check'></i> Speed & performance optimization</li><li><i class='fa-solid fa-check'></i> Blog integration for SEO</li><li><i class='fa-solid fa-check'></i> Training session for store management</li><li><i class='fa-solid fa-check'></i> 2 months technical support</li>", 1],

        ];

        foreach($seed_data as $s) {
            $cat = mysqli_real_escape_string($conn, $s[0]);
            $pn = mysqli_real_escape_string($conn, $s[1]);
            $pr = mysqli_real_escape_string($conn, $s[2]);
            $bdg = mysqli_real_escape_string($conn, $s[3]);
            $desc = mysqli_real_escape_string($conn, $s[4]);
            $ft = mysqli_real_escape_string($conn, $s[5]);
            $pop = $s[6];
            mysqli_query($conn, "INSERT INTO pricing_plans (category, plan_name, price, badge, description, features, is_popular) VALUES ('$cat', '$pn', '$pr', '$bdg', '$desc', '$ft', $pop)");
        }
    }
}

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM pricing_plans WHERE id = $del");
    header("Location: manage_pricing.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $badge = mysqli_real_escape_string($conn, $_POST['badge']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $features = mysqli_real_escape_string($conn, $_POST['features']);
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE pricing_plans SET category='$category', plan_name='$plan_name', price='$price', badge='$badge', description='$description', features='$features', is_popular=$is_popular WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO pricing_plans (category, plan_name, price, badge, description, features, is_popular) VALUES ('$category', '$plan_name', '$price', '$badge', '$description', '$features', $is_popular)");
    }
    header("Location: manage_pricing.php?msg=saved");
    exit;
}

$edit_data = ['category'=>'', 'plan_name'=>'', 'price'=>'', 'badge'=>'', 'description'=>'', 'features'=>'', 'is_popular'=>0];
if($edit_id > 0){
    $res = @mysqli_query($conn, "SELECT * FROM pricing_plans WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>

<div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Pricing Plans Data</h1>
    <a href="manage_pricing.php?add=1" style="background:#a855f7; color:#fff; padding:0.6rem 1.2rem; border-radius:6px; text-decoration:none; font-weight:600;"><i class="fa-solid fa-plus"></i> Add New Plan</a>
</div>

<?php if($edit_id > 0 || isset($_GET['add'])): ?>
<div class="card-grid" style="grid-template-columns: 1fr; margin-bottom: 2rem;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Pricing Plan" : "Add New Pricing Plan"; ?>
        </h2>
        <form action="manage_pricing.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Category (Controls generating Tabs, e.g. "SEO", "Web Design")</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_data['category']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Plan Title (e.g. Growth SEO)</label>
                    <input type="text" name="plan_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['plan_name']); ?>" required>
                </div>
            </div>
            
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Price & Interval (HTML Ok) (e.g. $999&lt;span&gt;/mo&lt;/span&gt;)</label>
                    <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($edit_data['price']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Highlight Badge Text (e.g. Most Popular)</label>
                    <input type="text" name="badge" class="form-control" value="<?php echo htmlspecialchars($edit_data['badge']); ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Summary Description Subtitle</label>
                <input type="text" name="description" class="form-control" value="<?php echo htmlspecialchars($edit_data['description']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Features Bullet List (Use HTML &lt;li&gt; blocks)</label>
                <textarea name="features" class="form-control" rows="5" required placeholder="<li><i class='fa-solid fa-check'></i> Feature 1</li>..."><?php echo htmlspecialchars($edit_data['features']); ?></textarea>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_popular" id="is_popular" value="1" <?php echo $edit_data['is_popular'] ? 'checked' : ''; ?> style="width:20px; height:20px;">
                <label for="is_popular" style="margin:0; color:#fff;">Highlight as Popular Plan (Adds visual priority background)</label>
            </div>
            
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem; margin-top:2rem;">Save Pricing Plan</button>
            <a href="manage_pricing.php" style="margin-left: 1rem; color: #a855f7;">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Category Tab</th>
                <th>Plan Name</th>
                <th>Price</th>
                <th>Highlights</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = @mysqli_query($conn, "SELECT * FROM pricing_plans ORDER BY category ASC, is_popular ASC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $high = $row['is_popular'] ? "<span class='badge new' style='background:rgba(219,39,119,0.2); color:#f472b6;'>Popular</span>" : "";
                    echo "<tr>
                        <td><span class='badge read'>".htmlspecialchars($row['category'])."</span></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['plan_name'])." $high</td>
                        <td>".htmlspecialchars($row['price'])."</td>
                        <td>".htmlspecialchars($row['badge'])."</td>
                        <td>
                            <a href='manage_pricing.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_pricing.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure you want to delete this pricing plan?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No pricing plans generated yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
