<?php
require_once('sys_dbconnection.php');
$page_title = 'Contact Us - ' . BRAND_NAME;
$page_description = 'Contact the ' . BRAND_NAME . ' team for registration help, profile assistance and membership queries.';
$seo = mysqli_query($con, "SELECT * FROM seo WHERE catagory='contact'");
$seof = $seo ? mysqli_fetch_array($seo) : [];
$mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(BRAND_ADDRESS);
?>
<?php include('header3.php'); ?>

<main id="main">
  <?php $heroHeading='Contact Us';$heroLabel='Contact Us';include('includes/page-hero.php'); ?>

  <section class="mvv-section">
    <div class="mvv-container">
      <div class="mvv-contact-grid">
        <div>
          <div class="mvv-contact-card p-4 mb-4">
            <span class="mvv-icon"><i class="bi bi-building"></i></span>
            <h3>Our Office</h3>
            <p><?php echo BRAND_ADDRESS; ?></p>
          </div>
          <div class="mvv-contact-card p-4 mb-4">
            <span class="mvv-icon"><i class="bi bi-whatsapp"></i></span>
            <h3>WhatsApp Help</h3>
            <p>Connect with our team for quick registration, profile assistance and membership queries.</p>
            <a class="mvv-btn primary mt-3" href="https://wa.me/<?php echo BRAND_WHATSAPP; ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Chat on WhatsApp</a>
          </div>
          <div class="mvv-contact-card p-4">
            <span class="mvv-icon"><i class="bi bi-clock"></i></span>
            <h3>Working Hours</h3>
            <p><?php echo BRAND_HOURS; ?></p>
          </div>
        </div>

        <form method="post" action="emailsend" id="contact-form" class="mvv-form">
          <div class="mvv-eyebrow">Send us a message</div>
          <h2 class="mvv-title" style="font-size:clamp(1.8rem,3vw,2.6rem);">We're here to help, In shā' Allāh</h2>
          <div class="mvv-form-grid">
            <div class="mvv-field">
              <label>Your Name</label>
              <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="mvv-field">
              <label>Mobile Number</label>
              <input type="text" name="phone" placeholder="+91 XXXXX XXXXX" required>
            </div>
            <div class="mvv-field">
              <label>Your Email</label>
              <input type="email" name="email" placeholder="your@email.com" required>
            </div>
            <div class="mvv-field">
              <label>Subject</label>
              <input type="text" name="subject" placeholder="How can we help?" required>
            </div>
            <div class="mvv-field full">
              <label>Message</label>
              <textarea name="message" rows="6" placeholder="Write your message here..."></textarea>
            </div>
            <div class="full">
              <button type="submit" class="mvv-btn maroon w-100"><i class="bi bi-send-fill"></i> Send Message</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>

  <section class="mvv-section alt">
    <div class="mvv-container">
      <div class="mvv-two-col">
        <div>
          <div class="mvv-eyebrow">Contact details</div>
          <h2 class="mvv-title">Visit our office or write to our team</h2>
          <ul class="mvv-feature-list">
            <li><i class="bi bi-geo-alt-fill"></i><?php echo BRAND_ADDRESS; ?></li>
            <li><i class="bi bi-telephone-fill"></i><a href="tel:<?php echo BRAND_PHONE_RAW; ?>"><?php echo BRAND_PHONE; ?></a></li>
            <li><i class="bi bi-envelope-fill"></i><a href="mailto:<?php echo BRAND_EMAIL; ?>"><?php echo BRAND_EMAIL; ?></a></li>
            <li><i class="bi bi-clock-fill"></i><?php echo BRAND_HOURS; ?></li>
          </ul>
          <a href="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>" class="mvv-btn primary" target="_blank" rel="noopener"><i class="bi bi-map-fill"></i> Get Directions</a>
        </div>
        <div class="mvv-map">
          <div>
            <i class="bi bi-geo-alt-fill" style="font-size:3rem;color:var(--mvv-gold);"></i>
            <h3 class="mt-3"><?php echo BRAND_SHORT; ?></h3>
            <p><?php echo BRAND_ADDRESS; ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include('footer3.php'); ?>
