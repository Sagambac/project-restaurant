<?php
$pageTitle = "Contact Us";
require_once 'includes/db_connect.php';

$errors = [];
$successMessage = "";
$customer_name = "";
$email = "";
$subject = "";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if ($customer_name === '' || strlen($customer_name) < 2) {
        $errors[] = "Please enter your name.";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($subject === '' || strlen($subject) < 3) {
        $errors[] = "Please enter a subject (at least 3 characters).";
    }

    if ($message === '' || strlen($message) < 10) {
        $errors[] = "Please enter your message (at least 10 characters).";
    }

    // Store message in MySQL using prepared statement
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $customer_name, $email, $subject, $message);

        if ($stmt->execute()) {
            $successMessage = "Thank you, " . htmlspecialchars($customer_name) . "! Your message has been received. Our hospitality team will respond shortly.";
            $customer_name = $email = $subject = $message = "";
        } else {
            $errors[] = "Unable to send your message right now. Please try again.";
        }
        $stmt->close();
    }
}

require_once 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We welcome your questions, event inquiries, and dining feedback.</p>
    </div>
</section>

<section class="section">
    <div class="container form-layout">
        <div class="form-card">
            <h2>Send Us a Message</h2>
            <p class="form-subtitle">Fill out the form below and we will get back to you promptly.</p>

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

            <form id="contactForm" action="contact.php" method="POST" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_name">Your Name <span class="required">*</span></label>
                        <input type="text" id="contact_name" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" placeholder="Enter your full name" required>
                        <small class="error-msg" id="err_contact_name"></small>
                    </div>

                    <div class="form-group">
                        <label for="contact_email">Email Address <span class="required">*</span></label>
                        <input type="email" id="contact_email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="name@example.com" required>
                        <small class="error-msg" id="err_contact_email"></small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject <span class="required">*</span></label>
                    <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" placeholder="e.g., Private Event Inquiry" required>
                    <small class="error-msg" id="err_subject"></small>
                </div>

                <div class="form-group">
                    <label for="message">Message <span class="required">*</span></label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required><?php echo htmlspecialchars($message); ?></textarea>
                    <small class="error-msg" id="err_message"></small>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Send Message</button>
            </form>
        </div>

        <aside class="side-info">
            <div class="info-card">
                <h3>Restaurant Details</h3>
                <p><strong>Address:</strong><br>KG 7 Ave, Kigali Heights, 2nd Floor<br>Kigali, Rwanda</p>
                <p><strong>Telephone:</strong><br>+250 791 891 191</p>
                <p><strong>Email:</strong><br>info@saffronandstone.rw</p>
                <p><strong>Opening Hours:</strong><br>Mon–Thu: 11:30 AM – 10:00 PM<br>Fri–Sat: 11:30 AM – 11:30 PM<br>Sun: 12:00 PM – 9:30 PM</p>
            </div>
        </aside>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
