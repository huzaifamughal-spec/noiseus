<?php require_once 'includes/admin_header.php'; require_once 'includes/image_picker.php';

// Check if services table exists, if not create it
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255),
    service_name VARCHAR(255),
    price VARCHAR(100),
    short_description VARCHAR(255),
    full_description TEXT,
    icon_class VARCHAR(100),
    image_url VARCHAR(500)
)");

// Safely add missing columns if the user's table was created beforehand (Try/Catch prevents SQL duplicate crashes in modern PHP).
try {
    @mysqli_query($conn, "ALTER TABLE services ADD COLUMN price VARCHAR(100) DEFAULT '' AFTER service_name");
    @mysqli_query($conn, "ALTER TABLE services ADD COLUMN icon_class VARCHAR(100) DEFAULT '' AFTER full_description");
    @mysqli_query($conn, "ALTER TABLE services ADD COLUMN image_url VARCHAR(500) DEFAULT '' AFTER icon_class");
} catch (Exception $e) {
    // Columns already exist, safely ignore.
}

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM services WHERE id = $del");
    header("Location: manage_services.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    // create a slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $service_name), '-'));
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_description']);
    $full_desc = mysqli_real_escape_string($conn, $_POST['full_description']);
    $icon_class = mysqli_real_escape_string($conn, $_POST['icon_class']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE services SET service_name='$service_name', slug='$slug', price='$price', short_description='$short_desc', full_description='$full_desc', icon_class='$icon_class', image_url='$image_url' WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO services (service_name, slug, price, short_description, full_description, icon_class, image_url) VALUES ('$service_name', '$slug', '$price', '$short_desc', '$full_desc', '$icon_class', '$image_url')");
    }
    header("Location: manage_services.php?msg=saved");
    exit;
}

// Fetch edit data if editing
$edit_data = ['service_name'=>'', 'price'=>'', 'short_description'=>'', 'full_description'=>'', 'icon_class'=>'', 'image_url'=>''];
if($edit_id > 0){
    $res = mysqli_query($conn, "SELECT * FROM services WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>

<div class="page-header">
    <h1>Service Packages Data</h1>
</div>

<div class="card-grid" style="grid-template-columns: 1fr;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Service" : "Add New Service"; ?>
        </h2>
        <form action="manage_services.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Service Name</label>
                    <input type="text" name="service_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['service_name']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Base Pricing / Tag</label>
                    <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($edit_data['price']); ?>" placeholder="e.g. $1,500+ or Custom">
                </div>
            </div>
            
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Icon Class (FontAwesome)</label>
                    <input type="text" name="icon_class" class="form-control" value="<?php echo htmlspecialchars($edit_data['icon_class']); ?>" placeholder="e.g. fa-code">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Service Image</label>
                    <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($edit_data['image_url']); ?>">
                    <div class="img-picker-wrap" id="svcImgPicker">
                        <div class="img-picker-tabs">
                            <div class="img-picker-tab active" data-tab="url">🔗 Paste URL</div>
                            <div class="img-picker-tab" data-tab="upload">⬆ Upload File</div>
                        </div>
                        <div class="img-picker-panel active" data-panel="url">
                            <input type="text" data-role="url-input" class="form-control" placeholder="https://..." style="margin-top:0.5rem;"
                                onchange="document.querySelector('[name=image_url]').value=this.value;">
                        </div>
                        <div class="img-picker-panel" data-panel="upload">
                            <div class="img-drop-zone" data-role="drop-zone">
                                <input type="file" data-role="file-input" accept="image/jpeg,image/png,image/webp,image/gif">
                                <div class="img-drop-zone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <p>Drag & drop or <span>browse</span></p>
                                <p style="font-size:0.78rem;margin-top:0.3rem;">JPG, PNG, WebP · Max 5 MB</p>
                            </div>
                            <div class="img-upload-progress" data-role="progress"><div class="spinner"></div> Uploading…</div>
                        </div>
                        <div class="img-preview-box" data-role="preview-box">
                            <img data-role="preview-img" src="" alt="">
                            <div class="img-preview-info"><p data-role="preview-txt"></p></div>
                            <button type="button" class="img-clear-btn" data-role="clear-btn">✕ Remove</button>
                        </div>
                        <p class="img-error-msg" data-role="err-msg"></p>
                    </div>
                    <script>initImagePicker({ wrapperId:'svcImgPicker', hiddenName:'image_url', uploadUrl:'upload_image.php' });</script>
                </div>
            </div>

            <div class="form-group">
                <label>Short Description (Subtitle)</label>
                <input type="text" name="short_description" class="form-control" value="<?php echo htmlspecialchars($edit_data['short_description']); ?>" required>
            </div>
            <div class="form-group">
                <label>Full Content Layout (HTML allowed)</label>
                <textarea name="full_description" class="form-control" rows="5" required><?php echo htmlspecialchars($edit_data['full_description']); ?></textarea>
            </div>
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem;">Save Service Database</button>
            <?php if($edit_id > 0): ?>
                <a href="manage_services.php" style="margin-left: 1rem; color: #a855f7;">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Icon</th>
                <th>Service Name</th>
                <th>Base Pricing</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $icon = !empty($row['icon_class']) ? $row['icon_class'] : 'fa-bolt';
                    $price = !empty($row['price']) ? $row['price'] : '--';
                    echo "<tr>
                        <td><i class='fa-solid ".htmlspecialchars($icon)."' style='color:var(--primary); font-size:1.5rem;'></i></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['service_name'])."</td>
                        <td>".htmlspecialchars($price)."</td>
                        <td><span class='badge new'>Active</span></td>
                        <td>
                            <a href='manage_services.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_services.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No services found! Please add one above.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
