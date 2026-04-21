<?php 
require_once 'includes/header.php'; 

if (isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $subject, $message]);
    
    $success = "Thank you! Your message has been sent. We'll get back to you soon.";
}
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem; align-items: start;">
        <div>
            <h1>Contact Us</h1>
            <p style="color: var(--text-light); margin: 1rem 0 2rem;">Have questions about SmartCart? We're here to help.</p>
            
            <div style="display: grid; gap: 1.5rem;">
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Email</div>
                        <div style="color: var(--text-light);">support@smartcart.ai</div>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Phone</div>
                        <div style="color: var(--text-light);">+1 (555) 000-0000</div>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700;">Office</div>
                        <div style="color: var(--text-light);">123 Tech Avenue, Silicon Valley, CA</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="background: var(--surface); padding: 2.5rem; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
            <?php if (isset($success)): ?>
                <div style="background: #dcfce7; color: #15803d; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" class="form-control" required placeholder="How can we help?">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" required placeholder="Your message here..."></textarea>
                </div>
                <button type="submit" name="send_message" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
