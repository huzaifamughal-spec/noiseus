<?php
require_once '../includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: blog.php'); exit;
}
$id  = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");
if (!$res || mysqli_num_rows($res) === 0) {
    header('Location: blog.php'); exit;
}
$post = mysqli_fetch_assoc($res);

$title     = htmlspecialchars($post['title']);
$category  = htmlspecialchars($post['category']);
$image_url = htmlspecialchars($post['image_url']);
$read_time = htmlspecialchars($post['read_time']);
$date_pub  = htmlspecialchars($post['date_published']);
$excerpt   = htmlspecialchars($post['excerpt']);

// ── Build content: if DB is empty, auto-generate AND persist it ───────────
if (!empty(trim($post['content']))) {
    $content = $post['content'];
} else {
    $cat_label = htmlspecialchars($post['category']);
    $exc_safe  = htmlspecialchars($post['excerpt']);

    $stats_html  = "<div class='bp-stats'>";
    $stats_html .= "<div class='bp-stat-card'><h3>3.2x</h3><p>Avg. ROI Multiplier</p></div>";
    $stats_html .= "<div class='bp-stat-card'><h3>68%</h3><p>Reduction in CAC</p></div>";
    $stats_html .= "<div class='bp-stat-card'><h3>91%</h3><p>Client Retention Rate</p></div>";
    $stats_html .= "</div>";

    $content = "
<h2>Understanding the Landscape</h2>
<p>In today's fast-moving digital world, staying ahead in <strong>{$cat_label}</strong> requires both strategic clarity and tactical execution. The brands that thrive aren't just the ones with the biggest budgets — they're the ones who understand their audience deeply and act on data with precision.</p>
<p>This article breaks down the key principles we've observed across hundreds of campaigns, distilling them into actionable insights you can apply to your own brand strategy today.</p>

<h2>The Core Challenge</h2>
<p>{$exc_safe}</p>
<p>The problem most businesses face isn't a lack of effort — it's a lack of the right framework. Without a clear system for measuring what actually moves the needle, even the best-intentioned campaigns can fall flat. The first step is always diagnosis: understanding exactly where the gap lies between where you are and where you need to be.</p>

<blockquote>\"Strategy without data is just guessing. But data without strategy is just noise.\"</blockquote>

<h2>What the Data Tells Us</h2>
<p>Across our client portfolio, we consistently see three patterns that separate high-performing brands from those stuck in plateau:</p>
<ul>
    <li><strong>Clarity of positioning</strong> — knowing exactly who you are for and who you are not</li>
    <li><strong>Consistency of execution</strong> — showing up with the right message across every touchpoint</li>
    <li><strong>Commitment to iteration</strong> — treating every campaign as a learning opportunity, not just a spend</li>
</ul>
<p>These aren't revolutionary ideas. But they are executed remarkably rarely, and that gap is where competitive advantage lives.</p>

<h2>Key Metrics to Watch</h2>
{$stats_html}

<h2>How to Apply This to Your Brand</h2>
<p>The good news is that these principles are immediately actionable regardless of your company's size or budget. Here's a practical starting framework our team uses at Noiseus:</p>
<ol>
    <li><strong>Audit your current messaging</strong> — Does it speak to your ideal customer's real pain point, or is it about you?</li>
    <li><strong>Pick one core channel</strong> — Master it completely before expanding your reach.</li>
    <li><strong>Set a 90-day experiment</strong> — Define what success looks like before you start, then measure honestly.</li>
    <li><strong>Review and recalibrate</strong> — Build a monthly review cadence into your operations from day one.</li>
</ol>
<p>None of this requires a massive agency budget. It requires disciplined thinking, a clear feedback loop, and the willingness to change course when the data demands it.</p>

<h2>Final Thoughts</h2>
<p>The brands that win in {$cat_label} aren't the ones with the most resources — they're the ones with the clearest thinking. If you take nothing else from this article, take this: <strong>clarity beats complexity, every single time.</strong></p>
<p>If you'd like to explore how Noiseus can help you build this kind of strategic clarity for your brand, we'd love to have that conversation.</p>
";

    // ── Auto-save to DB so admin sees it immediately ──────────────────────
    $safe_content = mysqli_real_escape_string($conn, $content);
    mysqli_query($conn, "UPDATE blogs SET content='$safe_content' WHERE id=$id");
}

// Fetch related posts (same category, different id, limit 3)
$cat_esc  = mysqli_real_escape_string($conn, $post['category']);
$rel_res  = mysqli_query($conn, "SELECT id, title, image_url, date_published, read_time FROM blogs WHERE category='$cat_esc' AND id != $id ORDER BY id DESC LIMIT 3");
$related  = [];
if ($rel_res && mysqli_num_rows($rel_res) > 0) {
    while ($r = mysqli_fetch_assoc($rel_res)) $related[] = $r;
}
// Estimate reading time if not set
$word_count = str_word_count(strip_tags($content));
$est_read   = !empty($read_time) ? $read_time : max(1, round($word_count / 200)) . ' min read';
?>

<style>
/* ── Blog Post Page ──────────────────────────────────── */
.bp-page { background: #050810; }

/* Hero */
.bp-hero {
    position: relative;
    min-height: 75vh;
    display: flex;
    align-items: flex-end;
    padding-top: 120px;
    padding-bottom: 0;
    overflow: hidden;
}
.bp-hero-bg {
    position: absolute;
    inset: 0;
    height: 120%;
    background: url('<?php echo $image_url; ?>') center/cover no-repeat;
    z-index: 0;
    transform: translateY(0);
}
.bp-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top,
        #050810 0%,
        rgba(5,8,16,0.55) 55%,
        rgba(5,8,16,0.1) 100%);
    z-index: 1;
}
.bp-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 900px;
    margin: 0 auto;
    padding: 0 2rem 4rem;
    width: 100%;
    animation: bpSlideUp 1s cubic-bezier(0.16,1,0.3,1) forwards;
}
@keyframes bpSlideUp {
    from { opacity:0; transform:translateY(40px); }
    to   { opacity:1; transform:translateY(0); }
}
.bp-cat-tag {
    display: inline-block;
    background: rgba(168,85,247,0.2);
    border: 1px solid rgba(168,85,247,0.5);
    color: #c084fc;
    padding: 0.4rem 1.1rem;
    border-radius: 50px;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 1.2rem;
}
.bp-title {
    font-size: clamp(2.2rem, 5vw, 3.8rem);
    font-weight: 900;
    color: #fff;
    line-height: 1.15;
    margin-bottom: 1.5rem;
    text-shadow: 0 4px 30px rgba(0,0,0,0.5);
}
.bp-meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
}
.bp-meta-row .bpm-item {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    color: #94a3b8;
    font-size: 0.95rem;
}
.bp-meta-row .bpm-item i { color: #a855f7; }
.bp-share-btn {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(168,85,247,0.1);
    border: 1px solid rgba(168,85,247,0.3);
    color: #c084fc;
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
}
.bp-share-btn:hover { background: rgba(168,85,247,0.25); }

/* Body layout */
.bp-body {
    max-width: 900px;
    margin: 0 auto;
    padding: 4rem 2rem 0;
}

/* Excerpt pull-quote */
.bp-pullquote {
    position: relative;
    margin: 0 0 3rem;
    padding: 2rem 2.5rem;
    border-radius: 20px;
    background: rgba(168,85,247,0.06);
    border-left: 4px solid #a855f7;
    font-size: 1.25rem;
    color: #e2e8f0;
    line-height: 1.7;
    font-style: italic;
    animation: bpSlideUp 1s 0.2s cubic-bezier(0.16,1,0.3,1) both;
}
.bp-pullquote::before {
    content: '\201C';
    position: absolute;
    top: -0.5rem; left: 1.5rem;
    font-size: 5rem;
    color: rgba(168,85,247,0.25);
    font-family: Georgia, serif;
    line-height: 1;
}

/* Progress reading bar */
#bp-progress-bar {
    position: fixed;
    top: 0; left: 0;
    height: 3px;
    background: linear-gradient(90deg, #a855f7, #3b82f6, #ec4899);
    z-index: 9999;
    width: 0%;
    transition: width 0.1s linear;
}

/* Article content */
.bp-content {
    color: #cbd5e1;
    font-size: 1.1rem;
    line-height: 1.9;
}
.bp-content h2 {
    font-size: 1.9rem;
    font-weight: 800;
    color: #fff;
    margin: 3rem 0 1rem;
    padding-bottom: 0.8rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
.bp-content h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: #e2e8f0;
    margin: 2rem 0 0.8rem;
}
.bp-content p { margin-bottom: 1.5rem; }
.bp-content ul, .bp-content ol {
    padding-left: 1.5rem;
    margin-bottom: 1.5rem;
}
.bp-content li { margin-bottom: 0.6rem; }
.bp-content strong { color: #fff; }
.bp-content a { color: #a855f7; text-decoration: underline; }
.bp-content blockquote {
    border-left: 3px solid #a855f7;
    padding: 1rem 1.5rem;
    margin: 2rem 0;
    background: rgba(168,85,247,0.05);
    border-radius: 0 12px 12px 0;
    color: #e2e8f0;
    font-style: italic;
}
.bp-content img {
    width: 100%;
    border-radius: 16px;
    margin: 2rem 0;
}

/* Key stat callout cards */
.bp-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1.5rem;
    margin: 3rem 0;
}
.bp-stat-card {
    padding: 1.8rem;
    border-radius: 20px;
    background: rgba(10,12,25,0.7);
    border: 1px solid rgba(168,85,247,0.25);
    text-align: center;
    position: relative;
    overflow: hidden;
}
.bp-stat-card::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 20px;
    padding: 1px;
    background: linear-gradient(135deg, #a855f7, #3b82f6);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask-composite: exclude;
    -webkit-mask-composite: xor;
}
.bp-stat-card h3 {
    font-size: 2.2rem;
    font-weight: 900;
    background: linear-gradient(90deg,#a855f7,#3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 0.4rem;
}
.bp-stat-card p { color: #64748b; font-size: 0.88rem; text-transform: uppercase; letter-spacing: 1px; margin: 0; }

/* Divider */
.bp-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(168,85,247,0.3), transparent);
    margin: 3.5rem 0;
}

/* Author / Tags footer */
.bp-footer-row {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin: 3rem 0;
}
.bp-tag {
    display: inline-block;
    background: rgba(168,85,247,0.1);
    border: 1px solid rgba(168,85,247,0.25);
    color: #a855f7;
    padding: 0.3rem 0.9rem;
    border-radius: 50px;
    font-size: 0.82rem;
    font-weight: 700;
}

/* Share strip */
.bp-share-strip {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1.5rem 2rem;
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
    margin-bottom: 4rem;
}
.bp-share-strip span { color: #64748b; font-size: 0.9rem; font-weight: 600; margin-right: auto; }
.bp-share-ico {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.3s;
}
.bp-share-ico:hover { transform: translateY(-3px); }
.bp-si-tw { background: rgba(29,161,242,0.1); color: #1da1f2; border: 1px solid rgba(29,161,242,0.25); }
.bp-si-fb { background: rgba(24,119,242,0.1); color: #1877f2; border: 1px solid rgba(24,119,242,0.25); }
.bp-si-li { background: rgba(0,119,181,0.1); color: #0077b5; border: 1px solid rgba(0,119,181,0.25); }
.bp-si-cp { background: rgba(168,85,247,0.1); color: #a855f7; border: 1px solid rgba(168,85,247,0.25); }
.bp-si-cp:hover { background: rgba(168,85,247,0.2); }

/* Related posts */
.bp-related { padding: 0 2rem 6rem; max-width: 900px; margin: 0 auto; }
.bp-related h2 {
    font-size: 1.7rem; font-weight: 800; color: #fff;
    margin-bottom: 2rem;
    padding-bottom: 0.8rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
.bp-related-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; }
.bp-rel-card {
    border-radius: 16px;
    overflow: hidden;
    background: rgba(10,12,25,0.8);
    border: 1px solid rgba(255,255,255,0.06);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    text-decoration: none;
    display: block;
}
.bp-rel-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
.bp-rel-card img { width: 100%; height: 160px; object-fit: cover; display: block; }
.bp-rel-info { padding: 1.2rem; }
.bp-rel-info .bp-rel-meta { color: #64748b; font-size: 0.82rem; margin-bottom: 0.5rem; }
.bp-rel-info h3 { color: #fff; font-size: 1rem; font-weight: 700; line-height: 1.4; margin: 0; }

/* CTA */
.bp-cta {
    position: relative;
    text-align: center;
    padding: 7rem 2rem;
    overflow: hidden;
    border-top: 1px solid rgba(168,85,247,0.15);
}
.bp-cta::before { content:''; position:absolute; width:600px;height:600px;border-radius:50%;
    background:radial-gradient(circle,rgba(168,85,247,0.2) 0%,transparent 70%);
    top:-200px;left:50%;transform:translateX(-50%); pointer-events:none; }
.bp-cta-inner { position:relative; z-index:2; max-width:700px; margin:0 auto; }
.bp-cta-badge { display:inline-block; background:rgba(168,85,247,0.1); border:1px solid rgba(168,85,247,0.3); color:#c084fc; padding:0.4rem 1.2rem; border-radius:50px; font-size:0.8rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; margin-bottom:1.2rem; }
.bp-cta h2 { font-size:clamp(2rem,4vw,3rem); font-weight:900; color:#fff; margin-bottom:1rem; }
.bp-cta h2 span { background:linear-gradient(90deg,#a855f7,#3b82f6,#ec4899); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.bp-cta p { color:#94a3b8; font-size:1.05rem; margin-bottom:2.5rem; }
.bp-cta-btn {
    display:inline-flex; align-items:center; gap:0.8rem;
    padding:1.1rem 2.8rem; border-radius:50px; font-size:1rem; font-weight:800;
    color:#fff; text-decoration:none;
    background:linear-gradient(135deg,#a855f7 0%,#3b82f6 50%,#ec4899 100%);
    background-size:200% 200%; animation:btnGrad 4s ease infinite;
    box-shadow:0 0 30px rgba(168,85,247,0.5);
    transition: transform 0.3s, box-shadow 0.3s;
}
.bp-cta-btn:hover { transform:translateY(-4px) scale(1.04); box-shadow:0 0 55px rgba(168,85,247,0.8); }
.bp-cta-btn i { transition: transform 0.3s; }
.bp-cta-btn:hover i { transform: translateX(6px); }
@keyframes btnGrad {
    0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%}
}

/* Scroll reveal */
.bp-reveal { opacity:0; transform:translateY(36px); transition: opacity 0.8s cubic-bezier(0.16,1,0.3,1), transform 0.8s cubic-bezier(0.16,1,0.3,1); }
.bp-reveal.visible { opacity:1; transform:translateY(0); }
</style>

<!-- Reading progress bar -->
<div id="bp-progress-bar"></div>

<div class="bp-page">

<!-- ══ HERO ══════════════════════════════════════════════ -->
<section class="bp-hero">
    <div class="bp-hero-bg" id="bpParallax"></div>
    <div class="bp-hero-overlay"></div>
    <div class="bp-hero-inner">
        <span class="bp-cat-tag"><?php echo $category; ?></span>
        <h1 class="bp-title"><?php echo $title; ?></h1>
        <div class="bp-meta-row">
            <span class="bpm-item"><i class="fa-regular fa-calendar"></i> <?php echo $date_pub; ?></span>
            <span class="bpm-item"><i class="fa-regular fa-clock"></i> <?php echo $est_read; ?></span>
            <span class="bpm-item"><i class="fa-regular fa-eye"></i> Article</span>
            <button class="bp-share-btn" onclick="copyLink()">
                <i class="fa-solid fa-share-nodes"></i> Share
            </button>
        </div>
    </div>
</section>

<!-- ══ ARTICLE BODY ══════════════════════════════════════ -->
<div class="bp-body">

    <!-- Pull-quote / Excerpt -->
    <blockquote class="bp-pullquote"><?php echo $excerpt; ?></blockquote>

    <!-- Main Content -->
    <div class="bp-content bp-reveal">
        <?php echo $content; ?>
    </div>

    <div class="bp-divider"></div>

    <!-- Tags -->
    <div class="bp-footer-row bp-reveal">
        <span class="bp-tag"><?php echo $category; ?></span>
        <span class="bp-tag">Digital Strategy</span>
        <span class="bp-tag">Growth</span>
        <span class="bp-tag">Noiseus Insights</span>
    </div>

    <!-- Share Strip -->
    <div class="bp-share-strip bp-reveal">
        <span><i class="fa-solid fa-share-nodes" style="color:#a855f7;"></i> &nbsp;Share this article</span>
        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($title . ' — ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="bp-share-ico bp-si-tw" title="Share on X/Twitter"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="bp-share-ico bp-si-fb" title="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&title=<?php echo urlencode($title); ?>" target="_blank" class="bp-share-ico bp-si-li" title="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <button class="bp-share-ico bp-si-cp" onclick="copyLink()" title="Copy link"><i class="fa-solid fa-link"></i></button>
    </div>

</div>

<!-- ══ RELATED POSTS ═════════════════════════════════════ -->
<?php if (!empty($related)): ?>
<div class="bp-related bp-reveal">
    <h2>More in <span style="color:#a855f7;"><?php echo $category; ?></span></h2>
    <div class="bp-related-grid">
        <?php foreach ($related as $r): ?>
        <a href="blog_post.php?id=<?php echo $r['id']; ?>" class="bp-rel-card">
            <img src="<?php echo htmlspecialchars($r['image_url']); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=600&auto=format&fit=crop';">
            <div class="bp-rel-info">
                <div class="bp-rel-meta"><?php echo htmlspecialchars($r['date_published']); ?> &bull; <?php echo htmlspecialchars($r['read_time']); ?></div>
                <h3><?php echo htmlspecialchars($r['title']); ?></h3>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- ══ CTA ═══════════════════════════════════════════════ -->
<div class="bp-cta bp-reveal">
    <div class="bp-cta-inner">
        <div class="bp-cta-badge">Ready to Grow?</div>
        <h2>Let's Build Your <span>Success Story</span></h2>
        <p>Every brand has a breakthrough moment waiting to happen. Let Noiseus engineer yours — with strategy, creativity, and data-driven precision.</p>
        <a href="contact.php" class="bp-cta-btn">Start a Project <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</div>

</div><!-- End bp-page -->

<script>
// Reading progress bar
window.addEventListener('scroll', () => {
    const docH  = document.documentElement.scrollHeight - window.innerHeight;
    const prog  = (window.scrollY / docH) * 100;
    document.getElementById('bp-progress-bar').style.width = Math.min(prog, 100) + '%';
});

// Parallax hero
window.addEventListener('scroll', () => {
    const el = document.getElementById('bpParallax');
    if (el && window.scrollY < window.innerHeight) {
        el.style.transform = `translateY(${window.scrollY * 0.35}px)`;
    }
});

// Scroll reveal
const bpObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('visible'); bpObserver.unobserve(e.target); }
    });
}, { threshold: 0.12 });
document.querySelectorAll('.bp-reveal').forEach(el => bpObserver.observe(el));

// Copy link
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        const btn = document.querySelector('.bp-share-btn');
        if (btn) { const orig = btn.innerHTML; btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!'; setTimeout(() => btn.innerHTML = orig, 2000); }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>
