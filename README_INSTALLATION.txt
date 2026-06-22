REENS FOODIE HUB RESTAURANT MANAGEMENT SYSTEM
Modern PHP/MySQL/XAMPP version with responsive customer ordering pages and staff management dashboard.

TECHNOLOGIES USED
- PHP 8+ and MySQL/MariaDB
- HTML5, CSS3, JavaScript
- Bootstrap 5 CDN and Bootstrap Icons CDN for modern responsive UI support
- Original locally generated food and brand illustration assets
- Optimized JPG/PNG images with cache-busting asset helper

INSTALLATION ON XAMPP
1. Extract this ZIP file.
2. Copy the folder named reens_foodie_hub_final to:
   C:\xampp\htdocs\reens_foodie_hub_final
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin: http://localhost/phpmyadmin
5. Import this SQL file:
   database/reens_foodie_hub.sql
6. Open the system in your browser:
   http://localhost/reens_foodie_hub_final

MAIN FEATURES
- More visible Reens Foodie Hub logo in the website header, footer, receipt, and admin dashboard.
- Original food images recreated as generated graphic assets, not screenshots.
- Faster asset loading with optimized image files, lazy-loaded non-critical images, deferred JavaScript, and CSS/JS cache busting.
- Responsive homepage, menu grid, product page, cart, checkout, receipt, tracking, and admin dashboard.
- Customer menu browsing with categories, search, ratings, details pages, cart, checkout, and order tracking.
- Staff dashboard with customers, menu, orders, payments, deliveries, reports, and users.
- Safer image path handling in config/init.php to prevent unsafe file paths.

DEMO LOGINS
See LOGIN_DETAILS.txt.

NOTES
The payment module records demo M-Pesa/card/cash payments for coursework/testing. It does not connect to live M-Pesa APIs.
The core system works locally in XAMPP. Bootstrap and Bootstrap Icons are loaded from CDN when internet is available; the custom CSS still keeps the layout usable offline.
