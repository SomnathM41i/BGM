
<?php
require_once('sys_dbconnection.php');
include('memprotect.php');
require_once('test.php');

$today = date("d-m-Y");

$login = isset($_SESSION['MatriID']) ? trim($_SESSION['MatriID']) : '';

if ($login == '') {
    header('Location: index');
    exit;
}

$login_safe = mysqli_real_escape_string($con, $login);

$row1 = mysqli_query(
    $con,
    "SELECT * FROM register WHERE MatriID='$login_safe'"
);

$rowfetch = mysqli_fetch_array($row1);

if (!$rowfetch) {
    header('Location: index');
    exit;
}

$name = $rowfetch['Name'];
$mememail = $rowfetch['ConfirmEmail'];
$matriid = $rowfetch['MatriID'];

$rowverify = mysqli_query(
    $con,
    "SELECT * FROM emailverify WHERE MatriID='$login_safe'"
);

$fetch = mysqli_fetch_array($rowverify);
$check = $fetch ? $fetch['verification'] : '';

$sendVerificationEmail = false;

if (
    !isset($_SESSION['verification_email_sent_for']) ||
    $_SESSION['verification_email_sent_for'] !== $login
) {
    $sendVerificationEmail = true;
}

if ($check === 'Yes') {
    $sendVerificationEmail = false;
}

if ($sendVerificationEmail && !empty($mememail)) {
    $verifye = random_int(100000, 999999);

    $_SESSION['otpe'] = $verifye;

    $datev = date('d-m-Y');

    $check_u = mysqli_query(
        $con,
        "SELECT COUNT(id) AS total
         FROM emailverify
         WHERE MatriID='$login_safe'"
    );

    $fetch_u = mysqli_fetch_array($check_u);

    $totalRecords = isset($fetch_u['total'])
        ? (int)$fetch_u['total']
        : 0;

    if ($totalRecords > 0) {
        mysqli_query(
            $con,
            "UPDATE emailverify
             SET code='$verifye',
                 date='$datev',
                 verification='No'
             WHERE MatriID='$login_safe'"
        );
    } else {
        mysqli_query(
            $con,
            "INSERT INTO emailverify
            (MatriID, code, verification, date)
            VALUES
            ('$login_safe', '$verifye', 'No', '$datev')"
        );
    }

    $configdata = mysqli_query(
        $con,
        "SELECT * FROM siteconfig WHERE ID='1'"
    );

    $info = mysqli_fetch_array($configdata);

    $Webname = !empty($info['Webname'])
        ? $info['Webname']
        : 'Shivraj Maratha';

    $safeName = htmlspecialchars(
        $name,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeWebname = htmlspecialchars(
        $Webname,
        ENT_QUOTES,
        'UTF-8'
    );

    $message1 = "
    <!doctype html>
    <html>
    <head>
        <meta charset='utf-8'>
        <title>Email Verification</title>
    </head>
    <body>
        <table width='467' border='0' cellpadding='0' cellspacing='0' style=\"font-family: Arial, Helvetica, sans-serif;\">
            <tr>
                <td width='326'>
                    <img src='https://shivrajmaratha.com/css3/assets/shivraj-logo.png' width='168' height='50' alt='Shivraj Maratha'>
                </td>
                <td colspan='2' align='center' valign='middle'>
                    Date: $datev
                </td>
            </tr>
            <tr>
                <td height='20' colspan='3'>
                    <p>
                        Dear $safeName,
                        <br><br>
                        <strong>Subject: Please verify your email for $safeWebname</strong>
                        <br><br>
                        Enter the following verification code on $safeWebname to activate your account.
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan='3'>
                    <h1 style='font-size:32px;'>$verifye</h1>
                </td>
            </tr>
            <tr>
                <td colspan='3'>
                    Warm Regards,
                    <br><br>
                    Team:
                    <a href='https://shivrajmaratha.com'>$safeWebname</a>
                </td>
            </tr>
        </table>
    </body>
    </html>
    ";

    $result = sendSMTPMail(
        $mememail,
        'Email Verification',
        $message1
    );

    if (
        isset($result['success']) &&
        $result['success'] === true
    ) {
        $_SESSION['verification_email_sent_for'] = $login;
    } else {
        error_log(
            'Verification email failed for ' .
            $mememail .
            ': ' .
            (
                isset($result['message'])
                    ? $result['message']
                    : 'Unknown SMTP error'
            )
        );
    }
}

$rowverify = mysqli_query(
    $con,
    "SELECT * FROM emailverify WHERE MatriID='$login_safe'"
);

$fetch = mysqli_fetch_array($rowverify);

$verification = $fetch
    ? $fetch['verification']
    : '';

if (isset($_POST['submit'])) {
    $code = isset($fetch['code'])
        ? trim($fetch['code'])
        : '';

    $verify = isset($_POST['verify'])
        ? trim($_POST['verify'])
        : '';

    if (
        $code !== '' &&
        hash_equals((string)$code, (string)$verify)
    ) {
        mysqli_query(
            $con,
            "UPDATE emailverify
             SET verification='Yes'
             WHERE MatriID='$login_safe'"
        );

        header('Location: verifycode?msg=success');
        exit;
    }

    mysqli_query(
        $con,
        "UPDATE emailverify
         SET verification='No'
         WHERE MatriID='$login_safe'"
    );

    header('Location: verifycode?msg=fail');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Email Verification</title>

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0"
    >

    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/color-switcher-design.css" rel="stylesheet">

    <link
        rel="shortcut icon"
        href="https://shivrajmaratha.com/css3/assets/shivraj-logo.png"
        type="image/x-icon"
    >

    <link
        rel="icon"
        href="https://shivrajmaratha.com/css3/assets/shivraj-logo.png"
        type="image/x-icon"
    >

    <style>
        .verify-section {
            padding: 70px 0;
        }

        .verify-card {
            width: 100%;
            max-width: 620px;
            margin: 0 auto;
        }

        .verify-card-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .verify-description {
            max-width: 500px;
            margin: 0 auto;
            color: var(--mvv-muted);
            line-height: 1.7;
        }

        .verify-email {
            margin: 25px 0;
            padding: 15px 18px;
            border-radius: 10px;
            background: rgba(128, 0, 32, 0.06);
            text-align: center;
            color: var(--mvv-maroon);
            word-break: break-word;
        }

        .verify-email-label {
            display: block;
            margin-bottom: 5px;
            color: var(--mvv-muted);
            font-size: 13px;
        }

        .otp-field {
            width: 100%;
        }

        .otp-field input {
            width: 100%;
            height: 58px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 8px;
        }

        .verify-resend {
            margin: 18px 0 25px;
            text-align: center;
            color: var(--mvv-muted);
        }

        .verify-resend a {
            color: var(--mvv-maroon);
            font-weight: 600;
            text-decoration: none;
        }

        .verify-resend a:hover {
            text-decoration: underline;
        }

        .verify-alert {
            margin-bottom: 25px;
            padding: 14px 18px;
            border-radius: 10px;
            text-align: center;
        }

        .verify-alert.error {
            background: rgba(220, 53, 69, 0.08);
            color: #dc3545;
        }

        .verify-success {
            text-align: center;
        }

        .verify-success-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(46, 125, 50, 0.1);
            color: var(--mvv-green);
            font-size: 30px;
        }

        .verify-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            max-width: 100%;
            margin: 18px auto 0;
            padding: 8px 16px;
            gap: 10px;
        }

        .verify-breadcrumb a,
        .verify-breadcrumb span {
            white-space: nowrap;
            font-size: 14px;
        }

        .verify-breadcrumb a {
            text-decoration: none;
        }

        .verify-breadcrumb span::before {
            content: "/";
            margin-right: 10px;
            opacity: 0.7;
        }

        @media (max-width: 767px) {
            .verify-section {
                padding: 45px 0;
            }

            .verify-card {
                max-width: 100%;
            }

            .otp-field input {
                height: 54px;
                font-size: 21px;
                letter-spacing: 5px;
            }

            .verify-breadcrumb {
                margin-top: 15px;
            }
        }

        @media (max-width: 480px) {
            .verify-email {
                padding: 13px 12px;
            }

            .verify-breadcrumb {
                padding: 7px 12px;
            }
        }
    </style>
</head>

<body>
<div class="page-wrapper">

    <div class="preloader"></div>

    <span class="header-span"></span>

    <?php include('header.php'); ?>

    <main class="mvv-page">


        <section class="mvv-section verify-section">
            <div class="mvv-container">

                <div class="mvv-form verify-card">

                    <?php if (
                        isset($_GET['msg']) &&
                        $_GET['msg'] === 'success'
                    ) { ?>

                        <div class="verify-success">

                            <div class="verify-success-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <!--<div class="mvv-eyebrow">-->
                            <!--    Email Verification-->
                            <!--</div>-->

                            <h2 class="mvv-title">
                                Email Verified Successfully!
                            </h2>

                            <p class="verify-description">
                                Your email address has been verified successfully.
                            </p>

                            <div style="margin-top:25px;">
                                <a
                                    href="index_dashboard"
                                    class="mvv-btn maroon w-100"
                                >
                                    <i class="bi bi-house-door-fill"></i>
                                    Continue to Dashboard
                                </a>
                            </div>

                        </div>

                    <?php } elseif ($verification === 'Yes') { ?>

                        <div class="verify-success">

                            <div class="verify-success-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <!--<div class="mvv-eyebrow">-->
                            <!--    Email Verification-->
                            <!--</div>-->

                            <h2 class="mvv-title">
                                Email Already Verified
                            </h2>

                            <p class="verify-description">
                                Your email address has already been verified.
                            </p>

                            <div style="margin-top:25px;">
                                <a
                                    href="index_dashboard"
                                    class="mvv-btn maroon w-100"
                                >
                                    <i class="bi bi-house-door-fill"></i>
                                    Continue to Dashboard
                                </a>
                            </div>

                        </div>

                    <?php } else { ?>

                        <?php if (
                            isset($_GET['msg']) &&
                            $_GET['msg'] === 'fail'
                        ) { ?>

                            <div class="verify-alert error">
                                <strong>Invalid Verification Code</strong>
                                <br>
                                The verification code you entered is incorrect.
                                Please try again.
                            </div>

                        <?php } ?>

                        <div class="verify-card-header">

                            <!--<div class="mvv-eyebrow">-->
                            <!--    Email Verification-->
                            <!--</div>-->

                            <h2 class="mvv-title">
                                Verify Your Email Address
                            </h2>

                            <p class="verify-description">
                                We have sent a 6-digit verification code to your
                                registered email address. Enter the code below
                                to verify your email.
                            </p>

                        </div>

                        <div class="verify-email">
                            <span class="verify-email-label">
                                Registered Email
                            </span>

                            <?php
                            echo htmlspecialchars(
                                $rowfetch['ConfirmEmail'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                        <form
                            method="post"
                            action=""
                            id="contact-form"
                        >

                            <div class="mvv-form-grid">

                                <div class="mvv-field otp-field full">

                                    <label for="verify">
                                        Verification Code
                                    </label>

                                    <input
                                        type="text"
                                        id="verify"
                                        name="verify"
                                        maxlength="6"
                                        inputmode="numeric"
                                        autocomplete="one-time-code"
                                        placeholder="Enter 6-digit code"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                                        required
                                    >

                                </div>

                                <?php if (
                                    isset($fetch['date']) &&
                                    $fetch['date'] != $today
                                ) { ?>

                                    <div class="full verify-resend">

                                        Didn't receive the code?

                                        <a
                                            href="resend_mail.php?id=<?php echo urlencode($login); ?>"
                                        >
                                            Resend Email
                                        </a>

                                    </div>

                                <?php } ?>

                                <div class="full">

                                    <button
                                        class="mvv-nav-btn mvv-nav-btn-primary"
                                        type="submit"
                                        name="submit"
                                    >
                                        <i class="bi bi-check-circle-fill"></i>
                                        Verify Email
                                    </button>

                                </div>

                            </div>

                        </form>

                    <?php } ?>

                </div>

            </div>
        </section>

    </main>

    <?php include('footer.php'); ?>

</div>

<script src="js/jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/appear.js"></script>
<script src="js/owl.js"></script>
<script src="js/wow.js"></script>
<script src="js/validate.js"></script>
<script src="js/script.js"></script>
<script src="js/color-settings.js"></script>

<script>
$(document).ready(function() {
    $('.btn').on('click', function() {
        var $this = $(this);
        var originalText = $this.html();

        $this.data('original-text', originalText);

        $this.html(
            '<i class="fa fa-spinner fa-spin fas"></i>' +
            '<span class="btn-title">Loading</span>'
        );

        setTimeout(function() {
            $this.html($this.data('original-text'));
        }, 500);
    });
});
</script>

</body>
</html>
