<?php
include  '../config/config.php';
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/functions.php';

	if (empty($_SESSION['prospectId']))
	{
		$ip_address = getIP();
		$phone = parsePhoneField($_POST['fields_phone']);

		$url = "https://onlineregistration.limelightcrm.com/admin/transact.php";
		$fields = array(
						'username'=>urlencode(_username0),
						'password'=>urlencode(_password0),
						'method'=>urlencode("NewProspect"),
						'firstName'=>urlencode($_POST['fields_fname']),
						'lastName'=>urlencode($_POST['fields_lname']),
						'address1'=>urlencode($_POST['fields_address1']),
						'city'=>urlencode($_POST['fields_city']),
						'state'=>urlencode($_POST['fields_state']),
						'zip'=>urlencode($_POST['fields_zip']),
						'country'=>urlencode(COUNTRY),
						'phone'=>urlencode($phone),
						'email'=>urlencode($_POST['fields_email']),
						'campaignId'=>urlencode($_POST['campaign_id']),
						'ipAddress'=>urlencode($ip_address),
						'AFID'=>urlencode($_POST['AFID']),
						'SID'=>urlencode($_POST['SID']),
						'AFFID'=>urlencode($_POST['AFFID']),
						'C1'=>urlencode($_POST['C1']),
						'C2'=>urlencode($_POST['C2']),
						'C3'=>urlencode($_POST['C3'])
										 );
		$fields_string="";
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
		$makeoption = (string)$result;
	
	
		$response = explode("&",$makeoption);
		$response1 = explode("=",$response[1]);
		$prosperid = explode("=",$response[2]);
	
		if($response1[1] == "100")
		{
			$_SESSION['prospectId'] = $prosperid[1];
			exit;
		}
		else
		{
			$error_a = explode("=",$response[2]);
			$errorMessage = str_replace("+"," ",$error_a[1]);
			exit;
		}
	}
	else
	{
		exit;
	}
?>