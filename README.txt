SAFFRON & STONE BISTRO - COMPLETE PHP, MYSQL, CSS & JAVASCRIPT WEBSITE
=========================================================================

FOLDER STRUCTURE:
saffron-and-stone-bistro/
├── index.php                  (Home page with dynamic featured signature meals)
├── menu.php                   (Full menu with live JS category filter & search)
├── about.php                  (About Us, Mission/Vision, Services, Gallery & Hours)
├── reservation.php            (Table Reservation with JS + PHP validation & MySQL insert)
├── contact.php                (Contact Us with JS + PHP validation & MySQL insert)
├── css/
│   └── style.css              (Responsive warm terracotta/gold/slate stylesheet)
├── js/
│   └── script.js              (Mobile menu toggle, live menu filter/search & form validation)
├── includes/
│   ├── db_connect.php         (MySQLi connection with UTF-8 & error handling)
│   ├── header.php             (Shared navigation bar & active page highlighting)
│   └── footer.php             (Shared footer & script loader)
├── database/
│   └── restaurant_db.sql      (Database schema + 10 sample menu items)
└── images/                    (All 14 banner, interior, logo, and dish images included)

HOW TO RUN IN XAMPP (100% WORKING):
1. Copy the 'saffron-and-stone-bistro' folder into 'C:\xampp\htdocs\'.
2. Open XAMPP Control Panel and start 'Apache' and 'MySQL'.
3. Open 'http://localhost/phpmyadmin' in your browser, click 'Import', choose 'database/restaurant_db.sql', and click 'Go'.
4. Visit 'http://localhost/saffron-and-stone-bistro/' in your browser.
