<?php
if (!isset($pageTitle)) {
    $pageTitle = "Saffron & Stone Bistro";
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Saffron &amp; Stone Bistro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-container">
            <a href="index.php" class="brand">
                <img src="images/logo.png" alt="Saffron & Stone Bistro Logo" class="brand-logo">
                <div class="brand-text">
                    <span class="brand-name">Saffron &amp; Stone</span>
                    <span class="brand-tagline">Fine Dining &amp; Grill</span>
                </div>
            </a>

            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Navigation" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="main-nav" id="mainNav" aria-label="Main Navigation">
                <ul>
                    <li><a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="menu.php" class="<?php echo $currentPage === 'menu.php' ? 'active' : ''; ?>">Our Menu</a></li>
                    <li><a href="order.php" class="<?php echo $currentPage === 'order.php' ? 'active' : ''; ?>">Order Online</a></li>
                    <li><a href="about.php" class="<?php echo $currentPage === 'about.php' ? 'active' : ''; ?>">About Us</a></li>
                    <li><a href="reservation.php" class="<?php echo $currentPage === 'reservation.php' ? 'active' : ''; ?>">Reservation</a></li>
                    <li><a href="contact.php" class="<?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
