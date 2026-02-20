<?php
include  '../config/config.php';
include $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';
if(isset($_GET['pro'])) {
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<!-- <meta name="viewport" content="width=640, maximum-scale=1.0, user-scalable=no"> -->
<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
<title>Striction D</title>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<link rel="stylesheet" type="text/css" href="../css/colorbox/colorbox.css" />
