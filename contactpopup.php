
<?php
require_once 'sys_dbconnection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$login = $_SESSION['MatriID'] ?? '';
$searchid = $_POST['rowid'] ?? '';

if (!is_string($login) || $login === '' ||
    !is_string($searchid) || trim($searchid) === '') {
    http_response_code(400);
    exit('Invalid member ID.');
}

try {
    mysqli_begin_transaction($con);

    // Verify the target profile before deducting contacts.
    $stmt = $con->prepare(
        "SELECT * FROM register
         WHERE MatriID = ? AND auto_approve = '1'
         LIMIT 1"
    );
    $stmt->bind_param('s', $searchid);
    $stmt->execute();
    $viewedmem_rec = $stmt->get_result()->fetch_assoc();

    if (!$viewedmem_rec) {
        mysqli_rollback($con);
        http_response_code(404);
        exit('Profile not available.');
    }

    // Lock the logged-in member's record.
    $stmt = $con->prepare(
        "SELECT MatriID, Noofcontacts, Status,
                Memshipexpirydate
         FROM register
         WHERE MatriID = ?
         FOR UPDATE"
    );
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $member = $stmt->get_result()->fetch_assoc();

    if (!$member) {
        mysqli_rollback($con);
        http_response_code(403);
        exit('Member not found.');
    }

    // Has this member already viewed the contact?
    $stmt = $con->prepare(
        "SELECT 1 FROM viewedaddress
         WHERE who1 = ? AND whom1 = ?
         LIMIT 1"
    );
    $stmt->bind_param('ss', $login, $searchid);
    $stmt->execute();
    $alreadyViewed = (bool) $stmt->get_result()->fetch_row();

    if (!$alreadyViewed) {
        // Preserve the existing membership-status conditions.
        $expiry = $member['Memshipexpirydate'];

        $eligible =
            !in_array($member['Status'], ['InActive', 'Active'], true)
            && !empty($expiry)
            && substr($expiry, 0, 10) >= date('Y-m-d')
            && (int) $member['Noofcontacts'] > 0;

        if (!$eligible) {
            mysqli_rollback($con);
            http_response_code(403);
            exit('Membership expired or no contacts remaining.');
        }

        $viewDate = date('d-m-Y');

        $stmt = $con->prepare(
            "INSERT INTO viewedaddress (who1, whom1, when1)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param('sss', $login, $searchid, $viewDate);
        $stmt->execute();

        $stmt = $con->prepare(
            "UPDATE register
             SET Noofcontacts = Noofcontacts - 1
             WHERE MatriID = ? AND Noofcontacts > 0"
        );
        $stmt->bind_param('s', $login);
        $stmt->execute();

        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Contact deduction failed.');
        }

        // Create the notification only if one doesn't exist.
        $stmt = $con->prepare(
            "SELECT 1 FROM notification
             WHERE noti_sender = ?
               AND noti_receiver = ?
               AND notification_type = 'Viewed Contact'
             LIMIT 1"
        );
        $stmt->bind_param('ss', $login, $searchid);
        $stmt->execute();

        if (!$stmt->get_result()->fetch_row()) {
            $stmt = $con->prepare(
                "INSERT INTO notification
                 (noti_sender, noti_receiver,
                  notification_type, notification_desc,
                  seen, date_time)
                 VALUES (?, ?, 'Viewed Contact',
                         'Viewed Contact', 'unseen', NOW())"
            );
            $stmt->bind_param('ss', $login, $searchid);
            $stmt->execute();
        }
    }

    $stmt = $con->prepare(
        "SELECT verification FROM emailverify
         WHERE MatriID = ? LIMIT 1"
    );
    $stmt->bind_param('s', $searchid);
    $stmt->execute();
    $emailver = $stmt->get_result()->fetch_assoc() ?: [];

    $stmt = $con->prepare(
        "SELECT docapprove FROM document
         WHERE MatriID = ? LIMIT 1"
    );
    $stmt->bind_param('s', $searchid);
    $stmt->execute();
    $docver = $stmt->get_result()->fetch_assoc() ?: [];

    mysqli_commit($con);

} catch (Throwable $e) {
    mysqli_rollback($con);

    error_log(
        'contactpopup.php: ' . $e->getMessage() .
        ' at line ' . $e->getLine()
    );

    http_response_code(500);
    exit('Unable to load contact details.');
}
?>


<?php
function contactEscape($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<div class="modal-header">
    <h4 class="modal-title">View Contact</h4>
    <button type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"></button>
</div>

<div class="modal-body">
    <div class="schedule-timeline">
        <div class="auto-container">
            <div class="sec-title text-center">
                <span class="title">Contact Details</span>
            </div>

            <div class="pricing-block-three col-12 mt-3">
                <div class="inner-box">

                    <h4>
                        <?= contactEscape($viewedmem_rec['MatriID']) ?>
                    </h4>

                    <ul class="features">
                        <li>
                            <strong>Name:</strong>
                            <?= contactEscape($viewedmem_rec['Name']) ?>
                        </li>

                        <li>
                            <strong>Father Name:</strong>
                            <?= contactEscape($viewedmem_rec['Fathername']) ?>
                        </li>

                        <li>
                            <strong>Mother Name:</strong>
                            <?= contactEscape($viewedmem_rec['Mothersname']) ?>
                        </li>

                        <li>
                            <strong>Email:</strong>
                            <?= contactEscape($viewedmem_rec['ConfirmEmail']) ?>
                        </li>

                        <li>
                            <strong>Mobile:</strong>
                            <?= contactEscape($viewedmem_rec['Mobile']) ?>
                        </li>

                        <li>
                            <strong>Alternative Mobile:</strong>
                            <?= contactEscape($viewedmem_rec['Mobile2']) ?>
                        </li>

                        <li>
                            <strong>Address:</strong>
                            <?= contactEscape($viewedmem_rec['Address']) ?>
                        </li>

                        <li>
                            <strong>City:</strong>
                            <?= contactEscape($viewedmem_rec['City']) ?>
                        </li>

                        <li>
                            <strong>State:</strong>
                            <?= contactEscape($viewedmem_rec['State']) ?>
                        </li>

                        <li>
                            <strong>Working Address:</strong>
                            <?= contactEscape($viewedmem_rec['work_address']) ?>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button"
            class="btn btn-primary"
            data-bs-dismiss="modal">
        Close
    </button>
</div>