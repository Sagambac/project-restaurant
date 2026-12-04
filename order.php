<?php
$pageTitle = "Order Online";
require_once 'includes/db_connect.php';

// Ensure orders & order_items tables exist even if user imported an older SQL dump
$conn->query("CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(30) NOT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `order_type` VARCHAR(30) NOT NULL,
  `delivery_address` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Confirmed',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `item_name` VARCHAR(100) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT(11) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Fetch menu items indexed by ID
$menuItems = [];
$menuById = [];
$res = $conn->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY FIELD(category, 'Starters', 'Main Courses', 'Desserts', 'Beverages'), id ASC");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $menuItems[] = $row;
        $menuById[(int)$row['id']] = $row;
    }
}

$preselectId = isset($_GET['add']) ? (int)$_GET['add'] : 0;
$errors = [];
$orderReceipt = null;
$whatsappUrl = "";

$customer_name = "";
$phone = "";
$order_type = "Delivery";
$delivery_address = "";
$notes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $order_type = trim($_POST['order_type'] ?? 'Delivery');
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $cartJson = $_POST['cart_payload'] ?? '[]';
    $cartItems = json_decode($cartJson, true);

    if ($customer_name === '' || strlen($customer_name) < 2) {
        $errors[] = "Please enter your full name.";
    }
    if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = "Please enter a valid phone number (e.g., +250 791 891 191).";
    }
    if (!in_array($order_type, ['Delivery', 'Pickup', 'Dine-In'], true)) {
        $order_type = 'Delivery';
    }
    if ($order_type === 'Delivery' && strlen($delivery_address) < 4) {
        $errors[] = "Please enter your Kigali delivery address/street.";
    }
    if (!is_array($cartItems) || empty($cartItems)) {
        $errors[] = "Your order cart is empty. Please add at least one dish.";
    }

    // Recompute totals securely on the server from MySQL prices
    $validatedLines = [];
    $grandTotal = 0.0;
    if (is_array($cartItems)) {
        foreach ($cartItems as $entry) {
            $id = (int)($entry['id'] ?? 0);
            $qty = (int)($entry['qty'] ?? 0);
            if ($qty > 0 && $qty <= 50 && isset($menuById[$id])) {
                $dbItem = $menuById[$id];
                $unitPrice = (float)$dbItem['price'];
                $sub = round($unitPrice * $qty, 2);
                $grandTotal += $sub;
                $validatedLines[] = [
                    'name' => $dbItem['item_name'],
                    'image' => $dbItem['image'],
                    'unit_price' => $unitPrice,
                    'qty' => $qty,
                    'subtotal' => $sub
                ];
            }
        }
    }

    if (empty($validatedLines)) {
        $errors[] = "Please select valid menu items with quantity 1 or more.";
    }

    if (empty($errors)) {
        $orderCode = "SSB-" . date("ymd") . "-" . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        $stmt = $conn->prepare("INSERT INTO orders (order_code, customer_name, phone, order_type, delivery_address, notes, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
        $stmt->bind_param("ssssssd", $orderCode, $customer_name, $phone, $order_type, $delivery_address, $notes, $grandTotal);

        if ($stmt->execute()) {
            $orderId = $stmt->insert_id;
            $stmt->close();

            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, item_name, unit_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($validatedLines as $line) {
                $itemStmt->bind_param("isdid", $orderId, $line['name'], $line['unit_price'], $line['qty'], $line['subtotal']);
                $itemStmt->execute();
            }
            $itemStmt->close();

            // Build WhatsApp order message to +250791891191
            $waLines = [
                "*NEW ORDER - SAFFRON & STONE BISTRO*",
                "Order ID: " . $orderCode,
                "Customer: " . $customer_name,
                "Phone: " . $phone,
                "Type: " . $order_type
            ];
            if ($order_type === 'Delivery' && $delivery_address !== '') {
                $waLines[] = "Address: " . $delivery_address;
            }
            $waLines[] = "--- Items ---";
            foreach ($validatedLines as $line) {
                $waLines[] = $line['qty'] . "x " . $line['name'] . " ($" . number_format($line['subtotal'], 2) . ")";
            }
            $waLines[] = "*Total: $" . number_format($grandTotal, 2) . "*";
            if ($notes !== '') {
                $waLines[] = "Notes: " . $notes;
            }

            $whatsappUrl = "https://wa.me/250791891191?text=" . rawurlencode(implode("
", $waLines));

            $orderReceipt = [
                'order_code' => $orderCode,
                'customer_name' => $customer_name,
                'phone' => $phone,
                'order_type' => $order_type,
                'delivery_address' => $delivery_address,
                'notes' => $notes,
                'items' => $validatedLines,
                'total' => $grandTotal
            ];

            $customer_name = $phone = $delivery_address = $notes = "";
            $order_type = "Delivery";
        } else {
            $errors[] = "Could not place order right now. Please call +250 791 891 191.";
            $stmt->close();
        }
    }
}

require_once 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Order Food Online</h1>
        <p>Select your favorite dishes, submit your order to our kitchen, and track via WhatsApp (+250 791 891 191).</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($orderReceipt !== null): ?>
            <div class="alert alert-success" role="alert">
                <h3>Order Confirmed! Reference: <?php echo htmlspecialchars($orderReceipt['order_code']); ?></h3>
                <p>Thank you, <strong><?php echo htmlspecialchars($orderReceipt['customer_name']); ?></strong>! Your order has been saved in our kitchen system and is being prepared.</p>
                <div class="receipt-items-grid">
                    <?php foreach ($orderReceipt['items'] as $line): ?>
                        <div class="receipt-item-card">
                            <img src="images/<?php echo htmlspecialchars($line['image'] ?? 'hero_banner.jpg'); ?>" alt="<?php echo htmlspecialchars($line['name']); ?>">
                            <div>
                                <strong><?php echo htmlspecialchars($line['name']); ?></strong>
                                <div><?php echo (int)$line['qty']; ?> &times; $<?php echo number_format($line['unit_price'], 2); ?> = <strong>$<?php echo number_format($line['subtotal'], 2); ?></strong></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p><strong>Total Amount:</strong> $<?php echo number_format($orderReceipt['total'], 2); ?> (<?php echo htmlspecialchars($orderReceipt['order_type']); ?>)</p>
                <div class="hero-actions" style="justify-content: flex-start; margin-top: 1rem;">
                    <a href="<?php echo htmlspecialchars($whatsappUrl); ?>" target="_blank" rel="noopener" class="btn btn-primary">Send Receipt to WhatsApp (+250 791 891 191)</a>
                    <a href="order.php" class="btn btn-secondary">Place Another Order</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <strong>Please fix the following before submitting:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="order-layout">
            <!-- Left: Dish Selector -->
            <div>
                <div class="section-header" style="margin: 0 0 1.5rem 0;">
                    <span class="section-tag">Step 1</span>
                    <h2>Choose Your Dishes</h2>
                    <p>Click <strong>+ Add</strong> to build your order.</p>
                </div>

                <div class="order-menu-list">
                    <?php foreach ($menuItems as $item): ?>
                        <div class="order-item-row"
                             data-id="<?php echo (int)$item['id']; ?>"
                             data-name="<?php echo htmlspecialchars($item['item_name']); ?>"
                             data-price="<?php echo number_format((float)$item['price'], 2, '.', ''); ?>">
                            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <div class="order-item-info">
                                <span class="section-tag" style="margin-bottom: 0.15rem;"><?php echo htmlspecialchars($item['category']); ?></span>
                                <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                <p><?php echo htmlspecialchars($item['description']); ?></p>
                            </div>
                            <div class="order-item-action">
                                <span class="price">$<?php echo number_format((float)$item['price'], 2); ?></span>
                                <button type="button" class="btn btn-primary add-to-cart-btn" data-id="<?php echo (int)$item['id']; ?>">+ Add</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Sticky Live Cart & Checkout Form -->
            <aside class="cart-card">
                <span class="section-tag">Step 2</span>
                <h2>Your Order Summary</h2>
                <div id="cartItemsContainer" class="cart-items-box">
                    <p class="text-muted">Your cart is empty. Add dishes from the menu.</p>
                </div>

                <div class="cart-total-row">
                    <span>Total Amount</span>
                    <strong id="cartTotalDisplay">$0.00</strong>
                </div>

                <form id="orderForm" action="order.php" method="POST" novalidate>
                    <input type="hidden" name="cart_payload" id="cartPayload" value="[]">
                    <input type="hidden" id="preselectItemId" value="<?php echo $preselectId; ?>">

                    <div class="form-group">
                        <label for="order_customer_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="order_customer_name" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" placeholder="Enter your name" required>
                        <small class="error-msg" id="err_order_name"></small>
                    </div>

                    <div class="form-group">
                        <label for="order_phone">Your Phone / WhatsApp <span class="required">*</span></label>
                        <input type="tel" id="order_phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="+250 7XX XXX XXX" required>
                        <small class="error-msg" id="err_order_phone"></small>
                    </div>

                    <div class="form-group">
                        <label for="order_type">Order Type <span class="required">*</span></label>
                        <select id="order_type" name="order_type">
                            <option value="Delivery" <?php echo $order_type === 'Delivery' ? 'selected' : ''; ?>>Home / Office Delivery (Kigali)</option>
                            <option value="Pickup" <?php echo $order_type === 'Pickup' ? 'selected' : ''; ?>>Takeaway Pickup (Kigali Heights)</option>
                            <option value="Dine-In" <?php echo $order_type === 'Dine-In' ? 'selected' : ''; ?>>Dine-In Table Pre-Order</option>
                        </select>
                    </div>

                    <div class="form-group" id="addressGroup">
                        <label for="delivery_address">Delivery Address <span class="required">*</span></label>
                        <input type="text" id="delivery_address" name="delivery_address" value="<?php echo htmlspecialchars($delivery_address); ?>" placeholder="e.g., Kimihurura, KG 624 St">
                        <small class="error-msg" id="err_order_address"></small>
                    </div>

                    <div class="form-group">
                        <label for="order_notes">Special Instructions (Optional)</label>
                        <textarea id="order_notes" name="notes" rows="2" placeholder="Spice level, allergies, or gate code..."><?php echo htmlspecialchars($notes); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Place Order Now</button>
                    <p class="text-center mt-1" style="font-size: 0.85rem; color: var(--text-muted);">
                        Need help? Call or WhatsApp <strong>+250 791 891 191</strong>
                    </p>
                </form>
            </aside>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
