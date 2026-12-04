<?php
require_once('sys_dbconnection.php');
$strid = isset($_SESSION['MatriID']) ? $_SESSION['MatriID'] : '';
$record = [];
if (!empty($strid)) {
    $safeId = mysqli_real_escape_string($con, $strid);
    $result = mysqli_query($con, "SELECT * FROM register WHERE MatriID = '$safeId'");
    $record = $result ? mysqli_fetch_array($result) : [];
}
$seo = mysqli_query($con, "SELECT * FROM seo WHERE catagory='membership'");
$seof = $seo ? mysqli_fetch_array($seo) : [];
?>
<?php include('header3.php'); ?>

<main id="main">
  <?php $heroHeading='Membership';$heroLabel='Membership';include('includes/page-hero.php'); ?>

  <section class="mvv-section">
    <div class="mvv-container">
      <div class="text-center mb-5">
        <div class="mvv-eyebrow">Choose your plan</div>
        <h2 class="mvv-title">Transparent Pricing, Meaningful Benefits</h2>
        <p class="mvv-subtitle">Every plan is designed to help families evaluate profiles with confidence, privacy and clarity.</p>
      </div>

      <div class="mvv-plan-grid">
        <?php
        $plan_num = 0;
        $qry_plan = mysqli_query($con, "SELECT * FROM membershipplan WHERE plan_status='Active' ORDER BY planid ASC");
        if ($qry_plan && mysqli_num_rows($qry_plan) > 0) {
          while ($plan = mysqli_fetch_array($qry_plan)) {
            $plan_num++;
            $is_featured = ($plan_num === 2);
        ?>
          <article class="mvv-plan <?php echo $is_featured ? 'featured' : ''; ?>">
            <?php if ($is_featured) { ?><span class="mvv-plan-ribbon">Best Value</span><?php } ?>
            <div class="mvv-plan-body">
              <span class="mvv-icon"><i class="bi bi-gem"></i></span>
              <h3><?php echo htmlspecialchars($plan['plandisplayname']); ?></h3>
              <div class="mvv-price">₹<?php echo number_format((float)$plan['planamount']); ?></div>
              <p><i class="bi bi-calendar3"></i> <?php echo htmlspecialchars($plan['planduration']); ?> days validity</p>
              <ul class="mvv-feature-list">
                <?php for ($i = 1; $i <= 7; $i++) {
                  if (!empty($plan["description$i"])) { ?>
                    <li><i class="bi bi-check-circle-fill"></i><?php echo htmlspecialchars($plan["description$i"]); ?></li>
                <?php } } ?>
              <li><i class="bi bi-check-circle-fill"></i>Allowed contacts: <?php echo htmlspecialchars($plan['plannoofcontacts']); ?></li>
              </ul>

              <?php if (!empty($strid)) { ?>
                <form method="post" action="membership_choose">
              <?php } else { ?>
                <form method="post" action="login">
              <?php } ?>
                <input type="hidden" name="choose" value="<?php echo htmlspecialchars($plan['planid']); ?>">
                <input type="hidden" name="txtplan" value="<?php echo htmlspecialchars($plan['planname']); ?>">
                <input type="hidden" name="txtplanname" value="<?php echo htmlspecialchars($plan['plandisplayname']); ?>">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($plan['planid']); ?>">
                <input type="hidden" name="pm" value="op4">
                <button type="submit" class="mvv-btn maroon w-100">
                  <i class="bi bi-credit-card-fill"></i>
                  <?php echo !empty($strid) ? 'Buy Now' : 'Login to Buy'; ?>
                </button>
              </form>
            </div>
          </article>
        <?php
          }
        } else {
          foreach (['Free', 'Silver', 'Gold', 'Premium'] as $index => $fallbackPlan) {
        ?>
          <article class="mvv-plan <?php echo $index === 2 ? 'featured' : ''; ?>">
            <?php if ($index === 2) { ?><span class="mvv-plan-ribbon">Best Value</span><?php } ?>
            <div class="mvv-plan-body">
              <span class="mvv-icon"><i class="bi bi-gem"></i></span>
              <h3><?php echo $fallbackPlan; ?></h3>
              <div class="mvv-price"><?php echo $index === 0 ? '₹0' : '₹'.number_format(($index + 1) * 999); ?></div>
              <p>Premium member benefits for profile discovery and meaningful connections.</p>
              <ul class="mvv-feature-list">
                <li><i class="bi bi-check-circle-fill"></i>Verified profile access</li>
                <li><i class="bi bi-check-circle-fill"></i>Privacy controls</li>
                <li><i class="bi bi-check-circle-fill"></i>Member support</li>
              </ul>
              <a class="mvv-btn maroon w-100" href="<?php echo !empty($strid) ? 'membership_choose' : 'login'; ?>">Continue</a>
            </div>
          </article>
        <?php } } ?>
      </div>
    </div>
  </section>

  <section class="mvv-section alt">
    <div class="mvv-container">
      <div class="text-center mb-5">
        <div class="mvv-eyebrow">Plan Comparison</div>
        <h2 class="mvv-title">Compare benefits at a glance</h2>
      </div>
      <div style="overflow-x:auto;">
        <table class="mvv-comparison">
          <thead>
            <tr>
              <th>Feature</th>
              <th>Free</th>
              <th>Silver</th>
              <th>Gold</th>
              <th>Premium</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Profile visibility</td><td>Basic</td><td>Better</td><td>High</td><td>Highest</td></tr>
            <tr><td>Contact access</td><td>Limited</td><td>Included</td><td>More contacts</td><td>Maximum contacts</td></tr>
            <tr><td>Priority support</td><td>-</td><td>-</td><td>Included</td><td>Included</td></tr>
            <tr><td>Best for</td><td>New users</td><td>Active search</td><td>Serious families</td><td>Priority matchmaking</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="mvv-section">
    <div class="mvv-container">
      <div class="text-center mb-5">
        <div class="mvv-eyebrow">Questions</div>
        <h2 class="mvv-title">Membership FAQ</h2>
      </div>
      <div class="mvv-faq">
        <details open><summary>Can I upgrade my plan later?</summary><p class="mt-3">Yes, you can move to a higher plan whenever your search becomes more active.</p></details>
        <details><summary>Are contact details kept private?</summary><p class="mt-3">Yes, privacy is central to our member experience and profile access is always controlled.</p></details>
        <details><summary>Do paid plans improve profile visibility?</summary><p class="mt-3">Yes, premium plans give you better access to serious profiles and stronger visibility.</p></details>
        <details><summary>Do I need to log in before buying?</summary><p class="mt-3">Yes, a membership is linked to your registered matrimony profile.</p></details>
      </div>
    </div>
  </section>

  <section class="mvv-section mvv-band">
    <div class="mvv-container text-center">
      <div class="mvv-eyebrow">Premium Access</div>
      <h2 class="mvv-title">Find serious matches with confidence</h2>
      <p class="mvv-subtitle mb-4">Premium membership gives your family stronger visibility and a smoother search experience.</p>
      <a class="mvv-btn primary" href="signup">Create Profile</a>
    </div>
  </section>
</main>

<?php include('footer3.php'); ?>
