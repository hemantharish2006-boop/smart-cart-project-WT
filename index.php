<?php 
require_once 'includes/header.php'; 
$featuredProducts = array_slice(getProducts($pdo), 0, 3);
?>

<section class="hero" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/hero.png'); background-size: cover; background-position: center;">
    <h1>Next-Gen Shopping with AI</h1>
    <p>Discover products curated for you. SmartCart uses intelligent logic to help you find exactly what you need.</p>
    <div class="hero-btns">
        <a href="products.php" class="btn btn-primary">Shop Now</a>
        <a href="about.php" class="btn btn-outline" style="color: white; border-color: white;">Learn More</a>
    </div>
</section>

<section class="featured">
    <h2 style="margin-bottom: 2rem;">Featured Products</h2>
    <div class="product-grid">
        <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card">
                <img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>" class="product-image">
                <div class="product-info">
                    <div class="product-category"><?php echo h($product['category']); ?></div>
                    <h3 class="product-name"><?php echo h($product['name']); ?></h3>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <a href="products.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="cta" style="margin-top: 4rem; text-align: center; background: var(--surface); padding: 4rem; border-radius: var(--radius); border: 1px solid var(--border);">
    <h2>Join the AI Shopping Revolution</h2>
    <p style="color: var(--text-light); margin: 1rem 0 2rem;">Create an account today and get personalized recommendations.</p>
    <a href="register.php" class="btn btn-primary">Create Account</a>
</section>

<?php require_once 'includes/footer.php'; ?>
