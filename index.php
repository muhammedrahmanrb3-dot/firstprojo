<?php $page_title='Home'; require_once 'config/init.php';
$specials = $conn->query("SELECT * FROM menu_items WHERE featured=1 AND availability='available' ORDER BY id LIMIT 4");
$popular = $conn->query("SELECT * FROM menu_items WHERE availability='available' ORDER BY rating DESC, id DESC LIMIT 8");
include 'includes/public_header.php'; ?>
<section class="hero container">
    <div class="hero-copy">
        <span class="eyebrow">Fresh meals, crafted daily</span>
        <h1>Welcome to <strong>Reens Foodie Hub</strong></h1>
        <p>Discover chef-prepared meals, premium food photography, a smoother ordering experience, and a modern restaurant feel built for desktop, tablet, and mobile.</p>
        <div class="hero-actions"><a class="btn" href="menu_public.php">Order Now <i class="bi bi-bag-check-fill"></i></a><a class="btn btn-outline" href="menu_public.php">View Menu <i class="bi bi-fork-knife"></i></a></div>
        <div class="feature-row"><span>🛵 <b>Fast Delivery</b><small>Quick service to your door</small></span><span>👨‍🍳 <b>Chef Quality</b><small>Prepared with care</small></span><span>🔐 <b>Secure Checkout</b><small>Trusted payments</small></span><span>✨ <b>Modern Experience</b><small>Beautiful and responsive</small></span></div>
    </div>
    <div class="hero-image"><img src="<?= h(asset('assets/images/foods/hero-fried-chicken.jpg')) ?>" alt="Guests enjoying food at Reens Foodie Hub" width="1400" height="880" fetchpriority="high" decoding="async"><div class="slider-dots"><i></i><i></i><i></i></div></div>
</section>
<section class="specials">
    <div class="container"><div class="section-head"><div><h2>🔥 Today's Special</h2><p>Handpicked meals just for you</p></div><a class="mini-link" href="menu_public.php?featured=1">View All Specials</a></div>
    <div class="special-grid">
        <?php while($item=$specials->fetch_assoc()): ?>
        <a class="special-card" href="product.php?id=<?= (int)$item['id'] ?>"><img src="<?= h(img_path($item['image'])) ?>" alt="<?= h($item['food_name']) ?>" loading="lazy" decoding="async"><div><h3><?= h($item['food_name']) ?></h3><p><?= money($item['price']) ?> <span>★ <?= h($item['rating']) ?></span></p></div></a>
        <?php endwhile; ?>
    </div></div>
</section>
<section class="container menu-preview">
    <div class="section-head"><div><h2>Popular Foods</h2><p>Browse, add to cart, and checkout in minutes.</p></div><a class="mini-link green" href="menu_public.php">Open Full Menu</a></div>
    <div class="food-grid">
    <?php while($item=$popular->fetch_assoc()): ?>
        <article class="food-card"><a href="product.php?id=<?= (int)$item['id'] ?>"><img src="<?= h(img_path($item['image'])) ?>" alt="<?= h($item['food_name']) ?>" loading="lazy" decoding="async"></a><div class="food-body"><h3><?= h($item['food_name']) ?></h3><div class="price-rating"><b><?= money($item['price']) ?></b><span>★ <?= h($item['rating']) ?></span></div><p><?= h($item['description']) ?></p><form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="btn btn-small">🛒 Add to Cart</button></form></div></article>
    <?php endwhile; ?>
    </div>
</section>

<section class="container experience-section">
    <div class="section-head">
        <div><h2>Crafted for a better food experience</h2><p>From kitchen preparation to customer moments, every touchpoint now feels more premium.</p></div>
        <a class="mini-link green" href="menu_public.php">See Signature Meals</a>
    </div>
    <div class="experience-grid">
        <article class="experience-card experience-wide">
            <img src="<?= h(asset('assets/images/chef-signature.jpg')) ?>" alt="Chef plating a signature dish" loading="lazy" decoding="async">
            <div class="experience-copy">
                <span class="eyebrow">Prepared with passion</span>
                <h3>Chef-crafted presentation that builds appetite instantly</h3>
                <p>We upgraded the visual experience with refined food photography and a stronger premium restaurant feel across the site.</p>
            </div>
        </article>
        <article class="experience-card">
            <img src="<?= h(asset('assets/images/ambience-dining.jpg')) ?>" alt="Guests sharing a meal in a warm restaurant ambience" loading="lazy" decoding="async">
            <div class="experience-copy">
                <span class="eyebrow">Warm ambience</span>
                <h3>A social dining vibe your customers can feel</h3>
                <p>People-focused imagery makes the brand more inviting, premium, and trustworthy.</p>
            </div>
        </article>
        <article class="experience-card">
            <img src="<?= h(asset('assets/images/signature-steak.jpg')) ?>" alt="Premium plated steak dish" loading="lazy" decoding="async">
            <div class="experience-copy">
                <span class="eyebrow">Premium plates</span>
                <h3>Rich visuals for special dishes and menu highlights</h3>
                <p>Sharper imagery helps menu items stand out and makes the storefront feel more polished.</p>
            </div>
        </article>
    </div>
</section>

<section class="container showcase-block">
    <div class="showcase-copy">
        <span class="eyebrow">Modern restaurant experience</span>
        <h2>Beautiful online ordering that looks as good as the food</h2>
        <p>Reens Foodie Hub now combines real food imagery, improved typography, responsive layouts, fast loading assets, and a cleaner customer journey from browsing to checkout.</p>
        <ul class="feature-list">
            <li>Realistic food and lifestyle imagery across key sections</li>
            <li>Cleaner typography using modern web fonts</li>
            <li>Improved mobile layout, spacing, and CTA visibility</li>
            <li>Optimized images for faster page loading</li>
        </ul>
    </div>
    <div class="showcase-media"><img src="<?= h(asset('assets/images/ambience-dining.jpg')) ?>" alt="Friends enjoying dinner at Reens Foodie Hub" loading="lazy" decoding="async"></div>
</section>
<section class="container info-grid-section">
    <article class="info-card large">
        <div class="info-copy">
            <span class="eyebrow">Flexible payments</span>
            <h2>Simple, secure checkout built into the experience</h2>
            <p>Customers can place orders with confidence using M-Pesa, card payment, or cash on delivery. The checkout flow is designed to feel clear, modern, and trustworthy.</p>
            <div class="mini-badges"><span>M-Pesa</span><span>Visa / Mastercard</span><span>Cash on Delivery</span></div>
        </div>
        <img src="<?= h(asset('assets/images/payment-methods.png')) ?>" alt="Supported payment methods for Reens Foodie Hub" loading="lazy" decoding="async">
    </article>
    <article class="info-card large">
        <div class="info-copy">
            <span class="eyebrow">Signature dishes</span>
            <h2>Showcase menu highlights with rich, appetizing visuals</h2>
            <p>Menu cards now use more realistic photography so featured dishes look more premium and persuasive to customers.</p>
            <div class="mini-badges"><span>High quality</span><span>Responsive</span><span>Fast loading</span></div>
        </div>
        <img src="<?= h(asset('assets/images/signature-steak.jpg')) ?>" alt="Signature meal photography for Reens Foodie Hub" loading="lazy" decoding="async">
    </article>
</section>

<section class="testimonials container"><h2>What Our Customers Say</h2><div class="testimonial-grid"><div class="quote">★★★★★<p>The food is always amazing and fresh. Reens Foodie Hub never disappoints!</p><b>– Mary Wanjiku</b></div><div class="quote">★★★★★<p>Fast delivery, friendly service and the meals are top-notch.</p><b>– Kevin Otieno</b></div><div class="quote">★★★★★<p>My go-to place for delicious meals. Highly recommended!</p><b>– Diana Moraa</b></div></div></section>
<?php include 'includes/public_footer.php'; ?>
