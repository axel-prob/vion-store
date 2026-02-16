<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        // In production: send email via mail() or SMTP (PHPMailer)
        // mail(EMAIL, "Contact: $subject", "$name\n$email\n\n$message");
        $success = true;
    } else {
        $error = 'Please fill in all required fields with valid information.';
    }
}
?>

<div class="page-banner">
    <div class="container">
        <h1>Get In Touch</h1>
        <p>We'd love to hear from you. Our team is always ready to help.</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>›</span> <span>Contact</span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:60px;align-items:start;">

            <!-- Contact Info -->
            <div>
                <p class="section-subtitle" style="text-align:left">Reach Us</p>
                <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:24px;">We're Here For You</h2>
                <p style="color:var(--mid);margin-bottom:36px;line-height:1.8;">Have a question about a product, an order, or just want to say hello? Reach out and we'll respond within 24 hours.</p>

                <?php
                $contacts = [
                    ['icon' => 'fa-phone-alt', 'title' => 'Phone', 'lines' => [PHONE, STORE_HOURS]],
                    ['icon' => 'fa-envelope', 'title' => 'Email', 'lines' => [EMAIL]],
                    ['icon' => 'fa-map-marker-alt', 'title' => 'Main Store', 'lines' => ['Cairo Road, Lusaka', 'Near Shoprite CBD']],
                ];
                foreach ($contacts as $c):
                ?>
                <div style="display:flex;gap:16px;margin-bottom:28px;">
                    <div style="width:48px;height:48px;background:var(--rose-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--rose);font-size:1rem;flex-shrink:0;">
                        <i class="fas <?= $c['icon'] ?>"></i>
                    </div>
                    <div>
                        <p style="font-weight:600;font-size:0.88rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px;"><?= $c['title'] ?></p>
                        <?php foreach ($c['lines'] as $line): ?>
                        <p style="color:var(--mid);font-size:0.9rem;"><?= sanitize($line) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <div style="margin-top:32px;">
                    <p style="font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;font-weight:500;margin-bottom:14px;">Follow Us</p>
                    <div style="display:flex;gap:12px;">
                        <a href="#" style="width:40px;height:40px;border:1.5px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--mid);transition:all 0.3s;" onmouseover="this.style.background='var(--rose)';this.style.color='white';this.style.borderColor='var(--rose)'" onmouseout="this.style.background='';this.style.color='var(--mid)';this.style.borderColor='var(--border)'"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="width:40px;height:40px;border:1.5px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--mid);transition:all 0.3s;" onmouseover="this.style.background='var(--rose)';this.style.color='white';this.style.borderColor='var(--rose)'" onmouseout="this.style.background='';this.style.color='var(--mid)';this.style.borderColor='var(--border)'"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="width:40px;height:40px;border:1.5px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--mid);transition:all 0.3s;" onmouseover="this.style.background='var(--rose)';this.style.color='white';this.style.borderColor='var(--rose)'" onmouseout="this.style.background='';this.style.color='var(--mid)';this.style.borderColor='var(--border)'"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background:var(--white);border-radius:16px;padding:40px;box-shadow:var(--shadow-md);">
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div><strong>Message Sent!</strong><br>Thank you for reaching out. We'll get back to you within 24 hours.</div>
                </div>
                <?php endif; ?>
                <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= sanitize($error) ?></div><?php endif; ?>

                <form method="POST">
                    <?= csrfField() ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" placeholder="Jane Doe" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" placeholder="jane@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="+260 97 XXXXXXX">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject">
                            <option value="Order Enquiry">Order Enquiry</option>
                            <option value="Product Question">Product Question</option>
                            <option value="Returns & Refunds">Returns & Refunds</option>
                            <option value="Wholesale / Bulk">Wholesale / Bulk</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:16px;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
