<?php 
require_once 'includes/admin_header.php'; 

// Database Statistics Fetcher - Dynamically calculating counts
$stats = [
    'messages' => 0,
    'services' => 0,
    'portfolio' => 0,
    'blogs' => 0,
    'pricing' => 0
];

if(isset($conn)){
    // Initialize Tables if they don't exist
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255), email VARCHAR(255), phone VARCHAR(100), service VARCHAR(100), address VARCHAR(255), message TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS services (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(255), service_name VARCHAR(255), price VARCHAR(100), short_description VARCHAR(255), full_description TEXT, icon_class VARCHAR(100), image_url VARCHAR(500))");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS portfolio (id INT AUTO_INCREMENT PRIMARY KEY, project_name VARCHAR(255), category VARCHAR(100), image_url VARCHAR(500), date_added VARCHAR(100))");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS blogs (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), category VARCHAR(100), image_url VARCHAR(500), read_time VARCHAR(50), date_published VARCHAR(100), excerpt TEXT, content TEXT)");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pricing_plans (id INT AUTO_INCREMENT PRIMARY KEY, category VARCHAR(255), plan_name VARCHAR(255), price VARCHAR(100), badge VARCHAR(100), description VARCHAR(255), features TEXT, is_popular TINYINT(1) DEFAULT 0)");

    // 1. Form Submissions
    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM contact_messages");
    if($res) { $stats['messages'] = mysqli_fetch_assoc($res)['c']; }
    
    // 2. Services
    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM services");
    if($res) { $stats['services'] = mysqli_fetch_assoc($res)['c']; }
    
    // 3. Portfolio
    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM portfolio");
    if($res) { $stats['portfolio'] = mysqli_fetch_assoc($res)['c']; }
    
    // 4. Blogs
    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM blogs");
    if($res) { $stats['blogs'] = mysqli_fetch_assoc($res)['c']; }
    
    // 5. Pricing Plans
    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM pricing_plans");
    if($res) { $stats['pricing'] = mysqli_fetch_assoc($res)['c']; }
}
?>

<div class="page-header" style="margin-bottom: 2rem;">
    <h1>Workspace Dashboard</h1>
    <p style="color:var(--text-muted); font-size:1.05rem;">Live system overview of your active digital assets.</p>
</div>

<style>
/* Dashboard Specific Premium Styling */
.db-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3.5rem;
}
.db-card {
    background: linear-gradient(145deg, #1e293b, #0f172a);
    border-radius: 20px;
    padding: 2.2rem 2rem;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.03);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}
.db-card:hover {
    transform: translateY(-5px);
    border-color: rgba(0, 213, 255, 0.2);
    box-shadow: 0 20px 40px rgba(0, 213, 255, 0.1);
}
.db-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 4px;
}
.db-card.c-1::before { background: linear-gradient(90deg, #f97316, #fca5a5); }
.db-card.c-2::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
.db-card.c-3::before { background: linear-gradient(90deg, #a855f7, #c084fc); }
.db-card.c-4::before { background: linear-gradient(90deg, #10b981, #34d399); }
.db-card.c-5::before { background: linear-gradient(90deg, #ec4899, #f472b6); }

.db-icon {
    position: absolute;
    top: 2rem;
    right: 2rem;
    font-size: 3rem;
    opacity: 0.05;
    color: #fff;
    transition: all 0.4s ease;
}
.db-card:hover .db-icon {
    transform: scale(1.1) rotate(-8deg);
    opacity: 0.15;
}
.db-card h3 {
    color: #94a3b8;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
}
.db-card .db-val {
    font-size: 3.5rem;
    font-weight: 900;
    color: #fff;
    line-height: 1;
    font-family: 'Outfit', sans-serif;
}
</style>

<div class="db-grid">
    <div class="db-card c-1">
        <i class="fa-solid fa-envelope-open-text db-icon"></i>
        <h3>Client Leads</h3>
        <div class="db-val"><?php echo $stats['messages']; ?></div>
    </div>
    <div class="db-card c-2">
        <i class="fa-solid fa-check-double db-icon"></i>
        <h3>Active Services</h3>
        <div class="db-val"><?php echo $stats['services']; ?></div>
    </div>
    <div class="db-card c-3">
        <i class="fa-solid fa-briefcase db-icon"></i>
        <h3>Portfolio Projects</h3>
        <div class="db-val"><?php echo $stats['portfolio']; ?></div>
    </div>
    <div class="db-card c-4">
        <i class="fa-solid fa-newspaper db-icon"></i>
        <h3>Published Blogs</h3>
        <div class="db-val"><?php echo $stats['blogs']; ?></div>
    </div>
    <div class="db-card c-5">
        <i class="fa-solid fa-tags db-icon"></i>
        <h3>Pricing Plans</h3>
        <div class="db-val"><?php echo $stats['pricing']; ?></div>
    </div>
</div>

<div class="table-container">
    <div style="padding: 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items:center;">
        <h2 style="font-size: 1.2rem; margin:0; color:#fff; font-weight:700;">Recent Form Submissions</h2>
        <a href="messages.php" style="color:#fff; text-decoration:none; font-weight:600; font-size:0.85rem; background:linear-gradient(135deg, var(--primary), #a855f7); padding:0.6rem 1.2rem; border-radius:8px; box-shadow:0 5px 15px rgba(59,130,246,0.3);">View All Database <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Date Received</th>
                <th>Client Name</th>
                <th>Requested Service</th>
                <th>Pipeline Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(isset($conn)){
                $res = @mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
                if($res && mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){
                        echo "<tr style='transition:background 0.3s; cursor:pointer;' onmouseover=\"this.style.background='rgba(59,130,246,0.05)'\" onmouseout=\"this.style.background='transparent'\">";
                        echo "<td>".(isset($row['created_at']) ? date('M j, Y - g:i A', strtotime($row['created_at'])) : 'Today')."</td>";
                        echo "<td style='font-weight:600; color:#fff;'>".htmlspecialchars($row['name'])."</td>";
                        echo "<td>".htmlspecialchars($row['service'])."</td>";
                        echo "<td><span class='badge new' style='background:rgba(16,185,129,0.1); color:#10b981; border:1px solid rgba(16,185,129,0.2);'>New Lead</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding: 4rem; color:var(--text-muted); font-size:1.1rem;'>No client leads have been submitted to the database yet.</td></tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding: 4rem; color:#ef4444; font-size:1.1rem;'><i class='fa-solid fa-triangle-exclamation'></i> Database connection missing. Code required inside includes/db.php.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
