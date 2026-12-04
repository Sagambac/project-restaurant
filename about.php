<?php
$pageTitle = "About Us";
require_once 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>About Saffron &amp; Stone</h1>
        <p>Our story, culinary vision, hospitality services, and hours of operation.</p>
    </div>
</section>

<section class="section">
    <div class="container intro-grid">
        <div class="intro-text">
            <span class="section-tag">Our History</span>
            <h2>Born From a Love for Artisanal Dining</h2>
            <p>Established in 2018 in the heart of Kigali, Saffron &amp; Stone Bistro began with a simple vision: to create a welcoming gathering space where world-class culinary techniques celebrate local East African harvests.</p>
            <p>Over the years, our kitchen has grown into a culinary landmark known for wood-fired steaks, fresh coastal seafood, handmade risottos, and warm, attentive service.</p>
        </div>
        <div class="intro-image">
            <img src="images/chef_team.jpg" alt="Our Culinary Team in the Kitchen">
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <div class="two-col-cards">
            <div class="info-card">
                <h3>Our Mission</h3>
                <p>To delight every guest with thoughtfully crafted dishes made from fresh, responsibly sourced ingredients, served in an atmosphere of genuine warmth and excellence.</p>
            </div>
            <div class="info-card">
                <h3>Our Vision</h3>
                <p>To be recognized as the region's premier contemporary bistro, setting the benchmark for sustainable farm-to-table gastronomy and memorable hospitality.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag">What We Offer</span>
            <h2>Our Services</h2>
            <p>Tailored dining experiences for every occasion.</p>
        </div>

        <div class="services-grid">
            <div class="service-box">
                <h3>Fine Dine-In Experience</h3>
                <p>Enjoy full table service in our stylish main dining room or serene garden terrace with curated wine pairings.</p>
            </div>
            <div class="service-box">
                <h3>Private Events &amp; Celebrations</h3>
                <p>Host corporate dinners, birthdays, and anniversaries in our private dining suite with customized menus.</p>
            </div>
            <div class="service-box">
                <h3>Bespoke Event Catering</h3>
                <p>Bring the Saffron &amp; Stone culinary standard to your venue with full-service off-site catering and staffing.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container gallery-hours-grid">
        <div>
            <span class="section-tag">Inside the Bistro</span>
            <h2>Restaurant Gallery</h2>
            <div class="photo-gallery">
                <img src="images/restaurant_interior.jpg" alt="Main Dining Hall">
                <img src="images/chef_team.jpg" alt="Chef Preparing Dish">
            </div>
        </div>

        <div class="hours-card">
            <span class="section-tag">Visit Us</span>
            <h2>Opening Hours</h2>
            <table class="hours-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Monday – Thursday</td>
                        <td>11:30 AM – 10:00 PM</td>
                    </tr>
                    <tr>
                        <td>Friday – Saturday</td>
                        <td>11:30 AM – 11:30 PM</td>
                    </tr>
                    <tr>
                        <td>Sunday</td>
                        <td>12:00 PM – 9:30 PM</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-1">
                <a href="reservation.php" class="btn btn-primary btn-block">Reserve Your Table</a>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
