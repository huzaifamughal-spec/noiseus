<?php
require_once 'includes/db.php';

// 1. Create tables if they don't exist
mysqli_query($conn, "DROP TABLE IF EXISTS blogs");
mysqli_query($conn, "DROP TABLE IF EXISTS portfolio");

mysqli_query($conn, "CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    category VARCHAR(100),
    image_url VARCHAR(500),
    read_time VARCHAR(50),
    date_published VARCHAR(100),
    excerpt TEXT,
    content TEXT
)");

mysqli_query($conn, "CREATE TABLE portfolio (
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

// ... (Blogs insertion remains unchanged) ...
// 2. Insert Blog Data
$blogs = [
    [
        'title' => 'The Future of Digital Marketing in 2026',
        'category' => 'Marketing',
        'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=600&auto=format&fit=crop',
        'read_time' => '5 min read',
        'date_published' => 'Apr 27, 2026',
        'excerpt' => 'Discover the latest trends and strategies that are shaping the digital landscape this year. From AI-driven campaigns to personalized experiences.'
    ],
    [
        'title' => 'Building High-Performance Web Applications',
        'category' => 'Development',
        'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=600&auto=format&fit=crop',
        'read_time' => '7 min read',
        'date_published' => 'Apr 24, 2026',
        'excerpt' => 'Learn how to optimize your web apps for speed, accessibility, and user engagement using modern frameworks and best practices.'
    ],
    [
        'title' => 'UI/UX Patterns that Convert',
        'category' => 'Design',
        'image_url' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=600&auto=format&fit=crop',
        'read_time' => '4 min read',
        'date_published' => 'Apr 20, 2026',
        'excerpt' => 'A deep dive into user interface designs that drive conversions and keep users engaged throughout their journey.'
    ]
];

// Check if blogs are empty before inserting to avoid duplicates
$res = mysqli_query($conn, "SELECT COUNT(*) as count FROM blogs");
$row = mysqli_fetch_assoc($res);
if($row['count'] == 0) {
    foreach($blogs as $b) {
        $title = mysqli_real_escape_string($conn, $b['title']);
        $category = mysqli_real_escape_string($conn, $b['category']);
        $image_url = mysqli_real_escape_string($conn, $b['image_url']);
        $read_time = mysqli_real_escape_string($conn, $b['read_time']);
        $date_published = mysqli_real_escape_string($conn, $b['date_published']);
        $excerpt = mysqli_real_escape_string($conn, $b['excerpt']);
        
        mysqli_query($conn, "INSERT INTO blogs (title, category, image_url, read_time, date_published, excerpt) VALUES ('$title', '$category', '$image_url', '$read_time', '$date_published', '$excerpt')");
    }
    echo "Inserted blogs. \n";
} else {
    echo "Blogs already exist. \n";
}

// 3. Insert Portfolio Data
$portfolio = [
    [
        'project_name' => 'Global Tech SEO Overhaul',
        'category' => 'Search Engine Optimization',
        'client_name' => 'Nexus Technologies Inc.',
        'timeline' => 'Jan 2026 - Mar 2026',
        'image_url' => 'https://images.unsplash.com/photo-1571501679680-de32f1e7aad4?q=80&w=800&auto=format&fit=crop',
        'gallery_images' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop,https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?q=80&w=800&auto=format&fit=crop',
        'challenge' => 'Nexus Technologies had a massive, poorly structured website that was losing organic traffic to competitors. Their core pages were not ranking on the first page of Google, and their bounce rate was extremely high due to confusing navigation.',
        'solution' => 'We conducted a comprehensive technical SEO audit, restructured their entire site architecture, and implemented a robust AEO (Answer Engine Optimization) strategy. We optimized over 200 pages of content, fixed thousands of crawl errors, and built high-authority backlinks in their industry.',
        'results' => 'Organic traffic increased by 340% within 3 months. Nexus Technologies now ranks #1 for 15 of their most competitive industry keywords, resulting in a 250% increase in qualified inbound leads.',
        'date_added' => 'Apr 27, 2026'
    ],
    [
        'project_name' => 'Lifestyle Brand Awareness',
        'category' => 'Social Media Management',
        'client_name' => 'Aura Activewear',
        'timeline' => 'Sep 2025 - Ongoing',
        'image_url' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?q=80&w=800&auto=format&fit=crop',
        'gallery_images' => '',
        'challenge' => 'Aura Activewear was struggling to stand out in a saturated market. Their social media presence lacked a cohesive aesthetic, and engagement was virtually non-existent despite having 10,000 followers.',
        'solution' => 'We completely revamped their visual identity across Instagram and TikTok. We introduced a highly curated, visually stunning content strategy focused on user-generated content, high-end lifestyle photography, and engaging short-form video reels.',
        'results' => 'Follower growth exploded by 500% in six months. Engagement rates jumped from 0.5% to an industry-leading 8.4%. More importantly, social-driven revenue grew by $120,000 MRR.',
        'date_added' => 'Apr 27, 2026'
    ],
    [
        'project_name' => 'E-commerce Conversion Scaling',
        'category' => 'Performance Marketing',
        'client_name' => 'Lumina Home Goods',
        'timeline' => 'Oct 2025 - Dec 2025',
        'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop',
        'gallery_images' => '',
        'challenge' => 'Lumina was spending heavily on Facebook and Google ads but seeing a diminishing Return on Ad Spend (ROAS). Their cost per acquisition was eating entirely into their profit margins.',
        'solution' => 'We implemented a full-funnel performance marketing strategy. We restructured their ad accounts, implemented advanced server-side tracking, and designed highly specific creative variations for top, middle, and bottom of the funnel audiences. We also optimized their landing pages for conversion.',
        'results' => 'We reduced their Cost Per Acquisition (CPA) by 62% while scaling their daily spend. Overall ROAS improved from 1.2x to 4.8x, generating their most profitable Q4 on record.',
        'date_added' => 'Apr 27, 2026'
    ],
    [
        'project_name' => 'SaaS Platform Redesign',
        'category' => 'Website Design & Development',
        'client_name' => 'FlowState Analytics',
        'timeline' => 'Nov 2025 - Feb 2026',
        'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=800&auto=format&fit=crop',
        'gallery_images' => '',
        'challenge' => 'FlowState had a powerful backend but a severely outdated frontend. The user interface was clunky, leading to a high churn rate during user onboarding.',
        'solution' => 'We redesigned the entire SaaS application from the ground up using a modern, glassmorphism-inspired design system. We simplified the user flows, introduced micro-interactions to guide the user, and rebuilt the frontend in React for lightning-fast performance.',
        'results' => 'User onboarding completion rates increased by 85%. Churn dropped by 40% in the first month post-launch, and user satisfaction scores hit an all-time high.',
        'date_added' => 'Apr 27, 2026'
    ]
];

// Always insert portfolio since we dropped the table above
foreach($portfolio as $p) {
    $project_name = mysqli_real_escape_string($conn, $p['project_name']);
    $category = mysqli_real_escape_string($conn, $p['category']);
    $client_name = mysqli_real_escape_string($conn, $p['client_name']);
    $timeline = mysqli_real_escape_string($conn, $p['timeline']);
    $image_url = mysqli_real_escape_string($conn, $p['image_url']);
    $gallery_images = mysqli_real_escape_string($conn, $p['gallery_images']);
    $challenge = mysqli_real_escape_string($conn, $p['challenge']);
    $solution = mysqli_real_escape_string($conn, $p['solution']);
    $results = mysqli_real_escape_string($conn, $p['results']);
    $date_added = mysqli_real_escape_string($conn, $p['date_added']);
    
    mysqli_query($conn, "INSERT INTO portfolio (project_name, category, client_name, timeline, image_url, gallery_images, challenge, solution, results, date_added) VALUES ('$project_name', '$category', '$client_name', '$timeline', '$image_url', '$gallery_images', '$challenge', '$solution', '$results', '$date_added')");
}
echo "Inserted detailed portfolio data.\n";

echo "Done.";
?>
