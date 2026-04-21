<?php 
require_once 'includes/header.php'; 
requireLogin();

// Handle Actions
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($_GET['action'] == 'increase') {
        $_SESSION['cart'][$id]++;
    } elseif ($_GET['action'] == 'decrease') {
        if ($_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit;
}

// Handle Checkout
if (isset($_POST['checkout'])) {
    $total = getCartTotal($pdo);
    if ($total > 0) {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $orderId = $pdo->lastInsertId();
        
        foreach ($_SESSION['cart'] as $pid => $qty) {
            $product = getProductById($pdo, $pid);
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $pid, $qty, $product['price']]);
        }
        
        $_SESSION['cart'] = [];
        $checkoutSuccess = true;
    }
}

$cartItems = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $product = getProductById($pdo, $id);
    if ($product) {
        $product['quantity'] = $qty;
        $cartItems[] = $product;
    }
}
?>

<h1>Your Shopping Cart</h1>

<?php if (isset($checkoutSuccess)): ?>
    <div class="hero" style="background: var(--success); margin-top: 2rem;">
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for shopping with SmartCart. Your order ID is #<?php echo $orderId; ?>.</p>
        <a href="products.php" class="btn btn-outline" style="color: white; border-color: white;">Continue Shopping</a>
    </div>
<?php elseif (empty($cartItems)): ?>
    <div style="text-align: center; padding: 4rem;">
        <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
        <h2>Your cart is empty</h2>
        <p style="margin-bottom: 2rem;">Looks like you haven't added anything yet.</p>
        <a href="products.php" class="btn btn-primary">Start Shopping</a>
    </div>
<?php else: ?>
    <div class="cart-container">
        <div class="cart-items">
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <img src="<?php echo h($item['image']); ?>" alt="" style="width: 80px; height: 80px; border-radius: 0.5rem; object-fit: cover;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1rem;"><?php echo h($item['name']); ?></h3>
                        <p style="color: var(--text-light); font-size: 0.875rem;">$<?php echo number_format($item['price'], 2); ?></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <a href="cart.php?action=decrease&id=<?php echo $item['id']; ?>" class="btn btn-outline btn-sm" style="padding: 0.25rem 0.5rem;">-</a>
                        <span><?php echo $item['quantity']; ?></span>
                        <a href="cart.php?action=increase&id=<?php echo $item['id']; ?>" class="btn btn-outline btn-sm" style="padding: 0.25rem 0.5rem;">+</a>
                    </div>
                    <div style="font-weight: 700; width: 80px; text-align: right;">
                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </div>
                    <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" style="color: var(--danger); margin-left: 1rem;">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Order Summary</h2>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span>Subtotal</span>
                <span>$<?php echo number_format(getCartTotal($pdo), 2); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <span>Shipping</span>
                <span style="color: var(--success);">Free</span>
            </div>
            <hr style="margin: 1rem 0; border: none; border-top: 1px solid var(--border);">
            <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 1.25rem; margin-bottom: 2rem;">
                <span>Total</span>
                <span>$<?php echo number_format(getCartTotal($pdo), 2); ?></span>
            </div>
            
            <form method="POST">
                <button type="submit" name="checkout" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">
                    Proceed to Checkout
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
