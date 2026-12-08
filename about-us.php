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

  <?php if (trim(strip_tags((string)$txt)) !== '') { /* Admin-editable text: Console -> CMS -> About Us */ ?>
  <section class="section">
    <div class="container about-grid">
      <div class="about-art about-photo-card">
        <div class="about-emblem">
          <img src="img/about-couple.jpg" alt="A happily married Muslim couple" loading="lazy">
        </div>
      </div>
      <article class="content-card"><?php echo $txt; ?></article>
    </div>
  </section>
  <?php } else { /* fallback if the CMS text is ever emptied */ ?>
  <!-- SECTION 1: Welcome (content supplied by the owner, Dec 2026) -->
  <section class="section">
    <div class="container about-grid">
      <div class="about-art about-photo-card">
        <div class="about-emblem">
          <img src="img/about-couple.jpg" alt="A happily married Muslim couple" loading="lazy">
        </div>
      </div>
      <article class="content-card">
        <span class="section-kicker">🌹 बागवान हमसफर MATRIMONY 🌹</span>
        <h2 class="section-title">रिश्तों का विश्वास, खुशियों की नई शुरुआत!</h2>
        <p>बागवान हमसफर Matrimony में आपका हार्दिक स्वागत है।</p>
        <p>शादी सिर्फ दो लोगों का मिलन नहीं, बल्कि दो परिवारों के बीच प्यार, विश्वास, सम्मान और रिश्तों का खूबसूरत बंधन है।</p>
        <p>इसी सोच के साथ हमने बागवान समाज के विवाह योग्य युवक-युवतियों के लिए एक विश्वसनीय वैवाहिक मंच की शुरुआत की है।</p>
        <p>हमारा उद्देश्य बागवान समाज के युवक-युवतियों को उनकी शिक्षा, व्यवसाय, पारिवारिक पृष्ठभूमि, पसंद और अपेक्षाओं के अनुसार एक योग्य जीवनसाथी तलाशने में मदद करना है।</p>
        <p>हम समझते हैं कि जीवनसाथी का चुनाव जीवन का सबसे महत्वपूर्ण निर्णय होता है। इसलिए हमारा प्रयास है कि विवाह योग्य युवक-युवतियों और उनके परिवारों को एक अच्छा, सरल और भरोसेमंद मंच उपलब्ध कराया जाए।</p>
      </article>
    </div>
  </section>

  <!-- SECTION 2: Mission, vision, founder, office -->
  <section class="section section-soft">
    <div class="container content-card">
      <h3 class="section-title" style="font-size:1.6rem">🌸 हमारा उद्देश्य (Our Mission)</h3>
      <p>बागवान समाज के विवाह इच्छुक युवक-युवतियों के लिए योग्य रिश्ते उपलब्ध कराना और दो परिवारों को एक खूबसूरत रिश्ते में जोड़ना।</p>
      <h3 class="section-title" style="font-size:1.6rem">🌸 हमारा लक्ष्य (Our Vision)</h3>
      <p>समाज में विवाह संबंधों को जोड़ने की प्रक्रिया को सरल, पारदर्शी और विश्वसनीय बनाना।</p>
      <h3 class="section-title" style="font-size:1.6rem">👩‍💼 Founder &amp; Owner</h3>
      <p><b>श्रीमती तबस्सुम बागवान</b><br>व्यवसाय: स्कूल शिक्षिका (School Teacher)</p>
      <h3 class="section-title" style="font-size:1.6rem">📍 कार्यालय का पता</h3>
      <p>एड. बालासाहेब नगर, लोणंद,<br>तहसील – खंडाला, जिला – सातारा,<br>महाराष्ट्र – 415521.</p>
      <h3 class="section-title" style="font-size:1.6rem">❤️ बागवान हमसफर Matrimony</h3>
      <p><b>हमारा संकल्प</b><br>"एक रिश्ता विश्वास का, एक साथ जिंदगी भर का!"<br>आपका हमसफर, हमारी कोशिश!</p>
      <div class="signature">
        🌹 बागवान हमसफर Matrimony – जहाँ रिश्ते जुड़ते हैं विश्वास से और बनते हैं जिंदगी भर के लिए। ❤️
      </div>
    </div>
  </section>

  <?php } ?>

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
