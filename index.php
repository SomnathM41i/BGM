<?php
/*
 * Public home page.
 * Rebuilt after the original index.php was overwritten by malware (Nov 2026).
 * Layout follows template/index.php; profiles come from the live `register` table.
 */
require_once('sys_dbconnection.php');
$page_title = 'Shivraj Maratha - Trusted Maratha Matrimony';

$heightMap = [
    13=>'5Ft', 14=>'5Ft 1 inch', 15=>'5Ft 2 inch', 16=>'5Ft 3 inch', 17=>'5Ft 4 inch', 18=>'5Ft 5 inch',
    19=>'5Ft 6 inch', 20=>'5Ft 7 inch', 21=>'5Ft 8 inch', 22=>'5Ft 9 inch', 23=>'5Ft 10 inch', 24=>'5Ft 11 inch',
    25=>'6Ft', 26=>'6Ft 1 inch', 27=>'6Ft 2 inch', 28=>'6Ft 3 inch', 29=>'6Ft 4 inch', 30=>'6Ft 5 inch',
];
for ($i = 1; $i <= 12; $i++) $heightMap[$i] = '4Ft' . ($i > 1 ? ' ' . ($i - 1) . ' inch' : '');

// Latest approved, visible profiles
$latestProfiles = [];
$res = mysqli_query($con, "SELECT MatriID, Name, Gender, Maritalstatus, Height, Education, Occupation, City, Dist,
                                  Photo1, Photo1Approve, photo_visibility, profile_location_type, DOB
                           FROM register
                           WHERE visibility<>'hidden' AND auto_approve='1'
                             AND Status NOT IN ('Banned','InActive') AND MatriID<>''
                           ORDER BY ID DESC LIMIT 8");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) $latestProfiles[] = $row;
}

include('header3.php');
?>

<style>
.home-match-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}
.home-match-card{display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--mvv-line,#eadfd3);border-radius:16px;background:#fff;box-shadow:0 8px 28px rgba(79,35,25,.07);transition:transform .2s,box-shadow .2s}
.home-match-card:hover{transform:translateY(-4px);box-shadow:0 15px 36px rgba(79,35,25,.13)}
.home-match-photo{width:100%;height:260px;object-fit:cover;background:#fff7ef}
.home-match-body{display:flex;flex:1;flex-direction:column;padding:16px}
.home-match-body h3{margin:0 0 4px;color:var(--mvv-maroon,#6b1a1a);font-size:1.02rem}
.home-match-meta{margin-bottom:14px;color:#7a6a60;font-size:.85rem;line-height:1.65}
.home-match-meta i{width:18px;color:var(--mvv-saffron,#E8612A)}
.home-match-action{margin-top:auto;display:block;text-align:center;padding:10px 13px;border-radius:8px;background:var(--mvv-maroon,#6b1a1a);color:#fff;font-size:.84rem;font-weight:700;text-decoration:none}
.home-match-action:hover{background:#8b2520;color:#fff}
@media(max-width:1050px){.home-match-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:760px){.home-match-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.home-match-grid{grid-template-columns:1fr}.home-match-photo{height:320px}}
</style>

<main id="main">

<section class="hero"><div class="container"><div class="hero-content">
  <span class="eyebrow">फक्त मराठा समाजासाठी · Since 2012</span>
  <h1>योग्य नात्यांची<br><em>विश्वासार्ह सुरुवात</em></h1>
  <p>शिवराज मराठा वधू वर सूचक केंद्र® — मराठा समाजातील वधू-वरांसाठी सन्माननीय, सुरक्षित आणि विश्वासार्ह विवाह माध्यम.</p>
  <div class="hero-actions">
    <a class="btn" href="signup">Enroll Bio-data <span>→</span></a>
    <a class="btn btn-outline" href="#search">Search Profiles</a>
  </div>
  <div class="hero-trust">
    <div><strong>12+</strong><span>Years of experience</span></div>
    <div><strong>8K+</strong><span>Happy Customers</span></div>
    <div><strong>100%</strong><span>Verified profiles</span></div>
  </div>
</div></div></section>

<section class="search-strip" id="search"><div class="container">
  <form class="search-box" action="public_profiles" method="get">
    <div class="field"><label for="looking">I'm looking for</label>
      <select id="looking" name="gender"><option value="Female">Bride</option><option value="Male">Groom</option></select></div>
    <div class="field"><label for="status">Category</label>
      <select id="status" name="marital_status"><option value="Unmarried">Unmarried</option><option value="Remarriage">Remarriage</option></select></div>
    <button class="btn" type="submit">Search Profiles</button>
  </form>
</div></section>

<section class="section"><div class="container about-grid reveal">
  <div class="about-art" role="img" aria-label="Shivraj Maratha emblem"><div class="about-emblem"><div><b>शिवराज</b><br>मराठा वधू वर सूचक केंद्र</div></div></div>
  <div class="about-copy">
    <span class="section-kicker">Welcome to Shivraj Maratha</span>
    <h2 class="section-title">शिवराज मराठा वधू वर सूचक केंद्र®</h2>
    <p>छत्रपती शिवाजी महाराजांच्या पदस्पर्शाने पावन झालेल्या व मराठ्यांची राजधानी असलेल्या सातारा जिल्ह्यामधे हेड ऑफिस असून गेल्या अनेक वर्षांपासून मराठा समाजातील वधु - वरांचे विवाह जमवणारी देशातील एक विश्वसनीय विवाह माध्यम म्हणून आम्ही काम करत आलेलो आहे.</p>
    <p>आपल्या विवाह केंद्रामध्ये फक्त मराठा समाजातील मुला व मुलींचीच नावे नोंद केली जातात. त्यामध्ये प्रथम वधु व वर, तसेच घटस्फोटित, विधवा, विधुर व अपंग स्थळांची नोंदणी केली जाते.</p>
    <div class="feature-row">
      <div class="mini-feature"><b>Verified</b><span>Authentic profiles</span></div>
      <div class="mini-feature"><b>Private</b><span>Your data is safe</span></div>
      <div class="mini-feature"><b>Personal</b><span>Assistant facility</span></div>
    </div>
    <a class="btn btn-outline" href="about-us">Know More →</a>
  </div>
</div></section>

<section class="section section-soft"><div class="container">
  <div class="section-head"><div><span class="section-kicker">Simple &amp; transparent</span><h2 class="section-title">Our Process</h2></div>
    <p class="section-intro">Your journey from registration to finding the right match—made simple in four clear steps.</p></div>
  <div class="process-grid reveal">
    <article class="process-card"><span class="process-number">01</span><h3>SUBMIT ENROLL FORM</h3><p>Submit your Bio-Data/Profile through Enroll Link.</p></article>
    <article class="process-card"><span class="process-number">02</span><h3>APPROVED BY BACKEND TEAM</h3><p>Backend team approves your Bio-Data and sends an SMS for payment.</p></article>
    <article class="process-card"><span class="process-number">03</span><h3>MAKE MEMBERSHIP PAYMENT</h3><p>Make a payment as per SMS instruction on your mobile.</p></article>
    <article class="process-card"><span class="process-number">04</span><h3>PROFILE LIVE ON WEBSITE</h3><p>After payment your biodata/profile goes live automatically.</p></article>
  </div>
</div></section>

<?php if ($latestProfiles) { ?>
<section class="section" id="profiles"><div class="container">
  <div class="section-head"><div><span class="section-kicker">Newly registered</span><h2 class="section-title">Latest BioData</h2></div>
    <a class="btn btn-outline" href="public_profiles">View All Profiles</a></div>
  <div class="home-match-grid">
  <?php foreach ($latestProfiles as $p) {
      $photo = 'images/nophoto.jpg';
      if (!empty($p['Photo1']) && $p['Photo1'] !== 'nophoto.jpg' && ($p['Photo1Approve'] ?? '') === 'Yes'
          && (($p['photo_visibility'] ?? '') === 'allphoto'
              || (($p['photo_visibility'] ?? '') === 'paidphoto' && ($_SESSION['Status'] ?? '') === 'Paid'))) {
          $photo = 'photoprocess.php?image=' . rawurlencode('gallary/' . $p['Photo1']) . '&square=500';
      }
      $born = !empty($p['DOB']) ? (int)date('Y', strtotime($p['DOB'])) : 0;
      $height = $heightMap[(int)$p['Height']] ?? '';
      $location = implode(', ', array_filter([$p['City'] ?? '', $p['Dist'] ?? '']));
      $link = 'public_profile?id=' . urlencode(base64_encode($p['MatriID']));
  ?>
    <article class="home-match-card">
      <a href="<?php echo htmlspecialchars($link); ?>"><img class="home-match-photo" src="<?php echo htmlspecialchars($photo); ?>" alt="Matrimonial profile" loading="lazy" onerror="this.onerror=null;this.src='images/nophoto.jpg';"></a>
      <div class="home-match-body">
        <h3><?php echo htmlspecialchars($p['MatriID']); ?></h3>
        <div class="home-match-meta">
          <div><i class="fas fa-user"></i><?php echo $born ? 'Born ' . $born : 'N/A'; ?><?php echo $height ? ', ' . htmlspecialchars($height) : ''; ?></div>
          <div><i class="fas fa-graduation-cap"></i><?php echo htmlspecialchars($p['Education'] ?: 'Education not specified'); ?></div>
          <div><i class="fas fa-briefcase"></i><?php echo htmlspecialchars($p['Occupation'] ?: 'Occupation not specified'); ?></div>
          <div><i class="fas fa-location-dot"></i><?php echo htmlspecialchars($location ?: 'Location not specified'); ?></div>
        </div>
        <a class="home-match-action" href="<?php echo htmlspecialchars($link); ?>"><i class="fas fa-user"></i> View Profile</a>
      </div>
    </article>
  <?php } ?>
  </div>
</div></section>
<?php } ?>

<section class="section section-soft"><div class="container">
  <div class="section-head"><div><span class="section-kicker">Words from our families</span><h2 class="section-title">Testimonials</h2></div>
    <a class="btn btn-outline" href="success_story">Success Stories</a></div>
  <div class="testimonial-grid reveal">
    <article class="quote-card"><div class="quote">“</div><p>थँक यू सर मला सगळ्यात बेस्ट लाईफ पार्टनर आणि फॅमिली शोधून दिल्या बद्दल.</p><b>सपना पांडुरंग गोळे</b></article>
    <article class="quote-card"><div class="quote">“</div><p>हरेकृष्ण सर माझी ४ वर्षांची प्रतीक्षा आपल्या येथे अवघ्या ७ दिवसांत पूर्ण झाली.</p><b>श्री शंकर ज्ञानदेव जाधव</b></article>
    <article class="quote-card"><div class="quote">“</div><p>मनापासून आभारी आहे शिवराज वधू वर चे. माझ्या बहिणीला आमच्या इच्छेनुसार स्थळ शोधून दिल्याबद्दल.</p><b>काजल पांडुरंग आढाव</b></article>
  </div>
</div></section>

<section class="section" id="enroll"><div class="container"><div class="cta reveal">
  <div><h2>तुमच्या नव्या प्रवासाची सुरुवात आजच करा</h2><p>Create your profile and discover verified matches from the Maratha community.</p></div>
  <a class="btn" href="signup">Enroll Your Bio-data →</a>
</div></div></section>

</main>

<?php include('footer3.php'); ?>
