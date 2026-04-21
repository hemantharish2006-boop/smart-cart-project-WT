<?php 
require_once 'includes/header.php'; 
requireAdmin();

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: admin.php?msg=Product deleted");
    exit;
}

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $desc = $_POST['description'];
    
    $stmt = $pdo->prepare("INSERT INTO products (name, price, category, description, image) VALUES (?, ?, ?, ?, 'images/laptop.png')");
    $stmt->execute([$name, $price, $category, $desc]);
    header("Location: admin.php?msg=Product added");
    exit;
}

// Handle Edit Product
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $desc = $_POST['description'];
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, category = ?, description = ? WHERE id = ?");
    $stmt->execute([$name, $price, $category, $desc, $id]);
    header("Location: admin.php?msg=Product updated");
    exit;
}

// Get Product for Editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_product = getProductById($pdo, $_GET['edit']);
}

$products = getProducts($pdo);
$orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Admin Dashboard</h1>
    <a href="#add-form" class="btn btn-primary">Add New Product</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div style="background: #dcfce7; color: #15803d; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 2rem;">
        <?php echo h($_GET['msg']); ?>
    </div>
<?php endif; ?>

<section style="margin-bottom: 4rem;">
    <h2>Manage Products</h2>
    <div style="background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; margin-top: 1rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f1f5f9; text-align: left;">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">Category</th>
                    <th style="padding: 1rem;">Price</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem;"><?php echo $p['id']; ?></td>
                        <td style="padding: 1rem; font-weight: 600;"><?php echo h($p['name']); ?></td>
                        <td style="padding: 1rem;"><?php echo h($p['category']); ?></td>
                        <td style="padding: 1rem;">$<?php echo number_format($p['price'], 2); ?></td>
                        <td style="padding: 1rem; display: flex; gap: 1rem;">
                            <a href="admin.php?edit=<?php echo $p['id']; ?>#edit-form" style="color: var(--primary);">Edit</a>
                            <a href="admin.php?delete=<?php echo $p['id']; ?>" style="color: var(--danger);" onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section style="margin-bottom: 4rem;">
    <h2>Recent Orders</h2>
    <div style="background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; margin-top: 1rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f1f5f9; text-align: left;">
                    <th style="padding: 1rem;">Order ID</th>
                    <th style="padding: 1rem;">User</th>
                    <th style="padding: 1rem;">Total</th>
                    <th style="padding: 1rem;">Date</th>
                    <th style="padding: 1rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): 
                    $orderItems = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $orderItems->execute([$o['id']]);
                    $items = $orderItems->fetchAll();
                ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem;">#<?php echo $o['id']; ?></td>
                        <td style="padding: 1rem;"><?php echo h($o['username']); ?></td>
                        <td style="padding: 1rem; font-weight: 700;">$<?php echo number_format($o['total'], 2); ?></td>
                        <td style="padding: 1rem;"><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                        <td style="padding: 1rem;">
                            <div style="font-size: 0.75rem; color: var(--text-light); margin-bottom: 0.5rem;">
                                <?php foreach ($items as $item): ?>
                                    <div><?php echo h($item['name']); ?> x <?php echo $item['quantity']; ?></div>
                                <?php endforeach; ?>
                            </div>
                            <span style="background: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 999px; font-size: 0.75rem;">
                                <?php echo strtoupper($o['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section style="margin-bottom: 4rem;">
    <h2>Customer Messages</h2>
    <div style="background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; margin-top: 1rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f1f5f9; text-align: left;">
                    <th style="padding: 1rem;">From</th>
                    <th style="padding: 1rem;">Subject</th>
                    <th style="padding: 1rem;">Message</th>
                    <th style="padding: 1rem;">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr><td colspan="4" style="padding: 1rem; text-align: center;">No messages yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($messages as $m): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem;">
                                <strong><?php echo h($m['name']); ?></strong><br>
                                <span style="font-size: 0.75rem; color: var(--text-light);"><?php echo h($m['email']); ?></span>
                            </td>
                            <td style="padding: 1rem; font-weight: 600;"><?php echo h($m['subject']); ?></td>
                            <td style="padding: 1rem; max-width: 400px;"><?php echo h($m['message']); ?></td>
                            <td style="padding: 1rem; white-space: nowrap;"><?php echo date('M d, Y', strtotime($m['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if ($edit_product): ?>
<section id="edit-form" style="max-width: 600px; margin-bottom: 4rem;">
    <h2>Edit Product: <?php echo h($edit_product['name']); ?></h2>
    <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius); border: 1px solid var(--border); margin-top: 1rem;">
        <form action="admin.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" required value="<?php echo h($edit_product['name']); ?>">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $edit_product['price']; ?>">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" required value="<?php echo h($edit_product['category']); ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo h($edit_product['description']); ?></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" name="update_product" class="btn btn-primary" style="flex: 1; justify-content: center;">Update Product</button>
                <a href="admin.php" class="btn btn-outline" style="flex: 1; justify-content: center;">Cancel</a>
            </div>
        </form>
    </div>
</section>
<?php endif; ?>

<section id="add-form" style="max-width: 600px;">
    <h2>Add New Product</h2>
    <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius); border: 1px solid var(--border); margin-top: 1rem;">
        <form action="admin.php" method="POST">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" name="add_product" class="btn btn-primary" style="width: 100%; justify-content: center;">Add Product</button>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
