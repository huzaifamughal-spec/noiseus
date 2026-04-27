<?php require_once 'includes/admin_header.php'; require_once 'includes/image_picker.php';

// Check if table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255),
    category VARCHAR(100),
    client_name VARCHAR(255),
    timeline VARCHAR(100),
    image_url VARCHAR(500),
    gallery_images TEXT,
    challenge TEXT,
    solution TEXT,
    results TEXT,
    date_added VARCHAR(100)
)");

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM portfolio WHERE id = $del");
    header("Location: manage_portfolio.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $timeline = mysqli_real_escape_string($conn, $_POST['timeline']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    $gallery_images = mysqli_real_escape_string($conn, $_POST['gallery_images']);
    $challenge = mysqli_real_escape_string($conn, $_POST['challenge']);
    $solution = mysqli_real_escape_string($conn, $_POST['solution']);
    $results = mysqli_real_escape_string($conn, $_POST['results']);
    $date_added = date('M j, Y');
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE portfolio SET project_name='$project_name', category='$category', client_name='$client_name', timeline='$timeline', image_url='$image_url', gallery_images='$gallery_images', challenge='$challenge', solution='$solution', results='$results' WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO portfolio (project_name, category, client_name, timeline, image_url, gallery_images, challenge, solution, results, date_added) VALUES ('$project_name', '$category', '$client_name', '$timeline', '$image_url', '$gallery_images', '$challenge', '$solution', '$results', '$date_added')");
    }
    header("Location: manage_portfolio.php?msg=saved");
    exit;
}

$edit_data = [
    'project_name'=>'', 'category'=>'', 'client_name'=>'', 'timeline'=>'', 
    'image_url'=>'', 'gallery_images'=>'', 'challenge'=>'', 'solution'=>'', 'results'=>''
];
if($edit_id > 0){
    $res = mysqli_query($conn, "SELECT * FROM portfolio WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>
<div class="page-header">
    <h1>Portfolio & Case Studies Data</h1>
</div>

<div class="card-grid" style="grid-template-columns: 1fr;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Portfolio Project" : "Add New Project"; ?>
        </h2>
        <form action="manage_portfolio.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Project Title / Name</label>
                    <input type="text" name="project_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['project_name']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Category Tag (e.g. Web Design)</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_data['category']); ?>" required>
                </div>
            </div>

            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Client Name</label>
                    <input type="text" name="client_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['client_name']); ?>" placeholder="e.g. Acme Corp">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Timeline</label>
                    <input type="text" name="timeline" class="form-control" value="<?php echo htmlspecialchars($edit_data['timeline']); ?>" placeholder="e.g. Jan 2026 - Mar 2026">
                </div>
            </div>
            
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Cover Image</label>
                    <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($edit_data['image_url']); ?>">
                    <div class="img-picker-wrap" id="portCoverPicker">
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
                    <script>initImagePicker({ wrapperId:'portCoverPicker', hiddenName:'image_url', uploadUrl:'upload_image.php' });</script>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Gallery Images <small style="color:#64748b;font-weight:400;">(upload one at a time — URLs are appended automatically)</small></label>
                    <input type="text" name="gallery_images" id="galleryImagesInput" class="form-control" value="<?php echo htmlspecialchars($edit_data['gallery_images']); ?>" placeholder="url1,url2,url3" style="margin-bottom:0.7rem;">
                    <!-- One-shot uploader that appends to the text field above -->
                    <div class="img-picker-wrap" id="portGalleryPicker">
                        <div class="img-picker-tabs">
                            <div class="img-picker-tab active" data-tab="upload">⬆ Upload & Append</div>
                        </div>
                        <div class="img-picker-panel active" data-panel="upload">
                            <div class="img-drop-zone" data-role="drop-zone">
                                <input type="file" data-role="file-input" accept="image/jpeg,image/png,image/webp,image/gif">
                                <div class="img-drop-zone-icon"><i class="fa-solid fa-images"></i></div>
                                <p>Upload gallery image — <span>browse</span></p>
                                <p style="font-size:0.78rem;margin-top:0.3rem;">Uploaded URL will be appended to the field above</p>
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
                    <script>
                    // Gallery uploader — appends new URL to comma list
                    (function(){
                        const wrap = document.getElementById('portGalleryPicker');
                        if(!wrap) return;
                        const fileInput = wrap.querySelector('[data-role="file-input"]');
                        const dropZone  = wrap.querySelector('[data-role="drop-zone"]');
                        const progress  = wrap.querySelector('[data-role="progress"]');
                        const previewBox= wrap.querySelector('[data-role="preview-box"]');
                        const previewImg= wrap.querySelector('[data-role="preview-img"]');
                        const previewTxt= wrap.querySelector('[data-role="preview-txt"]');
                        const clearBtn  = wrap.querySelector('[data-role="clear-btn"]');
                        const errMsg    = wrap.querySelector('[data-role="err-msg"]');
                        const textField = document.getElementById('galleryImagesInput');

                        function appendUrl(url){
                            const cur = textField.value.trim();
                            textField.value = cur ? cur + ',' + url : url;
                            previewImg.src = url; previewTxt.textContent = url;
                            previewBox.style.display='flex'; dropZone.style.display='none';
                        }
                        function upload(file){
                            if(file.size>5*1024*1024){errMsg.textContent='Max 5 MB';errMsg.style.display='block';return;}
                            errMsg.style.display='none';
                            progress.style.display='flex'; dropZone.style.display='none';
                            const fd=new FormData(); fd.append('admin_image',file);
                            fetch('upload_image.php',{method:'POST',body:fd})
                                .then(r=>r.json()).then(d=>{
                                    progress.style.display='none';
                                    if(d.success) appendUrl(d.url);
                                    else{dropZone.style.display='';errMsg.textContent=d.error;errMsg.style.display='block';}
                                }).catch(()=>{progress.style.display='none';dropZone.style.display='';errMsg.textContent='Upload failed';errMsg.style.display='block';});
                        }
                        fileInput.addEventListener('change',()=>{if(fileInput.files[0])upload(fileInput.files[0]);});
                        dropZone.addEventListener('dragover',e=>{e.preventDefault();dropZone.classList.add('drag-over');});
                        dropZone.addEventListener('dragleave',()=>dropZone.classList.remove('drag-over'));
                        dropZone.addEventListener('drop',e=>{e.preventDefault();dropZone.classList.remove('drag-over');if(e.dataTransfer.files[0])upload(e.dataTransfer.files[0]);});
                        clearBtn.addEventListener('click',()=>{previewBox.style.display='none';dropZone.style.display='';fileInput.value='';});
                    })();
                    </script>
                </div>
            </div>

            <div class="form-group">
                <label>The Challenge</label>
                <textarea name="challenge" class="form-control" rows="3"><?php echo htmlspecialchars($edit_data['challenge']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Our Solution</label>
                <textarea name="solution" class="form-control" rows="4"><?php echo htmlspecialchars($edit_data['solution']); ?></textarea>
            </div>

            <div class="form-group">
                <label>The Results</label>
                <textarea name="results" class="form-control" rows="3"><?php echo htmlspecialchars($edit_data['results']); ?></textarea>
            </div>
            
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem;">Save Project Asset</button>
            <?php if($edit_id > 0): ?>
                <a href="manage_portfolio.php" style="margin-left: 1rem; color: #a855f7;">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Project Name</th>
                <th>Category Tag</th>
                <th>Date Added</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM portfolio ORDER BY id DESC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td><img src='".htmlspecialchars($row['image_url'])."' style='width: 70px; height: 50px; object-fit: cover; border-radius:8px; display:block;' onerror=\"this.src='https://via.placeholder.com/70x50';\"></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['project_name'])."</td>
                        <td><span class='badge read'>".htmlspecialchars($row['category'])."</span></td>
                        <td>".htmlspecialchars($row['date_added'])."</td>
                        <td>
                            <a href='manage_portfolio.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_portfolio.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No projects found! Please add one above.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
