<?php

function plan_get_limits(mysqli $con, $matriId)
{
    $limits = [
        'memtype'         => 'Free',
        'expiry'          => '',
        'contacts_total'  => 0,
        'contacts_left'   => 0,
        'interest_limit'  => 0,
        'message_limit'   => 0,
    ];

    $matriId = trim((string) $matriId);
    if ($matriId === '') {
        return $limits;
    }

    $stmt = $con->prepare(
        "SELECT r.memtype, r.MemshipExpiryDate, r.Noofcontacts,
                mp.plannoofcontacts, mp.interest_limit, mp.message_limit
         FROM register r
         LEFT JOIN membershipplan mp ON mp.plandisplayname = r.memtype
         WHERE r.MatriID = ? LIMIT 1"
    );
    $stmt->bind_param('s', $matriId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->free_result();

    if (!$row) {
        return $limits;
    }

    $limits['memtype']        = $row['memtype'] ?: 'Free';
    $limits['expiry']         = (string) $row['MemshipExpiryDate'];
    $limits['contacts_left']  = (int) $row['Noofcontacts'];
    $limits['contacts_total'] = (int) ($row['plannoofcontacts'] ?? 0);
    $limits['interest_limit'] = (int) ($row['interest_limit'] ?? 0);
    $limits['message_limit']  = (int) ($row['message_limit'] ?? 0);

    if ($limits['contacts_total'] > 0 && $limits['contacts_left'] > $limits['contacts_total']) {
        $limits['contacts_total'] = $limits['contacts_left'];
    }

    return $limits;
}

function plan_count_interests(mysqli $con, $matriId)
{
    $matriId = trim((string) $matriId);
    if ($matriId === '') {
        return 0;
    }
    $stmt = $con->prepare("SELECT COUNT(*) AS c FROM expressinterest WHERE eisender = ? AND banstatus != '1'");
    $stmt->bind_param('s', $matriId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->free_result();
    return (int) ($row['c'] ?? 0);
}

function plan_count_messages(mysqli $con, $matriId)
{
    $matriId = trim((string) $matriId);
    if ($matriId === '') {
        return 0;
    }
    $stmt = $con->prepare("SELECT COUNT(*) AS c FROM receivemessage WHERE FromID = ?");
    $stmt->bind_param('s', $matriId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->free_result();
    return (int) ($row['c'] ?? 0);
}

function plan_reached($limit, $used)
{
    $limit = (int) $limit;
    if ($limit <= 0) {
        return false;
    }
    return (int) $used >= $limit;
}
