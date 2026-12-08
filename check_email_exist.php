<?php require_once('sys_dbconnection.php');
/*
 * Live "email already registered?" check for signup.php (called on blur).
 * Returns only a short message (empty when the email is free); signup.php
 * puts it under the email field. It used to return a whole replacement
 * <input>, which wiped out the styled field and its validation.
 */
header('Content-Type: text/plain; charset=utf-8');
$email = trim((string)($_GET['q'] ?? ''));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit;
}
$stmt = $con->prepare("SELECT 1 FROM register WHERE ConfirmEmail = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo 'This email address is already registered. Please log in or use another email.';
}
