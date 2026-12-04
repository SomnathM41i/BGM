<?php
require_once('sys_dbconnection.php');
$page_title = 'About Us - ' . BRAND_NAME;
$page_description = 'About ' . BRAND_NAME . ' — a trusted, family-first matrimonial service for the Bagwan community.';
// Admin-editable "About" text from the CMS (Console → CMS → aboutus)
$qry1 = "SELECT * FROM cms WHERE link ='aboutus'";
$result = mysqli_query($con, $qry1);
$row = $result ? mysqli_fetch_array($result) : [];
$txt = isset($row['content']) ? $row['content'] : '';
?>
<?php include('header3.php'); ?>

<main id="main">

  <?php $heroHeading='About Us';$heroLabel='About Us';include('includes/page-hero.php'); ?>

  <!-- SECTION 1: Our Story -->
  <section class="section">
    <div class="container about-grid">
      <div class="about-art about-photo-card">
        <div class="about-emblem">
          <img src="img/about-couple.jpg" alt="A happily married Muslim couple" loading="lazy">
        </div>
      </div>
      <article class="content-card">
        <span class="section-kicker">Our story</span>
        <h2 class="section-title">Welcome to <?php echo BRAND_NAME; ?></h2>
        <p><?php echo BRAND_NAME; ?> was created with one purpose — to help Bagwan families find the right <em>humsafar</em> for their sons and daughters in a way that is respectful, private and rooted in our values.</p>
        <p>We understand that a rishta is not only between two people but between two families. That is why every profile is reviewed by our team, members decide who can see their photos and contact details, and our staff are always available to guide parents and candidates through each step towards a blessed nikah.</p>
      </article>
    </div>
  </section>

  <!-- SECTION 2: CMS content + values -->
  <section class="section section-soft">
    <div class="container content-card">
      <?php if (trim(strip_tags($txt)) !== '') { echo $txt; } ?>
      <h3 class="section-title" style="font-size:1.6rem">What we stand for</h3>
      <ul>
        <li><b>Verified profiles</b> — every registration is reviewed before it goes live.</li>
        <li><b>Privacy first</b> — photo and contact visibility stay in your control.</li>
        <li><b>For every situation</b> — first marriages, divorced, widowed and specially-abled members are all welcome.</li>
        <li><b>Personal assistance</b> — real people to help you, not just an app.</li>
      </ul>
      <div class="signature">
        JazakAllah Khair,<br>
        <b>Team <?php echo BRAND_NAME; ?></b>
      </div>
    </div>
  </section>

  <!-- SECTION 3: Commitments -->
  <section class="section">
    <div class="container">
      <div class="stats">
        <div class="stat">
          <strong>100%</strong>
          <span>Profiles reviewed</span>
        </div>
        <div class="stat">
          <strong>Private</strong>
          <span>You control visibility</span>
        </div>
        <div class="stat">
          <strong>Personal</strong>
          <span>Dedicated support team</span>
        </div>
      </div>
    </div>
  </section>

</main>

<?php include('footer3.php'); ?>
