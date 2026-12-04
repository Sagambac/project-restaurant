-- Database: restaurant_db
CREATE DATABASE IF NOT EXISTS `restaurant_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `restaurant_db`;

-- Table structure for `menu_items`
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `item_name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data for `menu_items` (10 items across 4 categories)
INSERT INTO `menu_items` (`item_name`, `category`, `description`, `price`, `image`) VALUES
('Crispy Calamari Rings', 'Starters', 'Tender squid rings lightly battered and golden-fried, served with zesty lemon garlic aioli and marinara dip.', 12.50, 'calamari.jpg'),
('Bruschetta Classica', 'Starters', 'Toasted artisan ciabatta topped with vine-ripened heirloom tomatoes, fresh basil, garlic, and aged balsamic glaze.', 9.50, 'bruschetta.jpg'),
('Garlic Herb Flatbread', 'Starters', 'Wood-fired flatbread brushed with roasted garlic butter, rosemary, sea salt, and melted mozzarella.', 8.50, 'flatbread.jpg'),
('Grilled Ribeye Steak', 'Main Courses', '12oz prime grass-fed ribeye grilled to perfection, accompanied by truffle mashed potatoes, grilled asparagus, and red wine jus.', 28.00, 'steak.jpg'),
('Pan-Seared Atlantic Salmon', 'Main Courses', 'Fresh salmon fillet seared crisp, served over lemon-herb quinoa with roasted seasonal vegetables and dill cream sauce.', 24.50, 'salmon.jpg'),
('Truffle Mushroom Risotto', 'Main Courses', 'Creamy Arborio rice slow-cooked with wild porcini mushrooms, white wine, black truffle oil, and shaved Parmigiano-Reggiano.', 19.50, 'risotto.jpg'),
('Herb-Roasted Chicken Supreme', 'Main Courses', 'Free-range chicken breast marinated in Mediterranean herbs, served with garlic baby potatoes and pan gravy.', 21.00, 'chicken.jpg'),
('Classic Tiramisu', 'Desserts', 'Layers of espresso-soaked ladyfingers and whipped mascarpone cream dusted with rich Dutch cocoa powder.', 8.50, 'tiramisu.jpg'),
('Molten Chocolate Lava Cake', 'Desserts', 'Warm dark chocolate cake with a gooey ganache center, served with Madagascar vanilla bean gelato.', 9.50, 'lavacake.jpg'),
('Fresh Passion & Mint Cooler', 'Beverages', 'Refreshing blend of fresh Rwandan passion fruit pulp, garden mint leaves, lime juice, and sparkling water.', 5.50, 'cooler.jpg');

-- Table structure for `reservations`
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `reservation_date` DATE NOT NULL,
  `reservation_time` TIME NOT NULL,
  `guests` INT(11) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `messages`
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `orders`
CREATE TABLE IF NOT EXISTS `orders` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `order_items`
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `item_name` VARCHAR(100) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` INT(11) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_order_items_order` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
