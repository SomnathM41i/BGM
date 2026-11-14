<?php

require_once('sys_dbconnection.php');
require_once('test.php');

/* =========================================================
   Get requested Matrimony ID
   ========================================================= */

$mid = isset($_GET['id']) ? trim($_GET['id']) : '';

if ($mid == '') {
    header('Location: verifycode.php');
    exit;
}

/* =========================================================
   Generate new verification OTP
   ========================================================= */

$_SESSION['otpe'] = rand(111111, 999999);
$verifye = $_SESSION['otpe'];

/* =========================================================
   Get member details
   ========================================================= */

$mid_safe = mysqli_real_escape_string($con, $mid);

$rowf = mysqli_query(
    $con,
    "SELECT * FROM register WHERE MatriID='$mid_safe'"
);

if (!$rowf) {
    header('Location: verifycode.php');
    exit;
}

$rowfe = mysqli_fetch_array($rowf);

if (!$rowfe) {
    header('Location: verifycode.php');
    exit;
}

$name = $rowfe['Name'];
$mememail = $rowfe['ConfirmEmail'];
$matriid = $rowfe['MatriID'];

/* =========================================================
   Check existing verification record
   ========================================================= */

$check_u = mysqli_query(
    $con,
    "SELECT COUNT(id) AS total FROM emailverify WHERE MatriID='$matriid'"
);

if (!$check_u) {
    header('Location: verifycode.php');
    exit;
}

$fetch_u = mysqli_fetch_array($check_u);
$check = (int)$fetch_u['total'];

$datev = date('d-m-Y');

/* =========================================================
   Update / Insert verification record
   ========================================================= */

if ($check == 1) {

    $verifymail = mysqli_query(
        $con,
        "UPDATE emailverify
         SET code='$verifye',
             date='$datev',
             verification='No'
         WHERE MatriID='$matriid'"
    );

} else {

    $verifymail = mysqli_query(
        $con,
        "INSERT INTO emailverify
         (MatriID, code, verification, date)
         VALUES
         ('$matriid', '$verifye', 'No', '$datev')"
    );
}

/* =========================================================
   Get website configuration
   ========================================================= */

$query = "SELECT * FROM siteconfig WHERE ID='1'";

$configdata = mysqli_query($con, $query);

if (!$configdata) {
    header('Location: verifycode.php');
    exit;
}

$info = mysqli_fetch_array($configdata);

$webfriendlyname = $info['WebFriendlyname'];
$Webname = $info['Webname'];
$logo = $info['Weblogopath'];

$dates = date('d-m-Y');

/* =========================================================
   Build verification email
   ========================================================= */

$message1 = "
<!doctype html>
<html>
<head>
<meta charset='utf-8'>
<title>Email Verify</title>
</head>

<body>

<table width='467' border='0'
style=\"font-family: 'Lucida Grande', 'Lucida Sans Unicode',
'Lucida Sans', 'DejaVu Sans', Verdana, sans-serif\"
cellpadding='0' cellspacing='0'>

    <tr>

        <td width='326'>
            <img
                src='https://shivrajmaratha.com/css3/assets/shivraj-logo.png'
                width='168'
                height='50'
                alt='Shivraj Maratha'
            >
        </td>

        <td colspan='2'
            align='center'
            valign='middle'>
            Date: $dates
        </td>

    </tr>

    <tr>
        <td height='20' colspan='3'>
            <p>
                Dear " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ",<br>

                Subject: Please verify your email for "
                . htmlspecialchars($Webname, ENT_QUOTES, 'UTF-8') . "

                <br>
            </p>
        </td>
    </tr>

    <tr>

        <td colspan='2' valign='top'>

            Enter the following code in our "
            . htmlspecialchars($Webname, ENT_QUOTES, 'UTF-8') . "
            to activate your account.

            <br>

        </td>

        <td width='28'>&nbsp;</td>

    </tr>

    <tr>

        <td colspan='3'>
            <h1>$verifye</h1>
        </td>

    </tr>

    <tr>

        <td colspan='2'>
            Warm Regards,
        </td>

        <td>&nbsp;</td>

    </tr>

    <tr>

        <td colspan='2'>
            Team:
            <a href='https://shivrajmaratha.com'>
                " . htmlspecialchars($Webname, ENT_QUOTES, 'UTF-8') . "
            </a>
        </td>

        <td>&nbsp;</td>

    </tr>

</table>

</body>
</html>
";

/* =========================================================
   Send email using custom SMTP
   ========================================================= */

$subject = "Email Verification";
$email = trim($mememail);

$msg = "";

if ($email != "") {

    set_time_limit(30);

    $result = sendSMTPMail(
        $email,
        $subject,
        $message1
    );

    if ($result['success']) {

        $msg = "Your E-mail is sent successfully.";

    } else {

        /*
         * Log the actual SMTP error.
         * Do not show SMTP credentials/errors to the user.
         */

        error_log(
            "Verification email failed for {$email}: "
            . ($result['message'] ?? 'Unknown SMTP error')
        );

        $msg = "Unable to send the verification email right now. Please try again later.";
    }

} else {

    $msg = "Registered email address was not found.";
}

/* =========================================================
   Redirect back to verification page
   ========================================================= */

header('Location: verifycode.php');
exit;


/* =========================================================
   rteSafe function
   ========================================================= */

if (!function_exists('rteSafe')) {

    function rteSafe($strText)
    {
        $tmpString = $strText;

        // Convert single quotes
        $tmpString = str_replace(chr(145), chr(39), $tmpString);
        $tmpString = str_replace(chr(146), chr(39), $tmpString);
        $tmpString = str_replace("'", "&#39;", $tmpString);

        // Convert double quotes
        $tmpString = str_replace(chr(147), chr(34), $tmpString);
        $tmpString = str_replace(chr(148), chr(34), $tmpString);

        // Remove line breaks
        $tmpString = str_replace(chr(10), " ", $tmpString);
        $tmpString = str_replace(chr(13), " ", $tmpString);

        return $tmpString;
    }
}

?>