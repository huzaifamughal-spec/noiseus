<?php
ob_start();
session_start();
// Check if running directly to set path to db
$db_path = dirname(__DIR__, 2) . '/includes/db.php';
if(file_exists($db_path)) {
    require_once $db_path;
}

// Redirect if not logged in and not on login page
$current_page = basename($_SERVER['PHP_SELF']);
if(!isset($_SESSION['admin_logged_in']) && $current_page != 'login.php'){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noiseus | Admin Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css?v=<?php echo time(); ?>">
</head>
<body>

<?php if($current_page != 'login.php'): ?>
<aside class="sidebar">
    <div class="brand">
        <i class="fa-solid fa-code"></i> NOISEUS DB
    </div>
    <div class="nav-menu">
        <a href="../index.php" target="_blank" class="nav-link" style="color:var(--accent-cyan); border-bottom: 1px solid rgba(255,255,255,0.05); margin-bottom: 1rem; padding-bottom: 1.5rem;"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Site</a>
        
        <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i class="fa-solid fa-chart-pie"></i> Dashboard Overview</a>
        
        <a href="messages.php" class="nav-link <?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"><i class="fa-solid fa-inbox"></i> Form Submissions</a>
        
        <a href="manage_pages.php" class="nav-link <?php echo $current_page == 'manage_pages.php' ? 'active' : ''; ?>"><i class="fa-solid fa-layer-group"></i> Manage Pages</a>
        
        <a href="manage_services.php" class="nav-link <?php echo $current_page == 'manage_services.php' ? 'active' : ''; ?>"><i class="fa-solid fa-handshake"></i> Content: Services</a>
        
        <a href="manage_pricing.php" class="nav-link <?php echo $current_page == 'manage_pricing.php' ? 'active' : ''; ?>"><i class="fa-solid fa-tags"></i> Content: Pricing</a>
        
        <a href="manage_portfolio.php" class="nav-link <?php echo $current_page == 'manage_portfolio.php' ? 'active' : ''; ?>"><i class="fa-solid fa-briefcase"></i> Content: Portfolio</a>

        <a href="manage_blogs.php" class="nav-link <?php echo $current_page == 'manage_blogs.php' ? 'active' : ''; ?>"><i class="fa-solid fa-book-open"></i> Content: Blogs</a>
    </div>
    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Save & Logout</a>
</aside>
<main class="main-content">
<?php endif; ?>
