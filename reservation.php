<?php
$pageTitle = "Table Reservation";
require_once 'includes/db_connect.php';

$errors = [];
$successMessage = "";
$customer_name = "";
$email = "";
$phone = "";
$reservation_date = "";
$reservation_time = "";
$guests = "2";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $reservation_date = trim($_POST['reservation_date'] ?? '');
    $reservation_time = trim($_POST['reservation_time'] ?? '');
    $guests = trim($_POST['guests'] ?? '');

    // Server-side PHP validation
    if ($customer_name === '' || strlen($customer_name) < 2) {
        $errors[] = "Please enter your full name (at least 2 characters).";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = "Please enter a valid telephone number (7 to 20 digits).";
    }

    if ($reservation_date === '') {
        $errors[] = "Please select a reservation date.";
    } elseif ($reservation_date < date('Y-m-d')) {
        $errors[] = "Reservation date cannot be in the past.";
    }

    if ($reservation_time === '') {
        $errors[] = "Please select a reservation time.";
    }

    $guestsInt = filter_var($guests, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 20]]);
    if ($guestsInt === false) {
        $errors[] = "Number of guests must be between 1 and 20.";
    }

    // Insert into MySQL using prepared statements if valid
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $customer_name, $email, $phone, $reservation_date, $reservation_time, $guestsInt);

        if ($stmt->execute()) {
            $formattedDate = date("F j, Y", strtotime($reservation_date));
            $formattedTime = date("g:i A", strtotime($reservation_time));
            $successMessage = "Thank you, " . htmlspecialchars($customer_name) . "! Your table for " . $guestsInt . " guest(s) on " . $formattedDate . " at " . $formattedTime . " has been confirmed.";
            // Reset form values
            $customer_name = $email = $phone = $reservation_date = $reservation_time = "";
            $guests = "2";
        } else {
            $errors[] = "Unable to save reservation. Please try again later.";
        }
        $stmt->close();
    }
}

require_once 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Table Reservation</h1>
        <p>Reserve your table online and enjoy priority seating at Saffron &amp; Stone Bistro.</p>
    </div>
</section>

<section class="section">
    <div class="container form-layout">
        <div class="form-card">
            <h2>Book a Table</h2>
            <p class="form-subtitle">Complete the form below to confirm your reservation.</p>

            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $successMessage; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Please correct the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="reservationForm" action="reservation.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="customer_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" placeholder="e.g., Jean Paul Uwimana" required>
                    <small class="error-msg" id="err_customer_name"></small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="name@example.com" required>
                        <small class="error-msg" id="err_email"></small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telephone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="+250 788 000 000" required>
                        <small class="error-msg" id="err_phone"></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="reservation_date">Reservation Date <span class="required">*</span></label>
                        <input type="date" id="reservation_date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($reservation_date); ?>" required>
                        <small class="error-msg" id="err_reservation_date"></small>
                    </div>

                    <div class="form-group">
                        <label for="reservation_time">Reservation Time <span class="required">*</span></label>
                        <input type="time" id="reservation_time" name="reservation_time" value="<?php echo htmlspecialchars($reservation_time); ?>" required>
                        <small class="error-msg" id="err_reservation_time"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="guests">Number of Guests <span class="required">*</span></label>
                    <input type="number" id="guests" name="guests" min="1" max="20" value="<?php echo htmlspecialchars($guests); ?>" required>
                    <small class="error-msg" id="err_guests"></small>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Confirm Reservation</button>
            </form>
        </div>

        <aside class="side-info">
            <div class="info-card">
                <h3>Reservation Guidelines</h3>
                <ul class="check-list">
                    <li>Tables are held for up to 15 minutes past the reserved time.</li>
                    <li>For groups larger than 12 guests, please call us directly for private dining arrangements.</li>
                    <li>Dietary requirements or allergies can be noted upon arrival or via our <a href="contact.php">Contact page</a>.</li>
                </ul>
            </div>
            <div class="info-card mt-1">
                <h3>Direct Booking Desk</h3>
                <p><strong>Telephone:</strong> +250 791 891 191</p>
                <p><strong>Email:</strong> reservations@saffronandstone.rw</p>
            </div>
        </aside>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
