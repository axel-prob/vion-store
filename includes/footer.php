</main>

<!-- Newsletter -->
<section class="newsletter-section">
  <div class="container">
    <div class="newsletter-inner">
      <div class="newsletter-text">
        <span class="section-eyebrow">Stay in the game</span>
        <h3>Join the VION Squad</h3>
        <p>Get early access to new drops, exclusive deals and training tips straight to your inbox.</p>
      </div>
      <form class="newsletter-form" id="newsletter-form">
        <?= csrfField() ?>
        <input type="email" name="email" placeholder="Enter your email address" required>
        <button type="submit" class="btn btn-primary">Subscribe ⚡</button>
      </form>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">

      <div class="footer-col">
        <div class="footer-logo">
          <span class="logo-text" style="font-family:var(--font-display);font-size:2.2rem;letter-spacing:.1em;color:var(--white)">VI<span style="color:var(--lime)">O</span>N</span>
          <span style="font-size:.58rem;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.3);display:block;margin-top:2px">Train Hard. Look Sharp.</span>
        </div>
        <p class="footer-desc">Premium sportswear for athletes, gym-goers and movers. Zambia's top destination for high-performance activewear and equipment.</p>
        <div class="social-links">
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Shop</h4>
        <ul class="footer-links">
          <li><a href="shop.php?category=women">Women</a></li>
          <li><a href="shop.php?category=men">Men</a></li>
          <li><a href="shop.php?category=equipment">Equipment</a></li>
          <li><a href="shop.php?category=running">Running</a></li>
          <li><a href="shop.php?new=1">New Arrivals</a></li>
          <li><a href="shop.php?sale=1">Sale ⚡</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Help</h4>
        <ul class="footer-links">
          <li><a href="about.php">About VION</a></li>
          <li><a href="faq.php">FAQ</a></li>
          <li><a href="faq.php#shipping">Shipping & Returns</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <li><a href="faq.php#sizing">Size Guide</a></li>
          <li><a href="account.php">My Account</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Contact</h4>
        <ul class="footer-contact">
          <li><i class="fas fa-phone-alt"></i><a href="tel:<?= PHONE ?>"><?= PHONE ?></a></li>
          <li><i class="fas fa-envelope"></i><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></li>
          <li><i class="fas fa-map-marker-alt"></i><span>Lusaka, Zambia</span></li>
          <li><i class="far fa-clock"></i><span><?= STORE_HOURS ?></span></li>
        </ul>
        <div class="pay-badges">
          <span class="pay-badge"><i class="fas fa-mobile-alt"></i> MTN MoMo</span>
          <span class="pay-badge"><i class="fas fa-mobile-alt"></i> Airtel</span>
          <span class="pay-badge"><i class="fab fa-cc-visa"></i> Visa</span>
          <span class="pay-badge"><i class="fab fa-cc-mastercard"></i> MC</span>
        </div>
      </div>

    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> VION Sportswear. All rights reserved.</p>
      <div class="footer-legal">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms & Conditions</a>
        <a href="admin/login.php" style="color:rgba(255,255,255,.2);font-size:.7rem">Admin</a>
      </div>
    </div>
  </div>
</footer>

<script src="https://js.stripe.com/v3/"></script>
<script>const SITE_URL='<?= SITE_URL ?>',CURRENCY_SYMBOL='<?= CURRENCY_SYMBOL ?>';</script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
