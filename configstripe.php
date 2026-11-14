<?php  require('stripe-php-master/init.php');
$Publishablekey ="pk_test_51LzfdZSBpzxlQ8VHc5nXQUkSRuDyMtXjYycqReTzNhfjcHH1vCforzYrk47lEcwQkVrae48y1C5znxflJtgo7Gg400VHifUEgW";

$Secretkey="sk_test_51LzfdZSBpzxlQ8VHcYxCpV5Cxp6BvvzySinMjibAbFq6ls8mWaPxaREww88kagelw8509BTJAa7MPzqwuyPWbcdH00U2b5WqAp";
\Stripe\Stripe::setApiKey($Secretkey);

?>