<?php
include  './config/config.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';
if(isset($_GET['pro'])){
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}

// print_r($indexArray);
?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="robots" content="noindex,nofollow,noarchive" />
	<title>Gluco Maxum</title>
	<link rel="shortcut icon" href="images/favicon.ico?" type="image/png" />
	<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
	<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css" />
	<link rel="stylesheet" type="text/css" href="css/style.css" />
	<!--Mobile Redirect Script-->
	<script type="text/javascript" src="js/mobileRedirect.js"></script>
	<script>RedirectSmartphone("./m/index.php");</script>
