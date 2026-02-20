<?php
include  '../config/config.php';
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/functions.php';

if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='activate_discount'){
	$_SESSION['FREE_SHIPPING_ACTIVATED'] = true;
	exit;
}	
?>