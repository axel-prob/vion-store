<?php
$pageTitle = 'FAQ';
require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Frequently Asked Questions</h1>
        <p>Everything you need to know about shopping at VION.</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>›</span> <span>FAQ</span></div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:800px;">

        <?php
        $faqs = [
            ['q' => 'What payment methods do you accept?', 'a' => 'We accept MTN Mobile Money, Airtel Money, Visa and Mastercard (via Stripe), and Cash on Delivery in select areas. All online payments are encrypted and 100% secure.'],
            ['q' => 'How long does delivery take?', 'a' => 'Delivery within Lusaka takes 1–2 business days. Other major cities (Kitwe, Ndola, Livingstone) take 2–4 business days. Remote areas may take up to 7 business days.'],
            ['q' => 'Do you offer free shipping?', 'a' => 'Yes! Orders over K2,000 qualify for free standard shipping within Zambia. Below that, a flat shipping fee of K150 applies.'],
            ['q' => 'How do I pay with MTN Mobile Money?', 'a' => 'At checkout, select "Mobile Money," enter your MTN number, and place the order. You will receive a USSD pop-up on your phone to approve the payment with your PIN. Alternatively, dial *165# to approve pending payments.'],
            ['q' => 'How do I pay with Airtel Money?', 'a' => 'Select Airtel Money at checkout, enter your number, and you can approve via the Airtel Money app or by dialing *778#. A prompt will guide you through the payment.'],
            ['q' => 'Can I return a product?', 'a' => 'Yes, we offer a 7-day return policy on unopened products in original packaging. For hygiene reasons, opened cosmetics and skincare products cannot be returned unless they are defective. Contact us at ' . EMAIL . ' to initiate a return.'],
            ['q' => 'Are your products genuine?', 'a' => 'Absolutely. All products are 100% authentic, sourced directly from authorized distributors and brand representatives. We never stock counterfeit products.'],
            ['q' => 'Do you have physical stores?', 'a' => 'Yes! We have stores in Lusaka (Cairo Road CBD), Kitwe (Parklands Shopping Centre), and Ndola (Main Street). Visit our Store Locator for exact addresses and opening hours.'],
            ['q' => 'Can I cancel my order?', 'a' => 'Orders can be cancelled within 2 hours of placement if they have not yet been processed for shipping. Contact us immediately via phone or WhatsApp at ' . PHONE . '.'],
            ['q' => 'Do you offer wholesale or bulk pricing?', 'a' => 'Yes! We offer special pricing for salons, spas, resellers, and bulk buyers. Contact us via the contact form or email to discuss wholesale options.'],
            ['q' => 'How do I track my order?', 'a' => 'Once your order is dispatched, you will receive an SMS with tracking information. You can also call us on ' . PHONE . ' to get an update on your order.'],
        ];
        foreach ($faqs as $i => $faq):
        ?>
        <div style="border:1px solid var(--border);border-radius:8px;margin-bottom:12px;overflow:hidden;">
            <button onclick="toggleFaq(<?= $i ?>)"
                    style="width:100%;text-align:left;padding:20px 24px;font-size:0.95rem;font-weight:500;color:var(--charcoal);display:flex;justify-content:space-between;align-items:center;background:var(--white);"
                    id="faq-btn-<?= $i ?>">
                <span><?= sanitize($faq['q']) ?></span>
                <i class="fas fa-plus" style="font-size:0.8rem;color:var(--rose);flex-shrink:0;transition:transform 0.3s;" id="faq-icon-<?= $i ?>"></i>
            </button>
            <div id="faq-<?= $i ?>" style="display:none;padding:0 24px 20px;color:var(--mid);font-size:0.9rem;line-height:1.8;border-top:1px solid var(--border);">
                <div style="padding-top:16px;"><?= sanitize($faq['a']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>

        <div style="text-align:center;margin-top:48px;padding:40px;background:var(--cream);border-radius:12px;">
            <h3 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:12px;">Still have questions?</h3>
            <p style="color:var(--mid);margin-bottom:24px;">Our team is always happy to help. Reach out to us directly.</p>
            <a href="contact.php" class="btn btn-primary"><i class="fas fa-envelope"></i> Contact Us</a>
            <a href="tel:<?= PHONE ?>" class="btn btn-outline" style="margin-left:12px;"><i class="fas fa-phone-alt"></i> Call Us</a>
        </div>

    </div>
</section>

<script>
function toggleFaq(id) {
    const content = document.getElementById('faq-' + id);
    const icon = document.getElementById('faq-icon-' + id);
    const isOpen = content.style.display !== 'none';
    content.style.display = isOpen ? 'none' : 'block';
    icon.style.transform = isOpen ? '' : 'rotate(45deg)';
}
</script>

<?php require_once 'includes/footer.php'; ?>
