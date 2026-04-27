<?php 
require_once '../includes/header.php'; 

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "<div style='text-align:center; padding: 10rem 2rem; color: #fff;'><h1>Project Not Found</h1><a href='portfolio.php' style='color:#a855f7;'>Return to Portfolio</a></div>";
    require_once '../includes/footer.php';
    exit;
}

$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM portfolio WHERE id=$id");
if(!$res || mysqli_num_rows($res) == 0){
    echo "<div style='text-align:center; padding: 10rem 2rem; color: #fff;'><h1>Project Not Found</h1><a href='portfolio.php' style='color:#a855f7;'>Return to Portfolio</a></div>";
    require_once '../includes/footer.php';
    exit;
}

$project = mysqli_fetch_assoc($res);
$title = htmlspecialchars($project['project_name']);
$category = htmlspecialchars($project['category']);
$client = htmlspecialchars($project['client_name']);
$timeline = htmlspecialchars($project['timeline']);
$image_url = htmlspecialchars($project['image_url']);
$challenge = nl2br(htmlspecialchars($project['challenge']));
$solution = nl2br(htmlspecialchars($project['solution']));
$results = nl2br(htmlspecialchars($project['results']));

$gallery_raw = trim($project['gallery_images']);
$gallery = !empty($gallery_raw) ? explode(',', $gallery_raw) : [];

?>

<style>
/* Case Study Specific Styles */
.cs-hero {
    position: relative;
    min-height: 80vh;
    display: flex;
    align-items: flex-end;
    padding-top: 120px; /* Clear the fixed header */
    padding-bottom: 4rem;
    overflow: hidden;
}

.cs-hero-bg {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 120%; /* 120 for parallax */
    background-image: url('<?php echo $image_url; ?>');
    background-size: cover;
    background-position: center;
    z-index: 0;
    transform: translateY(0);
    transition: transform 0.1s ease-out;
}

.cs-hero-overlay {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(to top, #050810 0%, rgba(5,8,16,0.3) 100%);
    z-index: 1;
}

.cs-hero-content {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
    padding: 0 2rem;
    animation: slideUpFade 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.cs-tag {
    display: inline-block;
    background: rgba(168, 85, 247, 0.2);
    color: #c084fc;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 1rem;
    border: 1px solid rgba(168, 85, 247, 0.3);
}

.cs-title {
    font-size: clamp(3rem, 5vw, 5rem);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 2rem;
    text-shadow: 0 4px 20px rgba(0,0,0,0.5);
}

.cs-meta-glass {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 2rem;
    display: flex;
    flex-wrap: wrap;
    gap: 3rem;
    transform: translateY(30px);
    opacity: 0;
    animation: slideUpFade 1s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
}

.meta-item h4 {
    color: #94a3b8;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
}

.meta-item p {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
}

.cs-body {
    max-width: 1200px;
    margin: 0 auto;
    padding: 5rem 2rem;
    display: grid;
    grid-template-columns: 1fr;
    gap: 4rem;
}

.cs-section {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.cs-section.visible {
    opacity: 1;
    transform: translateY(0);
}

.cs-section h2 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 1.5rem;
    position: relative;
    padding-bottom: 1rem;
}

.cs-section h2::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 60px;
    height: 4px;
    background: var(--gradient-primary);
    border-radius: 2px;
}

.cs-section p {
    color: #cbd5e1;
    font-size: 1.15rem;
    line-height: 1.8;
}

.cs-slider-wrap {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    margin-top: 2rem;
    background: #0a0c19;
    box-shadow: 0 0 60px rgba(168,85,247,0.15);
}

.cs-slider-track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.77, 0, 0.175, 1);
    will-change: transform;
}

.cs-slide {
    min-width: 100%;
    position: relative;
}

.cs-slide img {
    width: 100%;
    height: 520px;
    object-fit: cover;
    display: block;
}

/* Subtle gradient at bottom of each slide */
.cs-slide::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 30%;
    background: linear-gradient(to top, rgba(5,8,16,0.6), transparent);
    pointer-events: none;
}

/* Arrow buttons */
.cs-slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 54px;
    height: 54px;
    border-radius: 50%;
    border: 1.5px solid rgba(168,85,247,0.6);
    background: rgba(10,12,25,0.7);
    backdrop-filter: blur(12px);
    color: #fff;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
}
.cs-slider-arrow:hover {
    background: rgba(168,85,247,0.35);
    box-shadow: 0 0 20px rgba(168,85,247,0.6);
    transform: translateY(-50%) scale(1.1);
}
.cs-slider-arrow.prev { left: 1.5rem; }
.cs-slider-arrow.next { right: 1.5rem; }

/* Counter badge */
.cs-slider-counter {
    position: absolute;
    bottom: 1.5rem;
    right: 1.8rem;
    background: rgba(10,12,25,0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(168,85,247,0.3);
    color: #c084fc;
    font-size: 0.85rem;
    font-weight: 700;
    padding: 0.4rem 1rem;
    border-radius: 50px;
    z-index: 10;
    letter-spacing: 1px;
}

/* Dot indicators */
.cs-slider-dots {
    display: flex;
    justify-content: center;
    gap: 0.6rem;
    padding: 1.2rem 0 0.5rem;
}
.cs-slider-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: rgba(168,85,247,0.25);
    border: 1.5px solid rgba(168,85,247,0.5);
    cursor: pointer;
    transition: all 0.3s ease;
}
.cs-slider-dot.active {
    background: #a855f7;
    box-shadow: 0 0 10px rgba(168,85,247,0.8);
    width: 24px;
    border-radius: 4px;
}

.cs-cta {
    position: relative;
    text-align: center;
    padding: 8rem 2rem;
    overflow: hidden;
    border-top: 1px solid rgba(168,85,247,0.2);
}

/* Animated gradient orbs behind CTA */
.cs-cta::before,
.cs-cta::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
    animation: orbFloat 8s ease-in-out infinite;
}
.cs-cta::before {
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(168,85,247,0.35) 0%, transparent 70%);
    top: -150px; left: -100px;
}
.cs-cta::after {
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(59,130,246,0.3) 0%, transparent 70%);
    bottom: -100px; right: -80px;
    animation-delay: -4s;
}
@keyframes orbFloat {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-30px) scale(1.05); }
}

.cs-cta-inner {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
}

.cs-cta-badge {
    display: inline-block;
    background: rgba(168,85,247,0.15);
    border: 1px solid rgba(168,85,247,0.4);
    color: #c084fc;
    padding: 0.4rem 1.2rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}

.cs-cta-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    color: #fff;
    line-height: 1.15;
    margin-bottom: 1.2rem;
}

.cs-cta-title span {
    background: linear-gradient(90deg, #a855f7, #3b82f6, #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.cs-cta-sub {
    color: #94a3b8;
    font-size: 1.15rem;
    margin-bottom: 3rem;
    line-height: 1.7;
}

.cs-cta-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    flex-wrap: wrap;
    margin-bottom: 3.5rem;
    padding: 2rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 20px;
}
.cs-cta-stat h3 {
    font-size: 2.2rem;
    font-weight: 900;
    background: linear-gradient(90deg, #a855f7, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0 0 0.3rem 0;
}
.cs-cta-stat p {
    color: #64748b;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

.cs-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1.2rem 3rem;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 800;
    color: #fff;
    text-decoration: none;
    position: relative;
    background: linear-gradient(135deg, #a855f7 0%, #3b82f6 50%, #ec4899 100%);
    background-size: 200% 200%;
    animation: btnGradient 4s ease infinite;
    box-shadow: 0 0 30px rgba(168,85,247,0.5), 0 0 60px rgba(168,85,247,0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    letter-spacing: 0.5px;
}
.cs-cta-btn:hover {
    transform: translateY(-4px) scale(1.04);
    box-shadow: 0 0 50px rgba(168,85,247,0.8), 0 0 100px rgba(59,130,246,0.3);
}
.cs-cta-btn i {
    transition: transform 0.3s ease;
}
.cs-cta-btn:hover i {
    transform: translateX(6px);
}
@keyframes btnGradient {
    0%   { background-position: 0%   50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0%   50%; }
}

@media (min-width: 992px) {
    .cs-body {
        grid-template-columns: 1fr 1fr;
        gap: 6rem;
    }
    .cs-section.full-width {
        grid-column: 1 / -1;
    }
}
@keyframes slideUpFade {
    0% { opacity: 0; transform: translateY(50px); }
    100% { opacity: 1; transform: translateY(0); }
}

.cs-glass-box {
    position: relative;
    padding: 3rem;
    border-radius: 24px;
    background: rgba(10, 12, 25, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    z-index: 1;
    isolation: isolate;
}

/* Animated neon border — sits behind the box, reveals only the stroke */
.cs-glass-box::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    padding: 1.5px; /* stroke thickness */
    background: linear-gradient(90deg, #a855f7, #3b82f6, #ec4899, #a855f7);
    background-size: 300% 300%;
    animation: neonStroke 4s linear infinite;
    -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    z-index: -1;
}

@keyframes neonStroke {
    0%   { background-position: 0%   50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0%   50%; }
}
</style>

<div class="cs-page-wrapper" style="background-color: #050810;">

<!-- Hero Section -->
<section class="cs-hero">
    <div class="cs-hero-bg" id="parallax-bg"></div>
    <div class="cs-hero-overlay"></div>
    
    <div class="cs-hero-content">
        <span class="cs-tag"><?php echo $category; ?></span>
        <h1 class="cs-title"><?php echo $title; ?></h1>
        
        <div class="cs-meta-glass">
            <?php if(!empty($client)): ?>
            <div class="meta-item">
                <h4>Client</h4>
                <p><?php echo $client; ?></p>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($timeline)): ?>
            <div class="meta-item">
                <h4>Timeline</h4>
                <p><?php echo $timeline; ?></p>
            </div>
            <?php endif; ?>
            
            <div class="meta-item">
                <h4>Service</h4>
                <p><?php echo $category; ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Content Sections -->
<div class="cs-body">
    
    <?php if(!empty($challenge)): ?>
    <div class="cs-section scroll-anim cs-glass-box">
        <h2>The Challenge</h2>
        <p><?php echo $challenge; ?></p>
    </div>
    <?php endif; ?>
    
    <?php if(!empty($solution)): ?>
    <div class="cs-section scroll-anim cs-glass-box">
        <h2>Our Solution</h2>
        <p><?php echo $solution; ?></p>
    </div>
    <?php endif; ?>

    <?php if(!empty($results)): ?>
    <div class="cs-section full-width scroll-anim cs-glass-box" style="text-align: center;">
        <h2 style="display:inline-block;">The Impact</h2>
        <p style="font-size: 1.5rem; color: #fff; max-width: 800px; margin: 0 auto; line-height: 1.6;"><?php echo $results; ?></p>
    </div>
    <?php endif; ?>

    <?php if(!empty($gallery)): ?>
    <?php
        // Build the gallery array including the main cover as slide 0
        $all_slides = array_filter(array_map('trim', $gallery));
        $slide_count = count($all_slides);
    ?>
    <div class="cs-section full-width scroll-anim">
        <h2>Project Gallery</h2>
        <div class="cs-slider-wrap" id="gallerySlider">
            <!-- Slides -->
            <div class="cs-slider-track" id="sliderTrack">
                <?php foreach($all_slides as $imgUrl): ?>
                <div class="cs-slide">
                    <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="Gallery Image" onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1200&auto=format&fit=crop';">
                </div>
                <?php endforeach; ?>
            </div>

            <?php if($slide_count > 1): ?>
            <!-- Arrows -->
            <button class="cs-slider-arrow prev" id="sliderPrev" aria-label="Previous">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button class="cs-slider-arrow next" id="sliderNext" aria-label="Next">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <!-- Counter -->
            <div class="cs-slider-counter">
                <span id="sliderCurrent">1</span> / <?php echo $slide_count; ?>
            </div>

            <!-- Dots -->
            <div class="cs-slider-dots" id="sliderDots">
                <?php for($d = 0; $d < $slide_count; $d++): ?>
                <div class="cs-slider-dot <?php echo $d === 0 ? 'active' : ''; ?>" data-index="<?php echo $d; ?>"></div>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
</div>

<!-- Bottom CTA -->
<div class="cs-cta scroll-anim">
    <div class="cs-cta-inner">
        <div class="cs-cta-badge">Let's Work Together</div>
        <h2 class="cs-cta-title">Ready for <span>Similar Results?</span></h2>
        <p class="cs-cta-sub">Join the brands that chose growth over guesswork. Let's engineer a strategy that actually delivers for your business.</p>
        
        <div class="cs-cta-stats">
            <div class="cs-cta-stat"><h3>340%</h3><p>Avg. Traffic Increase</p></div>
            <div class="cs-cta-stat"><h3>4.8x</h3><p>Avg. ROAS</p></div>
            <div class="cs-cta-stat"><h3>85%</h3><p>Client Retention</p></div>
        </div>

        <a href="contact.php" class="cs-cta-btn">
            Start a Project <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>

</div> <!-- End wrapper -->

<script>
// Parallax Effect
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const parallaxBg = document.getElementById('parallax-bg');
    if(parallaxBg && scrolled < window.innerHeight) {
        parallaxBg.style.transform = `translateY(${scrolled * 0.4}px)`;
    }
});

// Scroll Reveal Animation
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15
};

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.querySelectorAll('.scroll-anim').forEach(el => {
    observer.observe(el);
});

// Gallery Slider
(function() {
    const track   = document.getElementById('sliderTrack');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    const counter = document.getElementById('sliderCurrent');
    const dotsWrap= document.getElementById('sliderDots');

    if (!track) return; // no gallery on this page

    const slides = track.querySelectorAll('.cs-slide');
    const total  = slides.length;
    let current  = 0;
    let autoTimer;

    function goTo(index) {
        if (index < 0) index = total - 1;
        if (index >= total) index = 0;
        current = index;
        track.style.transform = `translateX(-${current * 100}%)`;
        if (counter) counter.textContent = current + 1;
        if (dotsWrap) {
            dotsWrap.querySelectorAll('.cs-slider-dot').forEach((d, i) => {
                d.classList.toggle('active', i === current);
            });
        }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

    // Dot clicks
    if (dotsWrap) {
        dotsWrap.querySelectorAll('.cs-slider-dot').forEach(dot => {
            dot.addEventListener('click', () => { goTo(+dot.dataset.index); resetAuto(); });
        });
    }

    // Keyboard nav
    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  { goTo(current - 1); resetAuto(); }
        if (e.key === 'ArrowRight') { goTo(current + 1); resetAuto(); }
    });

    // Touch / swipe support
    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend',   e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAuto(); }
    });

    // Auto-advance every 5s
    function startAuto() { autoTimer = setInterval(() => goTo(current + 1), 5000); }
    function resetAuto()  { clearInterval(autoTimer); startAuto(); }
    if (total > 1) startAuto();
})();
</script>

<?php require_once '../includes/footer.php'; ?>
