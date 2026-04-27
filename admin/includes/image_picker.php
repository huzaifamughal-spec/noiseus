<style>
/* ── Image Picker Widget ─────────────────────────────────── */
.img-picker-wrap {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 1.2rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
}
.img-picker-tabs {
    display: flex;
    gap: 0.5rem;
    background: rgba(0,0,0,0.25);
    border-radius: 8px;
    padding: 4px;
    width: fit-content;
}
.img-picker-tab {
    padding: 0.35rem 1rem;
    border-radius: 6px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    cursor: pointer;
    color: #64748b;
    transition: all 0.2s ease;
    user-select: none;
}
.img-picker-tab.active {
    background: linear-gradient(135deg, #a855f7, #3b82f6);
    color: #fff;
    box-shadow: 0 2px 10px rgba(168,85,247,0.4);
}
.img-picker-panel { display: none; }
.img-picker-panel.active { display: block; }

.img-drop-zone {
    border: 2px dashed rgba(168,85,247,0.4);
    border-radius: 10px;
    padding: 2rem 1rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
    position: relative;
}
.img-drop-zone:hover, .img-drop-zone.drag-over {
    border-color: #a855f7;
    background: rgba(168,85,247,0.06);
}
.img-drop-zone input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}
.img-drop-zone-icon { font-size: 2rem; color: #a855f7; margin-bottom: 0.5rem; }
.img-drop-zone p { color: #64748b; font-size: 0.9rem; margin: 0; }
.img-drop-zone p span { color: #a855f7; font-weight: 700; }

.img-upload-progress {
    display: none;
    align-items: center;
    gap: 0.7rem;
    font-size: 0.88rem;
    color: #a855f7;
}
.img-upload-progress .spinner {
    width: 18px; height: 18px;
    border: 2px solid rgba(168,85,247,0.3);
    border-top-color: #a855f7;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.img-preview-box {
    display: none;
    align-items: center;
    gap: 1rem;
    background: rgba(168,85,247,0.07);
    border: 1px solid rgba(168,85,247,0.25);
    border-radius: 10px;
    padding: 0.8rem 1rem;
}
.img-preview-box img {
    width: 72px;
    height: 52px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.1);
}
.img-preview-box .img-preview-info { flex: 1; }
.img-preview-box .img-preview-info p { margin: 0; color: #c084fc; font-size: 0.85rem; font-weight: 600; word-break: break-all; }
.img-preview-box .img-clear-btn {
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.3);
    color: #f87171;
    padding: 0.3rem 0.7rem;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 700;
    transition: all 0.2s;
}
.img-clear-btn:hover { background: rgba(239,68,68,0.25); }
.img-error-msg { color: #f87171; font-size: 0.85rem; display: none; }
</style>

<script>
/**
 * initImagePicker(config)
 * config = {
 *   wrapperId    : ID of the .img-picker-wrap container,
 *   urlInputName : name of the hidden <input> that stores final URL,
 *   uploadUrl    : path to upload_image.php,
 *   accept       : e.g. 'image/jpeg,image/png'
 * }
 */
function initImagePicker(config) {
    const wrap      = document.getElementById(config.wrapperId);
    if (!wrap) return;

    const urlInput   = wrap.querySelector('[data-role="url-input"]');
    const fileInput  = wrap.querySelector('[data-role="file-input"]');
    const dropZone   = wrap.querySelector('[data-role="drop-zone"]');
    const progress   = wrap.querySelector('[data-role="progress"]');
    const previewBox = wrap.querySelector('[data-role="preview-box"]');
    const previewImg = wrap.querySelector('[data-role="preview-img"]');
    const previewTxt = wrap.querySelector('[data-role="preview-txt"]');
    const clearBtn   = wrap.querySelector('[data-role="clear-btn"]');
    const errMsg     = wrap.querySelector('[data-role="err-msg"]');
    const tabs       = wrap.querySelectorAll('.img-picker-tab');
    const panels     = wrap.querySelectorAll('.img-picker-panel');

    // Tab switching
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            wrap.querySelector('[data-panel="' + tab.dataset.tab + '"]').classList.add('active');
        });
    });

    // URL tab: live preview on blur
    urlInput && urlInput.addEventListener('input', () => {
        const v = urlInput.value.trim();
        if (v) showPreview(v, 'URL image'); else hidePreview();
    });

    // File drag-over highlight
    dropZone && dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    dropZone && dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
    dropZone && dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        if (e.dataTransfer.files[0]) uploadFile(e.dataTransfer.files[0]);
    });

    fileInput && fileInput.addEventListener('change', () => {
        if (fileInput.files[0]) uploadFile(fileInput.files[0]);
    });

    clearBtn && clearBtn.addEventListener('click', () => {
        hidePreview();
        if (urlInput) urlInput.value = '';
        if (fileInput) fileInput.value = '';
        // Clear the hidden master input too
        const hidden = document.querySelector('[name="' + config.hiddenName + '"]');
        if (hidden) hidden.value = '';
    });

    function uploadFile(file) {
        if (file.size > 5 * 1024 * 1024) { showError('File must be under 5 MB.'); return; }
        const allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        if (!allowed.includes(file.type)) { showError('Only JPG, PNG, WebP, GIF allowed.'); return; }

        hidePreview(); hideError();
        progress.style.display = 'flex';
        dropZone.style.display = 'none';

        const fd = new FormData();
        fd.append('admin_image', file);
        fetch(config.uploadUrl, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                progress.style.display = 'none';
                if (data.success) {
                    // Populate master hidden field
                    const hidden = document.querySelector('[name="' + config.hiddenName + '"]');
                    if (hidden) hidden.value = data.url;
                    showPreview(data.url, file.name);
                } else {
                    dropZone.style.display = '';
                    showError(data.error || 'Upload failed.');
                }
            })
            .catch(() => {
                progress.style.display = 'none';
                dropZone.style.display = '';
                showError('Network error. Try again.');
            });
    }

    function showPreview(url, name) {
        previewImg.src = url;
        previewTxt.textContent = name;
        previewBox.style.display = 'flex';
        dropZone && (dropZone.style.display = 'none');
    }
    function hidePreview() {
        previewBox.style.display = 'none';
        dropZone && (dropZone.style.display = '');
    }
    function showError(msg) { errMsg.textContent = msg; errMsg.style.display = 'block'; }
    function hideError()    { errMsg.style.display = 'none'; }

    // Init preview if there's already a value
    const existingHidden = document.querySelector('[name="' + config.hiddenName + '"]');
    if (existingHidden && existingHidden.value) showPreview(existingHidden.value, 'Current image');
}
</script>
