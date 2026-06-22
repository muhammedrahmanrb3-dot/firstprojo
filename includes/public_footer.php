</main>
<footer class="footer">
    <div class="container footer-grid">
        <div><img src="<?= h(logo_path()) ?>" class="footer-logo" alt="Reens Foodie Hub logo" loading="lazy" decoding="async"><p>Reens Foodie Hub is your favorite spot for delicious meals, fast delivery, secure payments, and great service.</p></div>
        <div><h4>Quick Links</h4><a href="index.php">Home</a><a href="menu_public.php">Menu</a><a href="menu_public.php?featured=1">Offers</a><a href="track.php">Orders</a></div>
        <div><h4>Customer Service</h4><a href="checkout.php">Delivery Info</a><a href="cart.php">Cart</a><a href="register.php">Create Account</a><a href="dashboard.php">Staff Dashboard</a></div>
        <div><h4>Contact Us</h4><p>📍 Nairobi, Kenya</p><p>📞 +254 700 123 456</p><p>✉️ info@reensfoodiehub.co.ke</p><form class="newsletter"><input placeholder="Enter your email"><button>Subscribe</button></form></div>
    </div>
    <div class="copyright">© <?= date('Y') ?> Reens Foodie Hub. All Rights Reserved. Payments: VISA • MasterCard • M-PESA</div>
</footer>
<nav class="mobile-bottom"><a href="index.php">⌂<span>Home</span></a><a href="menu_public.php">🍽<span>Menu</span></a><a href="menu_public.php?featured=1">🏷<span>Offers</span></a><a href="track.php">🧾<span>Orders</span></a><a href="cart.php">🛒<span>Cart</span></a></nav>
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="<?= h(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
