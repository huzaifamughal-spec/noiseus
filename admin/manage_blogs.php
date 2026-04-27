<?php require_once 'includes/admin_header.php'; require_once 'includes/image_picker.php';

// Check if table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    category VARCHAR(100),
    image_url VARCHAR(500),
    read_time VARCHAR(50),
    date_published VARCHAR(100),
    excerpt TEXT,
    content TEXT
)");

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM blogs WHERE id = $del");
    header("Location: manage_blogs.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    // Use uploaded URL if provided, otherwise fall back to typed URL
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    $read_time = mysqli_real_escape_string($conn, $_POST['read_time']);
    $excerpt = mysqli_real_escape_string($conn, $_POST['excerpt']);
    $content = mysqli_real_escape_string($conn, $_POST['content'] ?? '');
    $date_published = date('F j, Y');
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE blogs SET title='$title', category='$category', image_url='$image_url', read_time='$read_time', excerpt='$excerpt', content='$content' WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO blogs (title, category, image_url, read_time, excerpt, content, date_published) VALUES ('$title', '$category', '$image_url', '$read_time', '$excerpt', '$content', '$date_published')");
    }
    header("Location: manage_blogs.php?msg=saved");
    exit;
}

$edit_data = ['title'=>'', 'category'=>'', 'image_url'=>'', 'read_time'=>'', 'excerpt'=>''];
if($edit_id > 0){
    $res = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>
<div class="page-header">
    <h1>Blog Content Articles</h1>
</div>

<div class="card-grid" style="grid-template-columns: 1fr;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Article" : "Write New Article"; ?>
        </h2>
        <form action="manage_blogs.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:2;">
                    <label>Article Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_data['title']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Category (e.g. SEO Strategy)</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_data['category']); ?>" required>
                </div>
            </div>

            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:3;">
                    <label>Thumbnail Image</label>
                    <!-- Master hidden field — always submitted with the form -->
                    <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($edit_data['image_url']); ?>">
                    <div class="img-picker-wrap" id="blogImgPicker">
                        <div class="img-picker-tabs">
                            <div class="img-picker-tab active" data-tab="url">🔗 Paste URL</div>
                            <div class="img-picker-tab" data-tab="upload">⬆ Upload File</div>
                        </div>
                        <!-- URL panel -->
                        <div class="img-picker-panel active" data-panel="url">
                            <input type="text" data-role="url-input" class="form-control" placeholder="https://images.unsplash.com/..." style="margin-top:0.5rem;"
                                onchange="document.querySelector('[name=image_url]').value=this.value;">
                        </div>
                        <!-- Upload panel -->
                        <div class="img-picker-panel" data-panel="upload">
                            <div class="img-drop-zone" data-role="drop-zone">
                                <input type="file" data-role="file-input" accept="image/jpeg,image/png,image/webp,image/gif">
                                <div class="img-drop-zone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <p>Drag & drop or <span>browse</span> your computer</p>
                                <p style="font-size:0.78rem; margin-top:0.3rem;">JPG, PNG, WebP · Max 5 MB</p>
                            </div>
                            <div class="img-upload-progress" data-role="progress">
                                <div class="spinner"></div> Uploading…
                            </div>
                        </div>
                        <!-- Shared preview -->
                        <div class="img-preview-box" data-role="preview-box">
                            <img data-role="preview-img" src="" alt="Preview">
                            <div class="img-preview-info"><p data-role="preview-txt"></p></div>
                            <button type="button" class="img-clear-btn" data-role="clear-btn">✕ Remove</button>
                        </div>
                        <p class="img-error-msg" data-role="err-msg"></p>
                    </div>
                    <script>initImagePicker({ wrapperId:'blogImgPicker', hiddenName:'image_url', uploadUrl:'upload_image.php' });</script>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Read Time</label>
                    <input type="text" name="read_time" class="form-control" value="<?php echo htmlspecialchars($edit_data['read_time']); ?>" placeholder="5 min read" required>
                </div>
            </div>

            <div class="form-group">
                <label>Article Summary / Excerpt <small style="color:#64748b;font-weight:400;">(shown on listing cards)</small></label>
                <textarea name="excerpt" class="form-control" rows="3" required><?php echo htmlspecialchars($edit_data['excerpt']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Full Article Content <small style="color:#64748b;font-weight:400;">(HTML supported — h2, h3, p, ul, ol, blockquote, strong, etc. Leave blank to auto-generate from excerpt.)</small></label>
                <textarea name="content" class="form-control" rows="14" placeholder="<h2>Section Heading</h2>&#10;<p>Your paragraph here...</p>"><?php echo htmlspecialchars($edit_data['content'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem;">Publish Article</button>
            <?php if($edit_id > 0): ?>
                <a href="manage_blogs.php" style="margin-left: 1rem; color: #a855f7;">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Article Title</th>
                <th>Category</th>
                <th>Posted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM blogs ORDER BY id DESC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td><img src='".htmlspecialchars($row['image_url'])."' style='width: 70px; height: 50px; object-fit: cover; border-radius:8px; display:block;' onerror=\"this.src='https://via.placeholder.com/70x50';\"></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['title'])."</td>
                        <td><span class='badge read'>".htmlspecialchars($row['category'])."</span></td>
                        <td>".htmlspecialchars($row['date_published'])."</td>
                        <td>
                            <a href='manage_blogs.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_blogs.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure you want to delete this specific article?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No blog articles published yet! Write one above.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
