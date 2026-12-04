<?php
ob_start();

require_once('sys_dbconnection.php');
include_once('memprotect.php');
include_once('siteconfig.php');

$login = $_SESSION['MatriID'] ?? $_SESSION['matriid'] ?? '';

$login = trim((string)$login);
// print_r($login); exit;
if ($login === '') {
    header('Location: index');
    exit;
}

$loginSafe = mysqli_real_escape_string($con, $login);

$profileQuery = mysqli_query(
    $con,
    "SELECT * FROM register WHERE MatriID='$loginSafe' LIMIT 1"
);

$profile = $profileQuery ? mysqli_fetch_assoc($profileQuery) : [];

if (!$profile) {
    header('Location: index');
    exit;
}

$matriid = $profile['MatriID'];

$questions = [
    [
        'key' => 'que1',
        'name' => 'out',
        'title' => 'How often do you go out?',
        'type' => 'radio',
        'options' => [
            '1' => 'Twice a week or more',
            '2' => 'Once a week',
            '3' => 'Twice a month',
            '4' => 'Once a month or less'
        ]
    ],
    [
        'key' => 'que2',
        'name' => 'clothes',
        'title' => 'How would you describe your clothing preferences?',
        'type' => 'radio',
        'options' => [
            '5' => 'Only foreign or premium brands',
            '6' => 'Mostly foreign brands',
            '7' => 'Mostly local brands',
            '8' => 'Only local brands'
        ]
    ],
    [
        'key' => 'que3',
        'name' => 'free',
        'title' => 'How do you spend your free time?',
        'type' => 'checkbox',
        'options' => [
            '9' => 'Meditation or spiritual activities',
            '10' => 'Time with family',
            '11' => 'Hobbies or recreational activities',
            '12' => 'Time with friends'
        ]
    ],
    [
        'key' => 'que4',
        'name' => 'parlour',
        'title' => 'How often do you visit a salon or beauty parlour?',
        'type' => 'radio',
        'options' => [
            '13' => 'Once a week',
            '14' => 'Twice a month',
            '15' => 'Once a month',
            '16' => 'Occasionally'
        ]
    ],
    [
        'key' => 'que5',
        'name' => 'pub',
        'title' => 'How often do you go drinking or visit a pub?',
        'type' => 'radio',
        'options' => [
            '17' => 'Once a week or more',
            '18' => 'Once or twice a month',
            '19' => 'Rarely',
            '20' => 'Never'
        ]
    ],
    [
        'key' => 'que6',
        'name' => 'date_choice',
        'title' => 'What would you choose for a romantic date?',
        'type' => 'radio',
        'options' => [
            '21' => 'Candlelight dinner at home',
            '22' => 'Lunch or dinner at a deluxe hotel',
            '23' => 'A long drive',
            '24' => 'Tea and snacks at a street vendor'
        ]
    ],
    [
        'key' => 'que7',
        'name' => 'social',
        'title' => 'Which social platforms do you use most?',
        'type' => 'checkbox',
        'options' => [
            '25' => 'Facebook',
            '26' => 'WhatsApp',
            '27' => 'Instagram',
            '28' => 'X (Twitter)'
        ]
    ],
    [
        'key' => 'que8',
        'name' => 'shopping',
        'title' => 'Do you like shopping?',
        'type' => 'radio',
        'options' => [
            '29' => 'Yes',
            '30' => 'Sometimes',
            '31' => 'Only when needed',
            '32' => 'No'
        ]
    ],
    [
        'key' => 'que9',
        'name' => 'traveling',
        'title' => 'What do you prefer while travelling?',
        'type' => 'radio',
        'options' => [
            '33' => 'Flexible about place and time',
            '34' => 'Trekking and adventure',
            '35' => 'Peaceful places close to nature',
            '36' => 'I do not like travelling'
        ]
    ],
    [
        'key' => 'que10',
        'name' => 'personality',
        'title' => 'Which spending style describes you?',
        'type' => 'radio',
        'options' => [
            '37' => 'I enjoy spending on luxury products',
            '38' => 'I sometimes enjoy luxury products',
            '39' => 'I spend for comfort and convenience',
            '40' => 'I prefer economical choices'
        ]
    ]
];

$existing = [];

$existingQuery = mysqli_query(
    $con,
    "SELECT * FROM compatibility WHERE MatriID='$loginSafe' ORDER BY id DESC LIMIT 1"
);

if ($existingQuery) {
    $existing = mysqli_fetch_assoc($existingQuery) ?: [];
}

$formValues = $existing;
$errors = [];
$message = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $submitted = [];

    foreach ($questions as $question) {

        $column = $question['key'];
        $fieldName = $question['name'];
        $allowedValues = array_map('strval', array_keys($question['options']));

        if ($question['type'] === 'checkbox') {

            $values = $_POST[$fieldName] ?? [];

            if (!is_array($values)) {
                $values = [];
            }

            $cleanValues = [];

            foreach ($values as $value) {

                $value = trim((string)$value);

                if (in_array($value, $allowedValues, true)) {
                    $cleanValues[] = $value;
                }
            }

            $cleanValues = array_values(array_unique($cleanValues));

            if (empty($cleanValues)) {
                $errors[] = 'Please answer: ' . $question['title'];
                $submitted[$column] = '';
            } else {
                $submitted[$column] = implode(',', $cleanValues);
            }

        } else {

            $value = isset($_POST[$fieldName])
                ? trim((string)$_POST[$fieldName])
                : '';

            if (!in_array($value, $allowedValues, true)) {
                $errors[] = 'Please answer: ' . $question['title'];
                $submitted[$column] = '';
            } else {
                $submitted[$column] = $value;
            }
        }
    }

    $formValues = $submitted;

    if (empty($errors)) {

        $que1 = mysqli_real_escape_string($con, $submitted['que1']);
        $que2 = mysqli_real_escape_string($con, $submitted['que2']);
        $que3 = mysqli_real_escape_string($con, $submitted['que3']);
        $que4 = mysqli_real_escape_string($con, $submitted['que4']);
        $que5 = mysqli_real_escape_string($con, $submitted['que5']);
        $que6 = mysqli_real_escape_string($con, $submitted['que6']);
        $que7 = mysqli_real_escape_string($con, $submitted['que7']);
        $que8 = mysqli_real_escape_string($con, $submitted['que8']);
        $que9 = mysqli_real_escape_string($con, $submitted['que9']);
        $que10 = mysqli_real_escape_string($con, $submitted['que10']);

        $date = date('d-m-Y');

        if (!empty($existing['id'])) {

            $id = (int)$existing['id'];

            $sql = "
                UPDATE compatibility
                SET
                    que1='$que1',
                    que2='$que2',
                    que3='$que3',
                    que4='$que4',
                    que5='$que5',
                    que6='$que6',
                    que7='$que7',
                    que8='$que8',
                    que9='$que9',
                    que10='$que10',
                    date='$date'
                WHERE id=$id
                LIMIT 1
            ";

        } else {

            $sql = "
                INSERT INTO compatibility
                (
                    MatriID,
                    que1,
                    que2,
                    que3,
                    que4,
                    que5,
                    que6,
                    que7,
                    que8,
                    que9,
                    que10,
                    date
                )
                VALUES
                (
                    '$loginSafe',
                    '$que1',
                    '$que2',
                    '$que3',
                    '$que4',
                    '$que5',
                    '$que6',
                    '$que7',
                    '$que8',
                    '$que9',
                    '$que10',
                    '$date'
                )
            ";
        }

        $saveQuery = mysqli_query($con, $sql);

        if ($saveQuery) {
            header('Location: compability.php?msg=success');
            exit;
        }

        $errors[] = 'Unable to save compatibility details: ' . mysqli_error($con);
    }
}
$answeredCount = 0;

foreach ($questions as $question) {

    $value = trim((string)($formValues[$question['key']] ?? ''));

    if ($value !== '') {
        $answeredCount++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Compatibility - Bagwan Humsafar Matrimony</title>

    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="<?php echo BRAND_LOGO_PNG; ?>"
    >

    <link
        rel="stylesheet"
        href="css3/Style.css?v=brand2"
    >

    <link
        rel="stylesheet"
        href="css3/mvv-premium.css?v=brand2"
    >

    <style>

        .compat-shell {
            max-width: 980px;
            margin: 0 auto;
        }

        .compat-intro {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 22px 24px;
            margin-bottom: 22px;
            border: 1px solid var(--mvv-border);
            background: #fff;
            box-shadow: 0 10px 28px rgba(58, 42, 34, .07);
        }

        .compat-intro h2 {
            margin: 0 0 5px;
            color: var(--mvv-maroon);
            font-size: 1.25rem;
        }

        .compat-intro p {
            margin: 0;
            color: var(--mvv-muted);
            font-size: .9rem;
        }

        .compat-progress {
            min-width: 150px;
            text-align: right;
        }

        .compat-progress strong {
            display: block;
            color: var(--mvv-saffron);
            font-size: 1.25rem;
        }

        .compat-progress-bar {
            height: 7px;
            margin-top: 7px;
            overflow: hidden;
            border-radius: 20px;
            background: #eee;
        }

        .compat-progress-bar span {
            display: block;
            height: 100%;
            background: linear-gradient(
                90deg,
                var(--mvv-saffron),
                var(--mvv-gold)
            );
        }

        .compat-alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: .9rem;
        }

        .compat-alert.success {
            color: #285d35;
            border: 1px solid #a9d7b5;
            background: #edf9f0;
        }

        .compat-alert.info {
            color: var(--mvv-maroon);
            border: 1px solid rgba(14, 81, 68, .2);
            background: rgba(14, 81, 68, .06);
        }

        .compat-alert.error {
            color: #126756;
            border: 1px solid #e5aaaa;
            background: #fff0f0;
        }

        .compat-alert ul {
            margin: 7px 0 0;
            padding-left: 20px;
        }

        .compat-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .compat-question {
            min-width: 0;
            padding: 22px;
            border: 1px solid var(--mvv-border);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 7px 20px rgba(58, 42, 34, .05);
        }

        .compat-question h3 {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0 0 16px;
            color: var(--mvv-maroon);
            font-size: 1rem;
            line-height: 1.45;
        }

        .compat-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 27px;
            width: 27px;
            height: 27px;
            border-radius: 50%;
            background: #eaf5f0;
            color: var(--mvv-saffron);
            font-size: .78rem;
        }

        .compat-required {
            color: #c6382d;
        }

        .compat-options {
            display: grid;
            gap: 9px;
        }

        .compat-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 11px 12px;
            border: 1px solid #eadfd6;
            border-radius: 8px;
            background: #fffaf6;
            color: var(--mvv-text);
            font-size: .88rem;
            font-weight: 500;
            line-height: 1.35;
            cursor: pointer;
        }

        .compat-option:hover {
            border-color: var(--mvv-gold);
            background: #fff5e9;
        }

        .compat-option input {
            flex: 0 0 auto;
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--mvv-saffron);
        }

        .compat-option span {
            flex: 1;
        }

        .compat-actions {
            position: sticky;
            bottom: 0;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 22px;
            padding: 16px 20px;
            border: 1px solid var(--mvv-border);
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 -8px 28px rgba(58, 42, 34, .08);
            backdrop-filter: blur(12px);
        }

        .compat-actions span {
            color: var(--mvv-muted);
            font-size: .86rem;
        }

        @media (max-width: 760px) {

            .compat-grid {
                grid-template-columns: 1fr;
            }

            .compat-intro {
                align-items: flex-start;
                flex-direction: column;
            }

            .compat-progress {
                width: 100%;
                text-align: left;
            }

            .compat-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .compat-actions .mvv-btn {
                width: 100%;
            }
        }

    </style>

</head>

<body>

<?php include('header.php'); ?>

<main class="mvv-page">

    <section class="mvv-page-hero">

        <div class="mvv-container">

            <div class="mvv-eyebrow">
                Profile
            </div>

            <h1>
                My Compatibility
            </h1>

            <p>
                Tell us about your lifestyle and preferences to improve your matches.
            </p>

            <nav
                class="mvv-breadcrumb"
                aria-label="breadcrumb"
            >
                <a href="index_dashboard">
                    Dashboard
                </a>

                <span>
                    Compatibility
                </span>
            </nav>

            <div class="mvv-dashboard-return-row">

                <a
                    class="mvv-dashboard-return"
                    href="index_dashboard"
                >
                    <i
                        class="fas fa-arrow-left"
                        aria-hidden="true"
                    ></i>

                    Return to Dashboard
                </a>

            </div>

        </div>

    </section>

    <section class="mvv-section">

        <div class="mvv-container">

            <div class="compat-shell">

                <?php if ($message === 'success') { ?>

                    <div
                        class="compat-alert success"
                        role="status"
                    >
                        Your compatibility preferences were saved successfully.
                    </div>

                <?php } ?>

                <?php if ($message === 'unchanged') { ?>

                    <div
                        class="compat-alert info"
                        role="status"
                    >
                        No changes were detected.
                    </div>

                <?php } ?>

                <?php if (!empty($errors)) { ?>

                    <div
                        class="compat-alert error"
                        role="alert"
                    >

                        <strong>
                            Please check the following:
                        </strong>

                        <ul>

                            <?php foreach ($errors as $error) { ?>

                                <li>
                                    <?php
                                    echo htmlspecialchars(
                                        $error,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    ?>
                                </li>

                            <?php } ?>

                        </ul>

                    </div>

                <?php } ?>

                <div class="compat-intro">

                    <div>

                        <h2>
                            Lifestyle Compatibility
                        </h2>

                        <p>
                            Answer all 10 questions. For checkbox questions, you may select more than one answer.
                        </p>

                    </div>

                    <div class="compat-progress">

                        <strong>
                            <?php echo $answeredCount; ?>/10 answered
                        </strong>

                        <div class="compat-progress-bar">

                            <span
                                style="width: <?php echo ($answeredCount * 10); ?>%;"
                            ></span>

                        </div>

                    </div>

                </div>

                <form
                    method="post"
                    action="compability.php"
                    id="compatibilityForm"
                    autocomplete="off"
                >

                    <div class="compat-grid">

                        <?php

                        $number = 0;

                        foreach ($questions as $question) {

                            $number++;

                            $savedValue = (string)(
                                $formValues[$question['key']] ?? ''
                            );

                            $savedValues = array_filter(
                                array_map(
                                    'trim',
                                    explode(',', $savedValue)
                                ),
                                function ($value) {
                                    return $value !== '';
                                }
                            );

                        ?>

                            <fieldset class="compat-question">

                                <h3>

                                    <span class="compat-number">
                                        <?php echo $number; ?>
                                    </span>

                                    <span>

                                        <?php
                                        echo htmlspecialchars(
                                            $question['title'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
                                        ?>

                                        <span class="compat-required">
                                            *
                                        </span>

                                    </span>

                                </h3>

                                <div class="compat-options">

                                    <?php foreach ($question['options'] as $value => $label) { ?>

                                        <?php

                                        $checked = in_array(
                                            (string)$value,
                                            $savedValues,
                                            true
                                        );

                                        ?>

                                        <label class="compat-option">

                                            <input
                                                type="<?php echo $question['type']; ?>"
                                                name="<?php echo htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8'); ?><?php echo $question['type'] === 'checkbox' ? '[]' : ''; ?>"
                                                value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>"
                                                <?php echo $checked ? 'checked' : ''; ?>
                                            >

                                            <span>
                                                <?php
                                                echo htmlspecialchars(
                                                    $label,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                );
                                                ?>
                                            </span>

                                        </label>

                                    <?php } ?>

                                </div>

                            </fieldset>

                        <?php } ?>

                    </div>

                    <div class="compat-actions">

                        <span>
                            All questions are required for an accurate compatibility score.
                        </span>

                        <button
                            class="mvv-btn mvv-btn-primary"
                            type="submit"
                            name="submit"
                            value="1"
                        >
                            Save Compatibility
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</main>

<?php include('footer3.php'); ?>

</body>

</html>