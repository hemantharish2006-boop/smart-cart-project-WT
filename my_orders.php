<?php 
require_once 'includes/header.php'; 
requireLogin();

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$myOrders = $stmt->fetchAll();
?>

<h1>My Order History</h1>

<?php if (empty($myOrders)): ?>
    <div style="text-align: center; padding: 4rem;">
        <i class="fas fa-box-open" style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
        <h2>No orders yet</h2>
        <p style="margin-bottom: 2rem;">You haven't placed any orders yet. Start shopping now!</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
<?php else: ?>
    <div style="display: grid; gap: 2rem; margin-top: 2rem;">
        <?php foreach ($myOrders as $order): 
            $itemsStmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
            $itemsStmt->execute([$order['id']]);
            $items = $itemsStmt->fetchAll();
        ?>
            <div style="background: var(--surface); padding: 1.5rem; border-radius: var(--radius); border: 1px solid var(--border);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1rem;">
                    <div>
                        <span style="color: var(--text-light); font-size: 0.875rem;">Order #<?php echo $order['id']; ?></span>
                        <div style="font-weight: 700;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                    </div>
                    <div style="text-align: right;">
                        <span style="background: var(--primary); color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; text-transform: uppercase;">
                            <?php echo $order['status']; ?>
                        </span>
                        <div style="font-size: 1.125rem; font-weight: 800; margin-top: 0.25rem;">$<?php echo number_format($order['total'], 2); ?></div>
                    </div>
                </div>
                
                <div style="display: grid; gap: 1rem;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img src="<?php echo h($item['image']); ?>" alt="" style="width: 50px; height: 50px; border-radius: 0.25rem; object-fit: cover;">
                            <div style="flex: 1;">
                                <div style="font-weight: 600;"><?php echo h($item['name']); ?></div>
                                <div style="font-size: 0.875rem; color: var(--text-light);">Quantity: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div style="font-weight: 600;">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
