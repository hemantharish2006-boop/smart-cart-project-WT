<?php 
require_once 'includes/header.php'; 

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    if (!isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = 0;
    }
    $_SESSION['cart'][$productId]++;
    
    // For Smart Suggestions (UI Trigger)
    $product = getProductById($pdo, $productId);
    $addedProduct = $product['name'];
    $addedCategory = $product['category'];
    $showToast = "Added " . h($addedProduct) . " to cart!";
}

$category = isset($_GET['category']) ? $_GET['category'] : null;
$products = getProducts($pdo, $category);
$categories = $pdo->query("SELECT DISTINCT category FROM products")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="products-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Our Products</h1>
    <div class="filters">
        <form action="products.php" method="GET">
            <select name="category" onchange="this.form.submit()" class="form-control" style="width: 200px;">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo h($cat); ?>" <?php echo $category == $cat ? 'selected' : ''; ?>>
                        <?php echo h($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<div class="product-grid">
    <?php if (empty($products)): ?>
        <p>No products found.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>" class="product-image">
                <div class="product-info">
                    <div class="product-category"><?php echo h($product['category']); ?></div>
                    <h3 class="product-name"><?php echo h($product['name']); ?></h3>
                    <p style="font-size: 0.875rem; color: var(--text-light); margin-bottom: 1rem;"><?php echo h($product['description']); ?></p>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Smart Suggestions Container -->
<div id="smart-suggestions" class="suggestions-section <?php echo isset($addedProduct) ? '' : 'hidden'; ?>">
    <!-- Populated by JS -->
</div>

<?php if (isset($showToast)): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast("<?php echo $showToast; ?>");
        <?php if (isset($addedProduct)): ?>
            showSmartSuggestions("<?php echo h($addedProduct); ?>", "<?php echo h($addedCategory); ?>");
        <?php endif; ?>
    });
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
