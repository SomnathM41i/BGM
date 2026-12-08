<?php // Horoscope features removed for Bagwan Humsafar (Dec 2026): send visitors on
if (isset($_GET['id']) && $_GET['id'] !== '') { header('Location: contact?id=' . urlencode($_GET['id'])); exit; }
header('Location: index_dashboard'); exit; ?>
<?php /*include('dbconnectadmin.php');*/
require_once('sys_dbconnection.php');
$id=$_GET['id'];
mysqli_query($con,"update register set horoscope='' where MatriID='$id'");
header('location:horoscope.php'); ?>