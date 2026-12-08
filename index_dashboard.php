<?php


// ini_set('display_startup_errors', 1);
// ini_set('display_errors', 1);
// error_reporting(-1);


require_once('sys_dbconnection.php');
include('memprotect.php');
require_once('includes/partner_match.php');
require_once('includes/annual_income.php');
require_once('includes/plan_limits.php');
$login = $_SESSION['MatriID'] ?? ($_SESSION['matriid'] ?? '');
if ($login) {
  $r = mysqli_query($con, "SELECT * FROM register WHERE MatriID='$login'");
  $me = mysqli_fetch_array($r);
}
if (!$me) {
  header('Location: index');
  exit;
}
if (($me['auto_approve'] ?? '1') != '1') {
  header('Location: approval_wait?id=' . urlencode($login));
  exit;
}
function dashboardValue($value)
{
  $value = trim((string)$value);
  return $value !== '' ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : 'Not specified';
}
function dashboardTags($value)
{
  $items = array_values(array_filter(array_map('trim', explode(',', (string)$value)), function ($item) {
    return $item !== '';
  }));
  if (!$items) return '<span class="mvv-empty-value">Not specified</span>';
  return '<span class="mvv-value-tags">' . implode('', array_map(function ($item) {
    return '<span>' . htmlspecialchars($item, ENT_QUOTES, 'UTF-8') . '</span>';
  }, $items)) . '</span>';
}
$monthlyRentalIncomeDisplay = trim((string)($me['monthly_rental_income'] ?? ''));
if ($monthlyRentalIncomeDisplay !== '' && ctype_digit($monthlyRentalIncomeDisplay)) {
  $monthlyRentalIncomeDisplay = '₹' . number_format((int)$monthlyRentalIncomeDisplay) . ' per month';
}
$profileLocationType = trim((string)($me['profile_location_type'] ?? ''));
if ($profileLocationType === '') $profileLocationType = 'Indian Resident';
$isNriProfile = $profileLocationType === 'NRI';
$nriVisaExpiryDisplay = trim((string)($me['nri_visa_expiry'] ?? ''));
if ($nriVisaExpiryDisplay !== '' && $nriVisaExpiryDisplay !== '0000-00-00') {
  $nriVisaExpiryTimestamp = strtotime($nriVisaExpiryDisplay);
  if ($nriVisaExpiryTimestamp !== false) $nriVisaExpiryDisplay = date('d M Y', $nriVisaExpiryTimestamp);
}
$childrenDetails = json_decode((string)($me['children_details'] ?? ''), true);
if (!is_array($childrenDetails)) $childrenDetails = [];
$childrenSummary = [];
foreach ($childrenDetails as $index => $child) {
  $gender = isset($child['gender']) ? trim((string)$child['gender']) : '';
  $age = isset($child['age']) ? (int)$child['age'] : 0;
  if ($gender !== '' && $age >= 1 && $age <= 50) {
    $childrenSummary[] = 'Child ' . ($index + 1) . ': ' . $gender . ', ' . $age . ' years';
  }
}
$heightMap = [1 => '4Ft', 2 => '4Ft 1 inch', 3 => '4Ft 2 inch', 4 => '4Ft 3 inch', 5 => '4Ft 4 inch', 6 => '4Ft 5 inch', 7 => '4Ft 6 inch', 8 => '4Ft 7 inch', 9 => '4Ft 8 inch', 10 => '4Ft 9 inch', 11 => '4Ft 10 inch', 12 => '4Ft 11 inch', 13 => '5Ft', 14 => '5Ft 1 inch', 15 => '5Ft 2 inch', 16 => '5Ft 3 inch', 17 => '5Ft 4 inch', 18 => '5Ft 5 inch', 19 => '5Ft 6 inch', 20 => '5Ft 7 inch', 21 => '5Ft 8 inch', 22 => '5Ft 9 inch', 23 => '5Ft 10 inch', 24 => '5Ft 11 inch', 25 => '6Ft', 26 => '6Ft 1 inch', 27 => '6Ft 2 inch', 28 => '6Ft 3 inch', 29 => '6Ft 4 inch', 30 => '6Ft 5 inch', 31 => '6Ft 6 inch', 32 => '6Ft 7 inch', 33 => '6Ft 8 inch', 34 => '6Ft 9 inch', 35 => '6Ft 10 inch', 36 => '6Ft 11 inch', 37 => '7Ft'];
$bq1 = explode("','", implode("','", array_column(mysqli_fetch_all(mysqli_query($con, "select matriid from block_member where profile_id='$login'")), 0)));
$bq2 = explode("','", implode("','", array_column(mysqli_fetch_all(mysqli_query($con, "select profile_id from block_member where matriid='$login'")), 0)));
$mc = "SELECT COUNT(*) as c FROM register WHERE visibility NOT LIKE 'hidden' AND Status NOT LIKE 'Banned' AND auto_approve='1' AND MatriID NOT LIKE '$login'";
if ($bq1[0]) $mc .= " AND MatriID NOT IN('" . implode("','", $bq1) . "')";
if ($bq2[0]) $mc .= " AND MatriID NOT IN('" . implode("','", $bq2) . "')";
if ($me['Looking'] && $me['Looking'] != 'Any') $mc .= " AND Maritalstatus IN(" . implode(',', array_map(function ($v) {
  return "'$v'";
}, explode(' , ', $me['Looking']))) . ")";
$mc .= " AND Gender='" . ($me['Gender'] == 'Male' ? 'Female' : 'Male') . "' AND Height BETWEEN '" . $me['PE_from_Height'] . "' AND '" . $me['PE_to_Height'] . "' AND Age BETWEEN '" . $me['PE_FromAge'] . "' AND '" . $me['PE_ToAge'] . "'";
foreach (['Complexion', 'Religion', 'Caste', 'Residentstatus', 'Country', 'State', 'Occupation', 'Education'] as $f) {
  $vf = 'PE_' . $f;
  $dbCol = ($f == 'Residentstatus') ? 'Residencystatus' : $f;
  if ($me[$vf] != '' && $me[$vf] != 'Any') $mc .= " and $dbCol IN(" . implode(',', array_map(function ($v) {
    return "'$v'";
  }, explode(",", $me[$vf]))) . ")";
}
$match_total = mysqli_fetch_array(mysqli_query($con, $mc));
$shortlist_total = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as c FROM shortlist_profile WHERE profile_id='$login'" . ($bq1[0] ? " AND mat_id NOT IN('" . implode("','", $bq1) . "')" : "") . ($bq2[0] ? " AND mat_id NOT IN('" . implode("','", $bq2) . "')" : "") . " AND banstatus!='1'"));
$interest_total = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as c FROM expressinterest WHERE eireceiver='$login' AND status='Pending'" . ($bq1[0] ? " AND eisender NOT IN('" . implode("','", $bq1) . "')" : "") . ($bq2[0] ? " AND eisender NOT IN('" . implode("','", $bq2) . "')" : "") . " AND banstatus!='1'"));
$viewed_total = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as c FROM profile_views WHERE whom='$login'" . ($bq1[0] ? " AND who NOT IN('" . implode("','", $bq1) . "')" : "") . ($bq2[0] ? " AND who NOT IN('" . implode("','", $bq2) . "')" : "") . " AND banstatus!='1'"));
$msg_total = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(DISTINCT FromID) as c FROM receivemessage WHERE ToID='$login' AND banstatus!='1'"));
$partner100Total = partner_match_count_100($con, $me);
$plan_usage = plan_get_limits($con, $login);
$plan_interest_used = plan_count_interests($con, $login);
$plan_message_used = plan_count_messages($con, $login);
$plan_contacts_total = (int) $plan_usage['contacts_total'];
$plan_contacts_left = (int) $plan_usage['contacts_left'];
$plan_contacts_used = max(0, $plan_contacts_total - $plan_contacts_left);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
</head>

<body>
  <?php include('header.php'); ?>
<link rel="stylesheet" href="css/mvv-dashboard.css?v=brand2">
  <main class="mvv-page">
    <?php
    // Get the logged-in user's gender.
    $gender = strtolower(trim((string) ($me['Gender'] ?? '')));
    
    // Display profiles of the opposite gender.
    $targetGender = match ($gender) {
        'male'   => 'Female',
        'female' => 'Male',
        default  => null
    };
    
    $profileButtons = [];
    
    if ($targetGender !== null) {
    
        $isBride = ($targetGender === 'Female');
    
        $categories = [
            [
                'label' => $isBride
                    ? 'Unmarried Brides'
                    : 'Unmarried Grooms',
                'icon' => 'fa-user',
                'params' => [
                    'marital_status' => 'Unmarried'
                ]
            ],
            [
                'label' => $isBride
                    ? 'Brides Seeking Remarriage'
                    : 'Grooms Seeking Remarriage',
                'icon' => 'fa-heart',
                'params' => [
                    'marital_status' => 'Remarriage'
                ]
            ],
            [
                'label' => $isBride
                    ? 'NRI Brides'
                    : 'NRI Grooms',
                'icon' => 'fa-earth-americas',
                'params' => [
                    'profile_type' => 'NRI'
                ]
            ]
        ];
    
        foreach ($categories as $category) {
    
            $profileButtons[] = [
                'label' => $category['label'],
                'icon'  => $category['icon'],
                'url'   => 'public_profiles?' . http_build_query(
                    array_merge(
                        ['gender' => $targetGender],
                        $category['params']
                    )
                )
            ];
        }
    }
    ?>
    
<section class="mvv-page-hero" style="padding: 15px 1px !important;">
    <div class="mvv-container">

        <div class="mvv-hero-top">
            <div class="mvv-hero-info">
                <h1 style="font-size: 28px !important; text-align: center !important;">
                    Welcome,
                    <?= htmlspecialchars(
                        (string) ($me['Name'] ?: 'User'),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                  
                </h1>


            </div>

            <div class="mvv-profile-type-badge">
                <span>
                    <i class="fas <?= $isNriProfile
                        ? 'fa-earth-americas'
                        : 'fa-location-dot'
                    ?>"></i>

                    <?= htmlspecialchars(
                        (string) dashboardValue($profileLocationType),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                    Profile
                </span>
            </div>
        </div>

        <?php if (!empty($profileButtons)): ?>
            <div class="mvv-hero-profile-actions">

                <?php foreach ($profileButtons as $button): ?>
                    <a
                        href="<?= htmlspecialchars(
                            (string) $button['url'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="mvv-hero-profile-btn"
                    >
                        <i class="fas <?= htmlspecialchars(
                            (string) $button['icon'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"></i>

                        <span>
                            <?= htmlspecialchars(
                                (string) $button['label'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>

                        <i class="fas fa-arrow-right"></i>
                    </a>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

        <nav class="mvv-breadcrumb" aria-label="breadcrumb">
            <a href="index">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Dashboard</span>
        </nav>

    </div>
</section>
    <section class="mvv-section">
      <div class="mvv-container">
        <div class="mvv-dashboard-tabs" role="tablist" aria-label="Dashboard sections">
          <button class="mvv-dashboard-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="dashboard-personal" data-dashboard-tab="dashboard-personal">Personal Details</button>
          <?php if ($isNriProfile) { ?><button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-nri" data-dashboard-tab="dashboard-nri"><i class="fas fa-earth-americas"></i> NRI Details</button><?php } ?>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-education" data-dashboard-tab="dashboard-education">Education &amp; Work</button>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-family" data-dashboard-tab="dashboard-family">Family</button>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-property" data-dashboard-tab="dashboard-property">Property &amp; Investments</button>
<?php if (false): /* horoscope removed - not used on Bagwan Humsafar */ ?>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-horoscope" data-dashboard-tab="dashboard-horoscope">Horoscope</button>
<?php endif; /* end horoscope removed */ ?>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-preference" data-dashboard-tab="dashboard-preference">Partner Preference</button>
          <button class="mvv-dashboard-tab" type="button" role="tab" aria-selected="false" aria-controls="dashboard-usage" data-dashboard-tab="dashboard-usage">My Package</button>
        </div>

        <div class="mvv-stat-row">
          <a class="mvv-stat-card" href="partner_matches_100">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-bullseye"></i></span>
            <div class="num"><?php echo $partner100Total; ?></div>
            <div class="lbl">100% Matches</div>
          </a>
          <a class="mvv-stat-card" href="mutual_matches">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-handshake"></i></span>
            <div class="num"><?php echo (int)$match_total['c'] ?></div>
            <div class="lbl">Mutual Matches</div>
          </a>
          <a class="mvv-stat-card" href="who_shortlisted_me">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-bookmark"></i></span>
            <div class="num"><?php echo (int)$shortlist_total['c'] ?></div>
            <div class="lbl">New Shortlists</div>
          </a>
          <a class="mvv-stat-card" href="interest_received">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-heart"></i></span>
            <div class="num"><?php echo (int)$interest_total['c'] ?></div>
            <div class="lbl">New Interest</div>
          </a>
          <a class="mvv-stat-card" href="who_viewed_my_profile">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-eye"></i></span>
            <div class="num"><?php echo (int)$viewed_total['c'] ?></div>
            <div class="lbl">Profile Views</div>
          </a>
          <a class="mvv-stat-card" href="message_received">
            <span class="stat-icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
            <div class="num"><?php echo (int)$msg_total['c'] ?></div>
            <div class="lbl">Messages</div>
          </a>
        </div>

        <div class="row g-4">
          <div class="col-lg-4 col-md-6 mvv-dashboard-panel is-active" id="dashboard-personal" role="tabpanel">
            <div class="mvv-personal-grid">
              <div class="mvv-dash-card mvv-profile-photo-card">
                <div class="mvv-photo-wrap">
                  <?php if ($me['Photo1'] == '' || $me['Photo1'] == 'nophoto.jpg') { ?>
                    <img src="images/nophoto.jpg" alt="Default profile photo">
                  <?php } else { ?>
                    <img src="gallary/<?php echo htmlspecialchars($me['Photo1'], ENT_QUOTES, 'UTF-8'); ?>" alt="Profile photo" onerror="this.onerror=null;this.src='images/nophoto.jpg';">
                  <?php } ?>
                  <a href="upload_photo_gallary" class="mvv-btn primary mvv-btn-sm">Upload Photo</a>
                </div>
              </div>
              <div class="mvv-dash-card">
                <div class="card-head">
                  <img src="icon/basic.png" alt="">
                  <h5><a href="basic">Your Details <i class="fas fa-pencil-alt"></i></a></h5>
                </div>
                <div class="card-body">
                  <div class="row-line"><span class="lab">Profile ID</span><span class="val"><?php echo $me['MatriID'] ?></span></div>
                  <div class="row-line"><span class="lab">Profile Location</span><span class="val"><?php echo dashboardValue($profileLocationType) ?></span></div>
                  <div class="row-line"><span class="lab">Name</span><span class="val"><?php echo $me['Name'] ?></span></div>
                  <div class="row-line"><span class="lab">Gender</span><span class="val"><?php echo $me['Gender'] ?></span></div>
                  <div class="row-line"><span class="lab">DOB</span><span class="val"><?php echo date("d-m-Y", strtotime($me['DOB'])) ?></span></div>
                  <?php if ($me['regno']) { ?><div class="row-line"><span class="lab">SMT No</span><span class="val"><?php echo $me['regno'] ?></span></div><?php } ?>
                  <?php if ($me['signdate']) { ?><div class="row-line"><span class="lab">Reg Date</span><span class="val"><?php echo $me['signdate'] ?></span></div><?php } ?>
                  <div class="row-line"><span class="lab">Created By</span><span class="val"><?php echo $me['Profilecreatedby'] ?></span></div>
                  <div class="row-line"><span class="lab">Marital Status</span><span class="val"><?php echo dashboardValue($me['Maritalstatus'] ?? '') ?></span></div>
                  <?php if (($me['Maritalstatus'] ?? '') === 'Divorced') { ?>
                    <div class="row-line"><span class="lab">No. of Children</span><span class="val"><?php echo dashboardValue($me['PE_HaveChildren'] ?? '') ?></span></div>
                    <?php if (($me['PE_HaveChildren'] ?? '') !== 'None' && ($me['PE_HaveChildren'] ?? '') !== '') { ?>
                      <div class="row-line"><span class="lab">Children Living</span><span class="val"><?php echo dashboardValue($me['childrenlivingstatus'] ?? '') ?></span></div>
                      <div class="row-line"><span class="lab">Child Acceptance</span><span class="val"><?php echo dashboardValue($me['child_acceptance'] ?? '') ?></span></div>
                      <div class="row-line"><span class="lab">Children Details</span><span class="val"><?php echo $childrenSummary ? htmlspecialchars(implode(' | ', $childrenSummary), ENT_QUOTES, 'UTF-8') : 'Not specified'; ?></span></div>
                    <?php } ?>
                  <?php } ?>
                  <div class="row-line"><span class="lab">Religion</span><span class="val"><?php echo $me['Religion'] ?></span></div>
                  <div class="row-line"><span class="lab">Caste</span><span class="val"><?php echo $me['Caste'] ?></span></div>
                  <div class="row-line"><span class="lab">Mobile</span><span class="val"><?php echo $me['Mobile'] ?></span></div>
                  <div class="row-line"><span class="lab">Alternate No</span><span class="val"><?php echo $me['Mobile2'] ?></span></div>
                  <div class="row-line"><span class="lab">Residency</span><span class="val"><?php echo $me['Residencystatus'] ?></span></div>
                  <div class="row-line"><span class="lab">Time To Call</span><span class="val"><?php echo $me['calling_time'] ?></span></div>
                  <div class="row-line"><span class="lab">ID Proof</span><span class="val"><?php echo $me['idproof_approve'] ?: 'No' ?></span></div>
                  <div class="row-line"><span class="lab">Doc Proof</span><span class="val"><?php echo $me['docapprove'] ?: 'No' ?></span></div>
                  <div class="row-line"><span class="lab">Compatibility</span><span class="val"><?php echo mysqli_num_rows(mysqli_query($con, "SELECT * FROM compatibility WHERE MatriID='$login'")) ? 'Yes' : 'No' ?></span></div>
                  <div class="row-line"><span class="lab">Email</span><span class="val"><?php echo $me['ConfirmEmail'] ?></span></div>
                </div>
              </div>
            </div>
          </div>

          <?php if ($isNriProfile) { ?>
            <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-nri" role="tabpanel" hidden>
              <div class="mvv-dash-card mvv-property-card mvv-nri-card">
                <div class="card-head">
                  <span class="mvv-card-icon" aria-hidden="true"><i class="fas fa-earth-americas"></i></span>
                  <h5>NRI Profile Details</h5>
                </div>
                <div class="card-body">
                  <div class="row-line"><span class="lab">NRI Type</span><span class="val"><?php echo dashboardValue($me['nri_type'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Citizenship</span><span class="val"><?php echo dashboardValue($me['nri_citizenship'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Current Country</span><span class="val"><?php echo dashboardValue($me['nri_current_country'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Current State / Province</span><span class="val"><?php echo dashboardValue($me['nri_current_state'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Current City</span><span class="val"><?php echo dashboardValue($me['nri_current_city'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Residency Status</span><span class="val"><?php echo dashboardValue($me['nri_residency_status'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Visa Type</span><span class="val"><?php echo dashboardValue($me['nri_visa_type'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Visa Expiry Date</span><span class="val"><?php echo dashboardValue($nriVisaExpiryDisplay) ?></span></div>
                  <div class="row-line"><span class="lab">Years Living Abroad</span><span class="val"><?php echo dashboardValue($me['nri_years_abroad'] ?? '') ?><?php echo trim((string)($me['nri_years_abroad'] ?? '')) !== '' ? ' years' : ''; ?></span></div>
                  <div class="row-line"><span class="lab">Overseas Mobile</span><span class="val"><?php echo dashboardValue($me['nri_overseas_mobile'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Income Currency</span><span class="val"><?php echo dashboardValue($me['nri_income_currency'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Willing to Relocate</span><span class="val"><?php echo dashboardValue($me['nri_willing_to_relocate'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Settlement Preference</span><span class="val"><?php echo dashboardValue($me['nri_settlement_preference'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Native Place in India</span><span class="val"><?php echo dashboardValue($me['nri_native_place'] ?? '') ?></span></div>
                  <div class="row-line"><span class="lab">Preferred Country After Marriage</span><span class="val"><?php echo dashboardValue($me['nri_preferred_country'] ?? '') ?></span></div>
                </div>
              </div>
            </div>
          <?php } ?>

          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-education" role="tabpanel" hidden>
            <div class="mvv-dash-card">
              <div class="card-head">
                <img src="icon/education.png" alt="">
                <h5><a href="education">Education Details <i class="fas fa-pencil-alt"></i></a></h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Education</span><span class="val"><?php echo $me['Education'] ?></span></div>
                <div class="row-line"><span class="lab">IIT/IIM/NIT</span><span class="val"><?php echo $me['iit'] ?></span></div>
                <div class="row-line"><span class="lab">Institute</span><span class="val"><?php echo $me['instu'] ?></span></div>
                <div class="row-line"><span class="lab">Occupation</span><span class="val"><?php echo $me['Occupation'] ?></span></div>
                <div class="row-line"><span class="lab">Edu Details</span><span class="val"><?php echo $me['EducationDetails'] ?></span></div>
                <div class="row-line"><span class="lab">Occu Details</span><span class="val"><?php echo $me['occu_details'] ?></span></div>
                <div class="row-line"><span class="lab">Employed In</span><span class="val"><?php echo $me['Employedin'] ?></span></div>
                <div class="row-line"><span class="lab">Annual Income</span><span class="val"><?php echo htmlspecialchars(annual_income_format($me['Annualincome'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span></div>
                <div class="row-line"><span class="lab">Working Hours</span><span class="val"><?php echo $me['working_hours'] ?></span></div>
                <div class="row-line"><span class="lab">Work Location</span><span class="val"><?php echo $me['workinglocation'] ?></span></div>
                <div class="row-line"><span class="lab">Height</span><span class="val"><?php echo $heightMap[$me['Height']] ?? $me['Height'] ?></span></div>
                <div class="row-line"><span class="lab">Weight</span><span class="val"><?php echo $me['Weight'] ?> Kg</span></div>
                <div class="row-line"><span class="lab">Blood Group</span><span class="val"><?php echo $me['BloodGroup'] ?></span></div>
                <div class="row-line"><span class="lab">Special Cases</span><span class="val"><?php echo $me['spe_cases'] ?></span></div>
                <?php if ($me['spe_cases'] != 'None' && $me['spe_cases'] != '') { ?><div class="row-line"><span class="lab">Reason</span><span class="val"><?php echo $me['spe_reason'] ?></span></div><?php } ?>
                <div class="row-line"><span class="lab">Complexion</span><span class="val"><?php echo $me['Complexion'] ?></span></div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-family" role="tabpanel" hidden>
            <div class="mvv-dash-card">
              <div class="card-head">
                <img src="icon/family.png" alt="">
                <h5><a href="family?flag=1">Family Details <i class="fas fa-pencil-alt"></i></a></h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Family Values</span><span class="val"><?php echo $me['Familyvalues'] ?></span></div>
                <div class="row-line"><span class="lab">Family Status</span><span class="val"><?php echo $me['FamilyStatus'] ?></span></div>
                <div class="row-line"><span class="lab">Brothers</span><span class="val"><?php echo $me['noofbrothers'] ?> (<?php echo $me['nbm'] ?> Married)</span></div>
                <div class="row-line"><span class="lab">Sisters</span><span class="val"><?php echo $me['noofsisters'] ?> (<?php echo $me['nsm'] ?> Married)</span></div>
                <div class="row-line"><span class="lab">Mother Tongue</span><span class="val"><?php echo $me['mother_tounge'] ?></span></div>
                <div class="row-line"><span class="lab">Family Type</span><span class="val"><?php echo $me['FamilyType'] ?></span></div>
                <div class="row-line"><span class="lab">Father Name</span><span class="val"><?php echo $me['Fathername'] ?></span></div>
                <div class="row-line"><span class="lab">Father Occu</span><span class="val"><?php echo $me['Fathersoccupation'] ?></span></div>
                <div class="row-line"><span class="lab">Mother Name</span><span class="val"><?php echo $me['Mothersname'] ?></span></div>
                <div class="row-line"><span class="lab">Mother Occu</span><span class="val"><?php echo $me['Mothersoccupation'] ?></span></div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-property" role="tabpanel" hidden>
            <div class="mvv-dash-card mvv-property-card">
              <div class="card-head">
                <span class="mvv-card-icon" aria-hidden="true"><i class="fas fa-house-chimney"></i></span>
                <h5><a href="family?flag=1">Property Details <i class="fas fa-pencil-alt"></i></a></h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Properties Owned</span><span class="val"><?php echo dashboardTags($me['property_types'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Property Details</span><span class="val"><?php echo dashboardValue($me['property_details'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Investments</span><span class="val"><?php echo dashboardTags($me['investment_types'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Investment Details</span><span class="val"><?php echo dashboardValue($me['investment_details'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Monthly Rental Income</span><span class="val"><?php echo dashboardValue($monthlyRentalIncomeDisplay) ?></span></div>
              </div>
            </div>
          </div>

<?php if (false): /* horoscope removed - not used on Bagwan Humsafar */ ?>
          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-horoscope" role="tabpanel" hidden>
            <div class="mvv-dash-card">
              <div class="card-head">
                <img src="icon/horocope.png" alt="">
                <h5><a href="horoscope">Horoscope Details <i class="fas fa-pencil-alt"></i></a></h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Moonsign</span><span class="val"><?php echo $me['Moonsign'] ?></span></div>
                <div class="row-line"><span class="lab">Star</span><span class="val"><?php echo $me['Star'] ?></span></div>
                <div class="row-line"><span class="lab">Gan</span><span class="val"><?php echo $me['Gan'] ?></span></div>
                <div class="row-line"><span class="lab">Nadi</span><span class="val"><?php echo $me['nadi'] ?></span></div>
                <div class="row-line"><span class="lab">Devak</span><span class="val"><?php echo $me['devak'] ?></span></div>
                <div class="row-line"><span class="lab">Horo Match</span><span class="val"><?php echo $me['Horosmatch'] ?></span></div>
                <div class="row-line"><span class="lab">Manglik</span><span class="val"><?php echo $me['Manglik'] ?></span></div>
                <div class="row-line"><span class="lab">Gotra</span><span class="val"><?php echo $me['Gothram'] ?></span></div>
                <div class="row-line"><span class="lab">Place of Birth</span><span class="val"><?php echo $me['POB'] ?></span></div>
                <div class="row-line"><span class="lab">Birth Country</span><span class="val"><?php echo $me['POC'] ?></span></div>
                <div class="row-line"><span class="lab">Time of Birth</span><span class="val"><?php echo $me['TOB'] ?></span></div>
              </div>
            </div>
          </div>
<?php endif; /* end horoscope removed */ ?>

          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-preference" role="tabpanel" hidden>
            <div class="mvv-dash-card">
              <div class="card-head">
                <img src="icon/matches.png" alt="">
                <h5><a href="partner_prefrence">Partner Preference <i class="fas fa-pencil-alt"></i></a></h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Looking For</span><span class="val"><?php echo $me['Looking'] ?></span></div>
                <div class="row-line"><span class="lab">Religion</span><span class="val"><?php echo $me['PE_Religion'] ?></span></div>
                <div class="row-line"><span class="lab">Occupation</span><span class="val"><?php echo $me['PE_Occupation'] ?></span></div>
                <div class="row-line"><span class="lab">Country</span><span class="val"><?php echo $me['PE_Countrylivingin'] ?></span></div>
                <div class="row-line"><span class="lab">Age</span><span class="val"><?php echo $me['PE_FromAge'] ?> - <?php echo $me['PE_ToAge'] ?> Yrs</span></div>
                <div class="row-line"><span class="lab">Caste</span><span class="val"><?php echo $me['PE_Caste'] ?></span></div>
                <div class="row-line"><span class="lab">Education</span><span class="val"><?php echo $me['PE_Education'] ?></span></div>
                <div class="row-line"><span class="lab">State</span><span class="val"><?php echo $me['PE_State'] ?></span></div>
                <div class="row-line"><span class="lab">District</span><span class="val"><?php echo dashboardValue($me['PE_District'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Taluka</span><span class="val"><?php echo dashboardValue($me['PE_Taluka'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">City</span><span class="val"><?php echo dashboardValue($me['PE_City'] ?? '') ?></span></div>
                <div class="row-line"><span class="lab">Annual Income</span><span class="val"><?php echo htmlspecialchars(annual_income_format($me['PE_income_from'] ?? '', 'Not specified'), ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars(annual_income_format($me['PE_income_to'] ?? '', 'Not specified'), ENT_QUOTES, 'UTF-8'); ?></span></div>
                <div class="row-line"><span class="lab">Height</span><span class="val"><?php echo ($heightMap[$me['PE_from_Height']] ?? $me['PE_from_Height']) . ' - ' . ($heightMap[$me['PE_to_Height']] ?? $me['PE_to_Height']) ?></span></div>
                <div class="row-line"><span class="lab">Complexion</span><span class="val"><?php echo $me['PE_Complexion'] ?></span></div>
                <div class="row-line"><span class="lab">Resident Status</span><span class="val"><?php echo $me['PE_Residentstatus'] ?></span></div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mvv-dashboard-panel" id="dashboard-usage" role="tabpanel" hidden>
            <div class="mvv-dash-card">
              <div class="card-head">
                <img src="icon/matches.png" alt="">
                <h5>My Package</h5>
              </div>
              <div class="card-body">
                <div class="row-line"><span class="lab">Plan</span><span class="val"><?php echo htmlspecialchars($plan_usage['memtype'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                <div class="row-line"><span class="lab">Status</span><span class="val"><?php echo htmlspecialchars($me['Status'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span></div>
                <div class="row-line"><span class="lab">Expiry Date</span><span class="val"><?php echo $plan_usage['expiry'] ? date('d-m-Y', strtotime($plan_usage['expiry'])) : '-'; ?></span></div>

                <?php
                if ($plan_contacts_total > 0) {
                  $contactsLabel = $plan_contacts_used . ' / ' . $plan_contacts_total;
                  $contactsPct = min(100, (int) round($plan_contacts_used * 100 / $plan_contacts_total));
                } else {
                  $contactsLabel = 'Not purchased';
                  $contactsPct = 0;
                }
                $interestLabel = $plan_usage['interest_limit'] > 0
                  ? $plan_interest_used . ' / ' . $plan_usage['interest_limit']
                  : $plan_interest_used . ' sent (Unlimited)';
                $interestPct = $plan_usage['interest_limit'] > 0
                  ? min(100, (int) round($plan_interest_used * 100 / $plan_usage['interest_limit']))
                  : 100;
                $messageLabel = $plan_usage['message_limit'] > 0
                  ? $plan_message_used . ' / ' . $plan_usage['message_limit']
                  : $plan_message_used . ' sent (Unlimited)';
                $messagePct = $plan_usage['message_limit'] > 0
                  ? min(100, (int) round($plan_message_used * 100 / $plan_usage['message_limit']))
                  : 100;
                ?>

                <div class="mvv-quota">
                  <div class="mvv-quota-head"><span>Contact Views</span><strong><?php echo $contactsLabel; ?></strong></div>
                  <div class="mvv-quota-bar"><span style="width:<?php echo $contactsPct; ?>%;<?php echo $contactsPct >= 100 ? 'background:var(--mvv-maroon);' : ''; ?>"></span></div>
                </div>

                <div class="mvv-quota">
                  <div class="mvv-quota-head"><span>Interests Sent</span><strong><?php echo $interestLabel; ?></strong></div>
                  <div class="mvv-quota-bar"><span style="width:<?php echo $interestPct; ?>%;<?php echo $interestPct >= 100 && $plan_usage['interest_limit'] > 0 ? 'background:var(--mvv-maroon);' : ''; ?>"></span></div>
                </div>

                <div class="mvv-quota">
                  <div class="mvv-quota-head"><span>Messages Sent</span><strong><?php echo $messageLabel; ?></strong></div>
                  <div class="mvv-quota-bar"><span style="width:<?php echo $messagePct; ?>%;<?php echo $messagePct >= 100 && $plan_usage['message_limit'] > 0 ? 'background:var(--mvv-maroon);' : ''; ?>"></span></div>
                </div>

                <a href="my_offer" class="mvv-btn primary" style="margin-top:14px;display:inline-block;">Upgrade Plan</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include('footer.php'); ?>

  <?php
  $rem_pending = 0;
  $rem_q1f = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM emailverify WHERE MatriID='$login'"));
  if (($rem_q1f['verification'] ?? '') == 'No' || ($rem_q1f['verification'] ?? '') == '') { $rem_pending++; }
  if (mysqli_num_rows(mysqli_query($con, "SELECT * FROM compatibility WHERE MatriID='$login'")) == 0) { $rem_pending++; }
  if (mysqli_num_rows(mysqli_query($con, "SELECT * FROM register WHERE MatriID='$login' AND Photo1!='nophoto.jpg' AND Photo1!=''")) == 0) { $rem_pending++; }
  $rem_q4f = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM register WHERE MatriID='$login'"));
  if (!($rem_q4f['memtype'] != 'Free' && $rem_q4f['Noofcontacts'] > 0 && strtotime($rem_q4f['MemshipExpiryDate'] ?? '') > strtotime(date('Y-m-d')))) { $rem_pending++; }
  ?>
  <?php if ($rem_pending > 0) { ?>
  <div class="modal fade" id="myModalss" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content" style="border-radius:12px;">
        <div class="modal-header" style="background:var(--mvv-maroon);color:#fff;border-radius:12px 12px 0 0;">
          <h4 class="modal-title" style="color:#fff;font-weight:600;">Reminder</h4>
          <button type="button" class="btn-close btn-close-white dashboard-reminder-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding:20px;">
          <?php
          if (($rem_q1f['verification'] ?? '') == 'No' || ($rem_q1f['verification'] ?? '') == '') { ?>
            <a href="verifycode" style="color:var(--mvv-maroon);text-decoration:none;display:block;margin-bottom:8px;"><i class="fa fa-envelope" style="margin-right:8px;"></i> Please Verify Your Email Account</a>
          <?php }
          if (mysqli_num_rows(mysqli_query($con, "SELECT * FROM compatibility WHERE MatriID='$login'")) == 0) { ?>
            <a href="compability" style="color:var(--mvv-maroon);text-decoration:none;display:block;margin-bottom:8px;"><i class="fa fa-check-square" style="margin-right:8px;"></i> Please Update Your Compatibility</a>
          <?php }
          if (mysqli_num_rows(mysqli_query($con, "SELECT * FROM register WHERE MatriID='$login' AND Photo1!='nophoto.jpg' AND Photo1!=''")) == 0) { ?>
            <a href="upload_photo_gallary" style="color:var(--mvv-maroon);text-decoration:none;display:block;margin-bottom:8px;"><i class="fa fa-file-image" style="margin-right:8px;"></i> Please Update Your Profile Photo</a>
          <?php }
          if (!($rem_q4f['memtype'] != 'Free' && $rem_q4f['Noofcontacts'] > 0 && strtotime($rem_q4f['MemshipExpiryDate'] ?? '') > strtotime(date('Y-m-d')))) { ?>
            <a href="my_offer" style="color:var(--mvv-maroon);text-decoration:none;display:block;margin-bottom:8px;"><i class="fa fa-credit-card" style="margin-right:8px;"></i> Your Membership Plan status is <b><?php echo $rem_q4f['memtype'] ?? 'Free' ?></b>. Upgrade it Now.</a>
          <?php } ?>
        </div>
        <div class="modal-footer" style="padding:12px 20px;">
          <button type="button" class="mvv-btn primary dashboard-reminder-close" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
  <script>
    document.querySelectorAll('[data-dashboard-tab]').forEach(function(tab) {
      tab.addEventListener('click', function() {
        var targetId = tab.getAttribute('data-dashboard-tab');
        document.querySelectorAll('[data-dashboard-tab]').forEach(function(item) {
          var isActive = item === tab;
          item.classList.toggle('is-active', isActive);
          item.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        document.querySelectorAll('.mvv-dashboard-panel').forEach(function(panel) {
          var isActive = panel.id === targetId;
          panel.classList.toggle('is-active', isActive);
          panel.hidden = !isActive;
        });
        if (window.innerWidth <= 767.98) {
          var tabs = tab.parentElement;
          var left = tab.offsetLeft - (tabs.clientWidth - tab.offsetWidth) / 2;
          tabs.scrollTo({
            left: Math.max(0, left),
            behavior: 'smooth'
          });
        }
      });
    });

    document.querySelector('.mvv-dashboard-tabs')?.addEventListener('keydown', function(event) {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      var tabs = Array.from(this.querySelectorAll('[data-dashboard-tab]'));
      var current = tabs.indexOf(document.activeElement);
      if (current < 0) current = tabs.findIndex(function(tab) {
        return tab.classList.contains('is-active');
      });
      var next = event.key === 'ArrowRight' ? Math.min(tabs.length - 1, current + 1) : Math.max(0, current - 1);
      event.preventDefault();
      tabs[next].focus();
      tabs[next].click();
    });

    function closeDashboardReminder() {
      var modal = document.getElementById('myModalss');
      if (!modal) {
        return;
      }

      if (window.bootstrap && bootstrap.Modal) {
        var modalInstance = bootstrap.Modal.getInstance(modal);
        if (modalInstance) {
          modalInstance.hide();
          return;
        }
      }

      modal.classList.remove('show');
      modal.style.display = 'none';
      modal.setAttribute('aria-hidden', 'true');
      modal.removeAttribute('aria-modal');
      document.body.classList.remove('modal-open');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
      document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
        backdrop.remove();
      });
    }

    window.addEventListener('load', function() {
      var modal = document.getElementById('myModalss');
      if (!modal) {
        return;
      }

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modal).show();
      } else if (window.jQuery && jQuery.fn.modal) {
        jQuery(modal).modal('show');
      } else {
        modal.style.display = 'block';
        modal.classList.add('show');
        modal.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open');
      }
    });

    document.addEventListener('click', function(e) {
      if (e.target.closest('.dashboard-reminder-close')) {
        closeDashboardReminder();
      }
    });
  </script>
</body>

</html>