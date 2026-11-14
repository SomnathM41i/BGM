
<?php

include_once('siteconfig.php');
require_once('sys_dbconnection.php');
include_once('memprotect.php');
include_once('test.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$strid = $_SESSION['MatriID'] ?? $_SESSION['matriid'] ?? $_SESSION['matri_login'] ?? '';
$strid = trim((string)$strid);

$searchid = $_GET['id'] ?? '';
$searchid = trim((string)$searchid);

if ($strid === '' || $searchid === '') {
    header('Location: index');
    exit;
}

$stridSafe = mysqli_real_escape_string($con, $strid);
$searchidSafe = mysqli_real_escape_string($con, $searchid);

$notificationQuery = mysqli_query(
    $con,
    "SELECT * FROM notification
     WHERE noti_sender='$stridSafe'
     AND noti_receiver='$searchidSafe'
     AND notification_type='Shortlisted'
     LIMIT 1"
);

if (!$notificationQuery) {
    die('Notification query failed: ' . mysqli_error($con));
}

if (mysqli_num_rows($notificationQuery) === 0) {

    $insertNotification = mysqli_query(
        $con,
        "INSERT INTO notification
        (
            noti_sender,
            noti_receiver,
            notification_type,
            notification_desc,
            seen,
            date_time
        )
        VALUES
        (
            '$stridSafe',
            '$searchidSafe',
            'Shortlisted',
            'Shortlisted Profile',
            'unseen',
            NOW()
        )"
    );

    if (!$insertNotification) {
        die('Notification insert failed: ' . mysqli_error($con));
    }
}

$shortview = mysqli_query(
    $con,
    "SELECT * FROM shortlist_profile
     WHERE mat_id='$stridSafe'
     AND profile_id='$searchidSafe'
     LIMIT 1"
);

if (!$shortview) {
    die('Shortlist query failed: ' . mysqli_error($con));
}

if (mysqli_num_rows($shortview) === 0) {

    $now = date('d-m-Y');

    $insertShortlist = mysqli_query(
        $con,
        "INSERT INTO shortlist_profile
        (
            mat_id,
            profile_id,
            when1
        )
        VALUES
        (
            '$stridSafe',
            '$searchidSafe',
            '$now'
        )"
    );

    if (!$insertShortlist) {
        die('Shortlist insert failed: ' . mysqli_error($con));
    }
}

$receiverQuery = mysqli_query(
    $con,
    "SELECT * FROM register
     WHERE MatriID='$searchidSafe'
     LIMIT 1"
);

if (!$receiverQuery) {
    die('Receiver query failed: ' . mysqli_error($con));
}

$receiver = mysqli_fetch_assoc($receiverQuery);

if (!$receiver) {
    die('Receiver profile not found.');
}

$senderQuery = mysqli_query(
    $con,
    "SELECT * FROM register
     WHERE MatriID='$stridSafe'
     LIMIT 1"
);

if (!$senderQuery) {
    die('Sender query failed: ' . mysqli_error($con));
}

$sender = mysqli_fetch_assoc($senderQuery);

if (!$sender) {
    die('Sender profile not found.');
}

$receiverName = $receiver['Name'] ?? '';
$receiverEmail = trim((string)($receiver['ConfirmEmail'] ?? ''));

$senderName = trim((string)($sender['Name'] ?? ''));
$senderNameParts = preg_split('/\s+/', $senderName);
$senderFirstName = $senderNameParts[0] ?? $senderName;

$photo = $sender['Photo1'] ?? '';
$age = $sender['Age'] ?? '';
$city = $sender['City'] ?? '';
$education = $sender['Education'] ?? '';
$occupation = $sender['Occupation'] ?? '';
$heightValue = $sender['Height'] ?? '';

$dates = date('d-m-Y');

$heightOptions = [
    '1' => '4ft',
    '2' => '4Ft 1 inch',
    '3' => '4Ft 2 inch',
    '4' => '4Ft 3 inch',
    '5' => '4Ft 4 inch',
    '6' => '4Ft 5 inch',
    '7' => '4Ft 6 inch',
    '8' => '4Ft 7 inch',
    '9' => '4Ft 8 inch',
    '10' => '4Ft 9 inch',
    '11' => '4Ft 10 inch',
    '12' => '4Ft 11 inch',
    '13' => '5Ft',
    '14' => '5Ft 1 inch',
    '15' => '5Ft 2 inch',
    '16' => '5Ft 3 inch',
    '17' => '5Ft 4 inch',
    '18' => '5Ft 5 inch',
    '19' => '5Ft 6 inch',
    '20' => '5Ft 7 inch',
    '21' => '5Ft 8 inch',
    '22' => '5Ft 9 inch',
    '23' => '5Ft 10 inch',
    '24' => '5Ft 11 inch',
    '25' => '6Ft',
    '26' => '6Ft 1 inch',
    '27' => '6Ft 2 inch',
    '28' => '6Ft 3 inch',
    '29' => '6Ft 4 inch',
    '30' => '6Ft 5 inch',
    '31' => '6Ft 6 inch',
    '32' => '6Ft 7 inch',
    '33' => '6Ft 8 inch',
    '34' => '6Ft 9 inch',
    '35' => '6Ft 10 inch',
    '36' => '6Ft 11 inch',
    '37' => '7Ft'
];

$height = $heightOptions[(string)$heightValue] ?? 'Null';

$emailVerificationQuery = mysqli_query(
    $con,
    "SELECT verification
     FROM emailverify
     WHERE MatriID='$searchidSafe'
     LIMIT 1"
);

if (!$emailVerificationQuery) {
    die('Email verification query failed: ' . mysqli_error($con));
}

$emailVerification = mysqli_fetch_assoc($emailVerificationQuery);

$emailVerified = (
    $emailVerification &&
    ($emailVerification['verification'] ?? '') === 'Yes'
);

if ($emailVerified && $receiverEmail !== '') {

    $safeReceiverName = htmlspecialchars(
        $receiverName,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeSenderName = htmlspecialchars(
        $senderFirstName,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeAge = htmlspecialchars(
        (string)$age,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeHeight = htmlspecialchars(
        (string)$height,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeCity = htmlspecialchars(
        (string)$city,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeOccupation = htmlspecialchars(
        (string)$occupation,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeEducation = htmlspecialchars(
        (string)$education,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeDate = htmlspecialchars(
        $dates,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeMatriID = htmlspecialchars(
        $strid,
        ENT_QUOTES,
        'UTF-8'
    );

    $logoUrl = 'https://shivrajmaratha.com/css3/assets/shivraj-logo.png';

    $profileUrl = 'https://shivrajmaratha.com/full_profile?id=' .
        urlencode($strid);

    $safeLogoUrl = htmlspecialchars(
        $logoUrl,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeProfileUrl = htmlspecialchars(
        $profileUrl,
        ENT_QUOTES,
        'UTF-8'
    );

    $photoHtml = '';

    if ($photo !== '') {

        $photoUrl = 'https://shivrajmaratha.com/gallary/' . $photo;

        $safePhotoUrl = htmlspecialchars(
            $photoUrl,
            ENT_QUOTES,
            'UTF-8'
        );

        $photoHtml = "
        <td width=\"209\" valign=\"top\">
            <img
                src=\"$safePhotoUrl\"
                width=\"209\"
                height=\"232\"
                alt=\"Profile Photo\"
                style=\"display:block;border:0;\"
            >
        </td>";
    }

    $htmlMessage = "
<!DOCTYPE html>
<html>
<head>
<meta charset=\"UTF-8\">
<title>Shortlisted by Someone - Shivraj Maratha</title>
</head>

<body style=\"margin:0;padding:20px;background:#f5f5f5;font-family:Arial,Helvetica,sans-serif;\">

<table
    width=\"600\"
    align=\"center\"
    cellpadding=\"0\"
    cellspacing=\"0\"
    border=\"0\"
    style=\"background:#ffffff;border-collapse:collapse;\"
>

    <tr>
        <td
            colspan=\"3\"
            align=\"center\"
            style=\"padding:20px;border-bottom:1px solid #eeeeee;\"
        >
            <img
                src=\"$safeLogoUrl\"
                width=\"168\"
                height=\"50\"
                alt=\"Shivraj Maratha\"
                style=\"display:block;border:0;\"
            >
        </td>
    </tr>

    <tr>
        <td
            colspan=\"3\"
            style=\"padding:25px 30px 10px 30px;font-size:14px;color:#333333;\"
        >
            <strong>Date:</strong> $safeDate
        </td>
    </tr>

    <tr>
        <td
            colspan=\"3\"
            style=\"padding:10px 30px 20px 30px;font-size:15px;line-height:1.6;color:#333333;\"
        >
            Dear $safeReceiverName,
            <br><br>
            Your profile has been shortlisted by
            <strong>$safeSenderName</strong>.
        </td>
    </tr>

    <tr>
        <td colspan=\"3\" style=\"padding:0 30px;\">
            <hr style=\"border:0;border-top:1px solid #eeeeee;\">
        </td>
    </tr>

    <tr>
        <td
            colspan=\"3\"
            style=\"padding:20px 30px;\"
        >

            <table
                width=\"100%\"
                cellpadding=\"0\"
                cellspacing=\"0\"
                border=\"0\"
            >

                <tr>

                    $photoHtml

                    <td
                        valign=\"top\"
                        style=\"padding-left:20px;font-size:14px;line-height:1.5;color:#333333;\"
                    >
                        <p style=\"margin:0 0 8px 0;\">
                            <strong>Name:</strong> $safeSenderName
                        </p>

                        <p style=\"margin:0 0 8px 0;\">
                            <strong>Age:</strong> $safeAge Years
                        </p>

                        <p style=\"margin:0 0 8px 0;\">
                            <strong>Height:</strong> $safeHeight
                        </p>

                        <p style=\"margin:0 0 8px 0;\">
                            <strong>City:</strong> $safeCity
                        </p>

                        <p style=\"margin:0 0 8px 0;\">
                            <strong>Occupation:</strong> $safeOccupation
                        </p>

                        <p style=\"margin:0;\">
                            <strong>Education:</strong> $safeEducation
                        </p>
                    </td>

                </tr>

            </table>

        </td>
    </tr>

    <tr>
        <td
            colspan=\"3\"
            style=\"padding:10px 30px 30px 30px;font-size:14px;color:#333333;\"
        >
            <strong>Profile ID:</strong> $safeMatriID
            <br><br>

            <a
                href=\"$safeProfileUrl\"
                style=\"display:inline-block;padding:10px 18px;background:#8b0000;color:#ffffff;text-decoration:none;border-radius:4px;\"
            >
                View Profile
            </a>
        </td>
    </tr>

    <tr>
        <td
            colspan=\"3\"
            align=\"center\"
            style=\"padding:15px;background:#f8f8f8;font-size:12px;color:#777777;\"
        >
            Shivraj Maratha
        </td>
    </tr>

</table>

</body>
</html>
";

    $mailResult = sendSMTPMail(
        $receiverEmail,
        'Shortlisted by Someone - Shivraj Maratha',
        $htmlMessage
    );

    if (!$mailResult['success']) {

        error_log(
            'Shivraj Maratha shortlist email failed for ' .
            $receiverEmail .
            ': ' .
            ($mailResult['error'] ?? 'Unknown SMTP error')
        );
    }
}

$encrypt = urlencode(
    base64_encode($searchid)
);

header(
    "Location: full_profile?msg=success&id=$encrypt"
);

exit;
?>
