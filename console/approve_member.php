<?php
	require_once('../sys_dbconnection.php');
	$matriID = mysqli_real_escape_string($con, $_GET['ID'] ?? '');

	$check = mysqli_query($con, "SELECT Status FROM register WHERE MatriID='$matriID' LIMIT 1");
	$row = $check ? mysqli_fetch_array($check) : null;

	if (!$row) {
		header("Location: member_approval");
	} elseif (in_array($row['Status'], ['Banned', 'InActive'])) {
		header("Location: member_approval?msg=banned");
	} else {
		mysqli_query($con,"UPDATE register SET auto_approve='1' where MatriID='$matriID'");
		header("Location: profile_view?msg=success&flag=24&ID=".urlencode($_GET['ID'] ?? ''));
	}
	exit;
?>
