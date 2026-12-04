<?php
$pageTitle = "Home";
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

// Fetch 3 featured meals dynamically from MySQL
$featuredItems = [];
$sql = "SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY id ASC LIMIT 3";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $featuredItems[] = $row;
    }
}
?>

<section class="hero-banner" style="background-image: linear-gradient(rgba(20, 24, 29, 0.65), rgba(20, 24, 29, 0.72)), url('images/hero_banner.jpg');">
    <div class="container hero-content">
        <span class="hero-subtitle">Welcome to Saffron &amp; Stone Bistro</span>
        <h1>Authentic Flavors Crafted Over Open Flame</h1>
        <p>Experience seasonal ingredients, artisanal dishes, and warm Rwandan hospitality. Dine in, reserve a table, or order online for fast Kigali delivery.</p>
        <div class="hero-actions">
            <a href="order.php" class="btn btn-primary">Order Food Online</a>
            <a href="reservation.php" class="btn btn-outline">Reserve a Table</a>
            <a href="menu.php" class="btn btn-outline">Explore Menu</a>
        </div>
    </div>
</section>

<section class="section intro-section">
    <div class="container intro-grid">
        <div class="intro-text">
            <span class="section-tag">Our Culinary Philosophy</span>
            <h2>Where Tradition Meets Modern Gastronomy</h2>
            <p>At Saffron &amp; Stone Bistro, every plate tells a story. Founded with a passion for honest cooking, we partner directly with local farmers and regional growers to bring the freshest produce, prime cuts, and sustainable seafood straight to your table.</p>
            <p>Whether you are joining us for a relaxed business lunch, a romantic evening dinner, or ordering fresh to your door via <strong>+250 791 891 191</strong>, our chefs prepare every dish to order.</p>
            <a href="about.php" class="btn btn-secondary">Discover Our Story</a>
        </div>
        <div class="intro-image">
            <img src="images/restaurant_interior.jpg" alt="Saffron & Stone Dining Room">
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">Chef's Selection</span>
            <h2>Featured Signature Meals</h2>
            <p>A taste of our most beloved dishes prepared fresh daily.</p>
        </div>

        <div class="menu-grid">
            <?php if (!empty($featuredItems)): ?>
                <?php foreach ($featuredItems as $item): ?>
                    <article class="menu-card">
                        <div class="menu-card-img">
                            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <span class="badge"><?php echo htmlspecialchars($item['category']); ?></span>
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-header">
                                <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                <span class="price">$<?php echo number_format((float)$item['price'], 2); ?></span>
                            </div>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="mt-1">
                                <a href="order.php?add=<?php echo (int)$item['id']; ?>" class="btn btn-primary btn-block">Order This Dish</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Featured meals are currently being updated. Please check our full menu.</p>
            <?php endif; ?>
        </div>

        <div class="text-center mt-2">
            <a href="menu.php" class="btn btn-secondary">View Full Menu</a>
            <a href="order.php" class="btn btn-primary">Order Online Now</a>
        </div>
    </div>
</section>

<section class="cta-strip">
    <div class="container cta-flex">
        <div>
            <h2>Hungry or Planning a Special Evening?</h2>
            <p>Order online for delivery/pickup or call us directly at <strong>+250 791 891 191</strong>.</p>
        </div>
        <div class="hero-actions">
            <a href="order.php" class="btn btn-primary">Order Now</a>
            <a href="reservation.php" class="btn btn-outline">Book a Table</a>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
