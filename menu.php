<?php
$pageTitle = "Our Menu";
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

$menuItems = [];
$categories = [];
$sql = "SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY FIELD(category, 'Starters', 'Main Courses', 'Desserts', 'Beverages'), id ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menuItems[] = $row;
        if (!in_array($row['category'], $categories, true)) {
            $categories[] = $row['category'];
        }
    }
}
?>

<section class="page-banner">
    <div class="container">
        <h1>Our Menu</h1>
        <p>Freshly prepared dishes crafted with seasonal ingredients and bold flavors.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="menu-controls">
            <div class="filter-buttons" role="group" aria-label="Filter menu by category">
                <button type="button" class="filter-btn active" data-category="all">All Dishes</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter-btn" data-category="<?php echo htmlspecialchars(strtolower($cat)); ?>">
                        <?php echo htmlspecialchars($cat); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="search-box">
                <input type="text" id="menuSearch" placeholder="Search dishes by name or ingredient..." aria-label="Search menu items">
            </div>
        </div>

        <p id="menuCount" class="menu-count">Showing <?php echo count($menuItems); ?> dishes</p>

        <div class="menu-grid" id="menuGrid">
            <?php if (!empty($menuItems)): ?>
                <?php foreach ($menuItems as $item): ?>
                    <article class="menu-card" 
                             data-category="<?php echo htmlspecialchars(strtolower($item['category'])); ?>"
                             data-name="<?php echo htmlspecialchars(strtolower($item['item_name'])); ?>"
                             data-desc="<?php echo htmlspecialchars(strtolower($item['description'])); ?>">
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
                            <div class="mt-1" style="margin-top: auto; padding-top: 1rem;">
                                <a href="order.php?add=<?php echo (int)$item['id']; ?>" class="btn btn-primary btn-block">Add to Order</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No menu items found in the database. Please import <code>database/restaurant_db.sql</code>.</p>
            <?php endif; ?>
        </div>

        <div id="noMenuResults" class="empty-state" style="display: none;">
            <h3>No matching dishes found</h3>
            <p>Try clearing your search term or selecting another category.</p>
            <button type="button" id="resetFiltersBtn" class="btn btn-primary mt-1">Reset Filters</button>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
