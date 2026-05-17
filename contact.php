<?php
require_once __DIR__ . '/includes/functions.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') { $sent = true; }
$pageTitle = 'Contact';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="section page-padding">
    <div class="container" style="max-width:600px;">
        <div class="section-title" style="text-align:left;">
            <h1>Contact <span class="accent">Us</span></h1>
            <p style="margin:0;">Have a question or suggestion? We'd love to hear from you.</p>
        </div>

        <?php if ($sent): ?>
        <div class="flash flash--success" style="margin:0 0 20px;">
            Thank you! Your message has been received. We'll get back to you soon.
        </div>
        <?php endif; ?>

        <div class="card" style="transform:none;">
            <form method="POST" data-validate>
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required placeholder="Full name">
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="you@university.edu">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required placeholder="Write your message…" rows="5"></textarea>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Send Message</button>
            </form>
        </div>
    </div>
</main>

<?php
$extraJS = 'validation.js';
require_once __DIR__ . '/includes/footer.php';
?>
