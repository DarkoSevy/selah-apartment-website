<?php
/**
 * Public Website Header
 */
require_once dirname(__DIR__) . '/includes/config.php';

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo META_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo META_KEYWORDS; ?>">
    <meta name="author" content="<?php echo META_AUTHOR; ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo SITE_NAME; ?> - Your Home Away From Home">
    <meta property="og:description" content="<?php echo META_DESCRIPTION; ?>">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' - Your Home Away From Home in Kigali'; ?></title>
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php if (defined('GOOGLE_ANALYTICS_ID') && !empty(GOOGLE_ANALYTICS_ID)): ?>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo GOOGLE_ANALYTICS_ID; ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo GOOGLE_ANALYTICS_ID; ?>');
    </script>
    <?php endif; ?>
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="/" class="logo">
                <i class="fas fa-building"></i> <?php echo SITE_NAME; ?>
            </a>
            
            <nav class="nav-menu" id="navMenu">
                <a href="/index.php" class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">Home</a>
                <a href="/apartments.php" class="<?php echo $current_page == 'apartments' ? 'active' : ''; ?>">Apartments</a>
                <a href="/amenities.php" class="<?php echo $current_page == 'amenities' ? 'active' : ''; ?>">Amenities</a>
                <a href="/gallery.php" class="<?php echo $current_page == 'gallery' ? 'active' : ''; ?>">Gallery</a>
                <a href="/location.php" class="<?php echo $current_page == 'location' ? 'active' : ''; ?>">Location</a>
                <a href="/contact.php" class="<?php echo $current_page == 'contact' ? 'active' : ''; ?>">Contact</a>
                <a href="/portal-login.php" style="color:#667eea;"><i class="fas fa-sign-in-alt"></i> Portal Login</a>
                <a href="/booking.php" class="btn btn-primary">Book Now</a>
            </nav>
            
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>
    
    <?php
    // Display flash messages
    $flash = get_flash_message();
    if ($flash):
    ?>
    <div class="container" style="margin-top: 20px;">
        <div class="alert alert-<?php echo $flash['type']; ?>">
            <?php echo clean_input($flash['message']); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <main>
