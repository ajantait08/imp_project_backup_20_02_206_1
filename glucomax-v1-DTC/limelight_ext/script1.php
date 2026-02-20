<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/functions.php';
include $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';
redirectToHTTPS();
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
function stop_recurring($order_id){
	$fields = array(
				'username'=>urlencode(_username0),
				'password'=>urlencode(_password0),
				'method'=>urlencode("order_update_recurring"),
      			'order_id'=>urlencode($order_id),
				'status'=>'stop'
				);
	$url = "https://onlineregistration.limelightcrm.com/admin/membership.php";
	$fields_string = "";
	foreach($fields as $key=>$value) { $fields_string .= $key.'='.$value.'&'; }
	rtrim($fields_string,'&');
	$ch = curl_init();
	curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt ($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch,CURLOPT_URL,$url);
	curl_setopt($ch,CURLOPT_POST,count($fields));
	curl_setopt($ch,CURLOPT_POSTFIELDS,$fields_string);
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
	$result     = curl_exec($ch);
	parse_str($result, $result);
	return $result['response_code'];
}
if($_POST && isset($_POST['mystep']) && (intval($_POST['mystep'])===11 || intval($_POST['mystep'])===12)) {

	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	$step=intval($_POST['mystep']);
	if($_POST['nothanks'] != "1")
	{
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);
		header('location:'.constant('STEP'.$step.'_EXIT_YES_PAGE').'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.constant('STEP'.$step.'_EXIT_NO_PAGE').'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
}?>