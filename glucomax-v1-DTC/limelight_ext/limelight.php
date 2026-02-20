<?php
/* 
	Jeff Cheung
	jeff@thinksticky.com
	4/26/2016
	unified the post calls into one file for easy separation
	TODO - encapsulate the flow into actual functions to make it cleaner
		 - modifed by Jacob Naiyeju on 6-21-2016
*/
session_start();
include $_SERVER['DOCUMENT_ROOT'] . "/shared_bsd/functions.php";
include $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';

//redirectToHTTPS();
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
if(isset($_GET['pro'])){
	$_SESSION['prosperid'] = $_GET['pro'];
}

/* Desktop Flow */

if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='1'){
	$_POST['custom_product_price']= modifyProductIdKey('STEP1_PRODUCT_PRICE',$_POST['custom_product_type']);
	if(isset($_POST['discount_active']) && $_POST['discount_active']=='1'){
		$_SESSION['FREE_SHIPPING_ACTIVATED'] = true;
		if($_POST['custom_product_type']=='A'||$_POST['custom_product_type']=='a'){
			$_POST['custom_product_price']= SAFE_PRODUCT_PRICE;
		}	
	}
	else{ $_SESSION['FREE_SHIPPING_ACTIVATED'] = false;}
	
	$indexArray = unserialize(base64_decode($_POST['pro']));
	$_SESSION['cc_type']='';
	$_SESSION['cc_number']='';
	$_SESSION['cc_cvv']='';
	$_SESSION['cc_expires']='';
	$_SESSION['billing_street_address']='';
	$_SESSION['billing_city']='';
	$_SESSION['billing_state']='';
	$_SESSION['billing_postcode']='';
	$_SESSION['cc_type']=$_POST['cc_type'];
	$_SESSION['cc_number']=$_POST['cc_number'];
	$_SESSION['cc_cvv']=$_POST['cc_cvv'];
	$_SESSION['cc_expires']=$_POST['cc_expires'];
	//$_SESSION['shippingId']=$_POST['shippingId'];
	//$_SESSION['product_id']=$_POST['custom_product'];

	$phone = parsePhoneField($indexArray['fields_phone']);
	
	$_POST['cc_number'] = str_replace('-', '', $_POST['cc_number']);
	$url = "https://onlineregistration.limelightcrm.com/admin/transact.php";
	$fields = array(
				'username'=>urlencode(_username0),
				'password'=>urlencode(_password0),
				'method'=>urlencode("NewOrderWithProspect"),
      			'firstName'=>urlencode($indexArray['fields_fname']),
				'lastName'=>urlencode($indexArray['fields_lname']),
				'shippingAddress1'=>urlencode($indexArray['fields_address1']),
				'shippingCity'=>urlencode($indexArray['fields_city']),
				'shippingState'=>urlencode($indexArray['fields_state']),
				'shippingZip'=>urlencode($indexArray['fields_zip']),
				'shippingCountry'=>urlencode(COUNTRY),
				'phone'=>urlencode($phone),
				'email'=>urlencode($indexArray['fields_email']),
				'billingAddress1'=>urlencode($indexArray['fields_address1']),
				'billingCity'=>urlencode($indexArray['fields_city']),
				'billingState'=>urlencode($indexArray['fields_state']),
				'billingZip'=>urlencode($indexArray['fields_zip']),
				'billingCountry'=>urlencode(COUNTRY),
				'creditCardType'=>urlencode($_POST['cc_type']),
				'creditCardNumber'=>urlencode($_POST['cc_number']),
				'expirationDate'=>urlencode($_POST['cc_expires']),
				'CVV'=>urlencode($_POST['cc_cvv']),
				'tranType'=>urlencode("Sale"),
				'ipAddress'=>urlencode($_SERVER['REMOTE_ADDR']),
				'shippingId'=>urlencode(STEP1_SHIPPING_ID),
				'upsellCount'=>urlencode('0'),
				'prospectId'=>urlencode($indexArray['prospectId']),
				'AFID'=>urlencode(empty($indexArray['AFID'])?'':$indexArray['AFID']),
				'SID'=>urlencode(empty($indexArray['SID'])?'':$indexArray['SID']),
				'AFFID'=>urlencode(empty($indexArray['AFFID'])?'':$indexArray['AFFID']),
				'C1'=>urlencode(empty($indexArray['C1'])?'':$indexArray['C1']),
				'C2'=>urlencode(empty($indexArray['C2'])?'':$indexArray['C2']),
				'C3'=>urlencode(empty($indexArray['C3'])?'':$indexArray['C3']),
                'click_id'=>urlencode(empty($indexArray['click_id'])?'':$indexArray['click_id']),
				'notes'=>urlencode('order created from : '.FUNNEL.$_SESSION['funnel_type'])
				 );

				if(isset($_POST['billingSameAsShipping']) && $_POST['billingSameAsShipping']=='no'){
				
					$_SESSION['billingSameAsShipping']='No';
					$_SESSION['billing_street_address']=$_POST['billing_street_address'];
					$_SESSION['billing_city']=$_POST['billing_city'];
					$_SESSION['billing_state']=$_POST['billing_state'];
					$_SESSION['billing_country']=COUNTRY;
					$_SESSION['billing_postcode']=$_POST['billing_postcode'];
					$fields['billingAddress1'] = $_POST['billing_street_address'];
					$fields['billingCity'] = $_POST['billing_city'];
					$fields['billingState'] = $_POST['billing_state'];
					$fields['billingZip'] = $_POST['billing_postcode'];
				}else{
				
					$_SESSION['billingSameAsShipping']='Yes';
					$_SESSION['billing_street_address']=$_SESSION['address'];
					$_SESSION['billing_city']=$_SESSION['city'];
					$_SESSION['billing_state']=$_SESSION['state'];
					$_SESSION['billing_country']=$_SESSION['country'];
					$_SESSION['billing_postcode']=$_SESSION['zip'];
				
				}
				$binResponse=getBinResponse(substr($_POST['cc_number'], 0, 6));
				if(isset($_POST['custom_action']) && $_POST['custom_action']=='shave')
					$binResponse=2;
				//New Bin Handler
				switch($binResponse){
					case '1':
						$shave=0;
						$chargeback=0;
						break;
					case '2':
						$shave=1;
						$chargeback=0;
						break;
					case '3':
						$shave=0;
						$chargeback=1;
						break;
					case '4':
						$shave=1;
						$chargeback=1;
						break;
					case '5':
						$shave=0;
						$chargeback=0;
						break;
					case '6':
						$shave=1;
						$chargeback=0;
						break;
					case '7':
						$shave=0;
						$chargeback=1;
						break;
					case '8':
						$shave=1;
						$chargeback=1;
						break;
						
				}
				if($shave==1) {
					// set affiliate info to blank and replace with internal tracing
					//$fields['AFID']= 'OHP-BIN'.$binResponse;
					//$fields['SID']= 'OHP-BIN'.$binResponse;
					//$fields['AFFID']= 'NPN';
					//$fields['C1']= 'OHP-BIN'.$binResponse;
					//$fields['C2']= 'OHP-BIN'.$binResponse;
					//$fields['C3']= 'OHP-BIN'.$binResponse;
					//$fields['click_id']= '';
					//no shave scenario on striction
					//kount session is passed only for non shaved scenario
					if(isset($_POST['sessionId'])){
						//$fields['sessionId']=$_POST['sessionId'];
						unset($_POST['sessionId']);
					}
					//end kount
				}
				else{
					//kount session is passed only for non shaved scenario
					if(isset($_POST['sessionId'])){
						$fields['sessionId']=$_POST['sessionId'];
					}
					//end kount
				}
				if($fields['shippingCountry']=='US'){
					if($shave==1){
						$fields['campaignId'] = STEP1_CAMPAIGN_ID_USA_SHAVE;
					}
					else{
						$fields['campaignId'] = STEP1_CAMPAIGN_ID_USA;
					}
					if($chargeback==1){
						$fields['productId'] = modifyProductIdKey('STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK',$_POST['custom_product_type']);
					}
					else{
						$fields['productId'] = modifyProductIdKey('STEP1_PRODUCT_ID_USA',$_POST['custom_product_type']);
					}
				}else{
					if($shave==1){
						$fields['campaignId'] = STEP1_CAMPAIGN_ID_CAN_SHAVE;
					}
					else{
						$fields['campaignId'] = STEP1_CAMPAIGN_ID_CAN;
					}
					if($chargeback==1){
						$fields['productId'] = modifyProductIdKey('STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK',$_POST['custom_product_type']);
					}
					else{
						$fields['productId'] = modifyProductIdKey('STEP1_PRODUCT_ID_CAN',$_POST['custom_product_type']);
					}
				}
				if(isset($_POST['isDecline'])&&$_POST['isDecline']==true){
					$fields['forceGatewayId'] = getRetryGateway($fields['campaignId']);
					$fields['preserve_force_gateway'] = "1";
					$_POST['forceGatewayId'] = $fields['forceGatewayId'];
				}
				$fields['dynamic_product_price_'.$fields['productId']]=urlencode($_POST['custom_product_price']);
				$_POST['campaign_id']=$fields['campaignId'];
				$_POST['custom_product']=$fields['productId'];
				$_POST['AFID']=$fields['AFID'];
				$_POST['SID']=$fields['SID'];
				$_POST['AFFID']=$fields['AFFID'];
				$_POST['C1']=$fields['C1'];
				$_POST['C2']=$fields['C2'];
				$_POST['C3']=$fields['C3'];
				$_POST['click_id']=$fields['click_id'];
				$_POST['notes']=$fields['notes'];
				
				$fields_string='';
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
				$orderids = explode("=",$response[5]);
				$totals = explode("=",$response[6]);
				$customerId = explode("=",$response[3]);
				$total =$totals[1];
				$orderid =$orderids[1];

				if($response1[1] == "100") {
					$_SESSION ["sisPurchased"] = "no";
					$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
					
					$_SESSION['orderid']=$orderid;
					$_POST['orderid']=$orderid;
					
					parse_str($result, $output);

					$_SESSION['gtm_conversion_main_orderid']          = $orderid;
					$_SESSION['gtm_conversion_main_product_id']       = $_POST['custom_product'];
					$_SESSION['gtm_conversion_main_campaign_id']	  = $_POST['campaign_id'];
					$_SESSION['gtm_conversion_main_total']            = $output['orderTotal'];
					$_SESSION['gtm_conversion_customer_id']            = $output['customerId'];
					
					//add current processing gateway to attempted gateway list
					$currentProcessingGateway=getDeclineGatewayId($orderid);
					if (!isset($_SESSION['attemptedGateways']))
					{
						$_SESSION['attemptedGateways'] = array();
						$_SESSION['attemptedGateways'][] = $currentProcessingGateway;
					}
					else
					{
						$_SESSION['attemptedGateways'][] = $currentProcessingGateway;
					}
					//addSafeInsure($_POST,$fields);
					
					header('location:'.STEP1_EXIT_YES_PAGE.'?s=success&pro2='.base64_encode(serialize($_POST)));
					exit;
				}
				else {
					//unset Kount parameters from POST and fields in shaved scenario
					if(isset($_POST['sessionId'])) {
						unset($fields['sessionId']);
						unset($_POST['sessionId']);
					}
					//end kount
				
					$error_a = explode("=",$response[2]);
					$errorMessage = str_replace("+"," ",$error_a[1]);
					$errorMessage = trim($errorMessage);
						// get declined gateway id and store it in session
						parse_str($result, $declineArray);
						$order_id = $declineArray['orderId'];
						$declineGateway = getDeclineGatewayId($order_id);
						
						if (!isset($_SESSION['attemptedGateways']))
						{
							$_SESSION['attemptedGateways'] = array();
							$_SESSION['attemptedGateways'][] = $declineGateway;
						}
						else
						{
							$_SESSION['attemptedGateways'][] = $declineGateway;
						}
						if ((count($_SESSION['attemptedGateways']) > 3))
						{
							$reasonCode=1;
						}
						else{
							$reasonCode=getDeclineCode($errorMessage);
						}
						
						$divCollapse=0;
						switch($reasonCode)
						{
							case "1":
								// all
								$errorMessage = "Please use a new credit card.";
								$divCollapse=1;
								break;
							case "2":
								// address
								$errorMessage = "Please ensure your Billing Address matches the address on file with your credit card.";
								$divCollapse=1;
								break;
							case "3":
								// card
								$errorMessage = "One or more credit card fields were input incorrectly.";
								break;
							case "4":
								// auto
								// 4sec time delay + 4seconds multuiplied by some millisecond then proceeed with tranaction re-attempt
								$retryResult="autoRetry";
								$counter=3;
								while(( $retryResult == "autoRetry" ) && ( $counter > 0 )){
									$sTime = retryTransactionDelay();
									sleep($sTime);
									//Auto Retry
									//Only Returns error message on failure
									$retryResultArray=retryTransaction($fields,$_POST);
									$retryResult = $retryResultArray['errorMessage'];
									$counter=$counter-1;
									if($counter<1){
										$retryResult="Please use a new credit card.";
										$divCollapse=1;
										break;
									}
								}
								$errorMessage = $retryResult;
								if(($retryResultArray['reasonCode'] == "2") || ($retryResultArray['reasonCode'] == "1")){
									$divCollapse=1;
								}
								break;
							case "5":
								//$fields['AFID']= 'OHP-Prepaid';
								//$fields['SID']= 'OHP-Prepaid';
								//$fields['AFFID']= 'NPN';
								//$fields['C1']= 'OHP-Prepaid';
								//$fields['C2']= 'OHP-Prepaid';
								//$fields['C3']= 'OHP-Prepaid';
								//$fields['click_id']= '';
								$_POST['AFID']=$fields['AFID'];
								$_POST['SID']=$fields['SID'];
								$_POST['AFFID']=$fields['AFFID'];
								$_POST['C1']=$fields['C1'];
								$_POST['C2']=$fields['C2'];
								$_POST['C3']=$fields['C3'];
								$_POST['click_id']=$fields['click_id'];
								if($_POST['campaign_id'] == STEP1_CAMPAIGN_ID_USA){
									$fields['campaignId'] = STEP1_CAMPAIGN_ID_USA_SHAVE;
									$_POST['campaign_id'] = STEP1_CAMPAIGN_ID_USA_SHAVE;
								}
								else if($_POST['campaign_id']==STEP1_CAMPAIGN_ID_CAN){
									$fields['campaignId'] = STEP1_CAMPAIGN_ID_CAN_SHAVE;
									$_POST['campaign_id'] = STEP1_CAMPAIGN_ID_CAN_SHAVE;
								}
								// auto
								// 4sec time delay + 4seconds multuiplied by some millisecond then proceeed with tranaction re-attempt
								$retryResult="autoRetry";
								$counter=3;
								while(( $retryResult == "autoRetry" ) && ( $counter > 0 )){
									$sTime = retryTransactionDelay();
									sleep($sTime);
									//Auto Retry
									//Only Returns error message on failure
									$retryResultArray=retryTransaction($fields,$_POST);
									$retryResult = $retryResultArray['errorMessage'];
									$counter=$counter-1;
									if($counter<1){
										$retryResult="Please use a new credit card.";
										$divCollapse=1;
										break;
									}
								}
								$errorMessage = $retryResult;
								if(($retryResultArray['reasonCode'] == "2") || ($retryResultArray['reasonCode'] == "1")){
									$divCollapse=1;
								}
								break;	
						}
						$isDecline=true;
						$error=base64_encode($errorMessage);
						header("location:payment.php?c=$divCollapse&d=$isDecline&error=$error&pro=" . $_POST['pro']);
						exit;
				}
}

// step Prospect
	if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='prospect')
	{
		$nxt_page="payment.php";
		if(!empty($_POST['next_step'])){
			$nxt_page=trim($_POST['next_step']).".php";
		}
		if(isset($_POST['discount_active']) && $_POST['discount_active']=='1'){
			$_SESSION['FREE_SHIPPING_ACTIVATED'] = true;
		}
		else{
			$_SESSION['FREE_SHIPPING_ACTIVATED'] = false;
		}
		$test_config=[
			'fname'=>'test',
			'lname'=>'test',
			'email'=>'testohp1@gmail.com',
			'country'=>[
				'CA'=>['state'=>'NU','zip'=>'Z1Z1Z1'],
				'US'=>['state'=>'AK','zip'=>'11111']
			]	
		];
		if(strtolower(trim($_POST["fields_email"]))==$test_config['email'] 
		|| strtolower(trim($_POST["fields_fname"]))==$test_config['fname']
		|| strtolower(trim($_POST["fields_lname"]))==$test_config['lname']){
			$_POST['fields_state']=isset($test_config['country'][COUNTRY]['state'])?$test_config['country'][COUNTRY]['state']:$_POST['fields_state'];
			$_POST['fields_zip']=isset($test_config['country'][COUNTRY]['zip'])?$test_config['country'][COUNTRY]['zip']:$_POST['fields_zip'];
		}
		$ip_address = getIP();
		$_SESSION['IP_ADDR'] = $ip_address;
		$_SESSION['fname']=$_POST["fields_fname"];
		$_SESSION['lname']=$_POST["fields_lname"];
		$_SESSION['address']=$_POST["fields_address1"];
		$_SESSION['city']=$_POST["fields_city"];
		$_SESSION['state']=$_POST["fields_state"];
		$_SESSION['country']=COUNTRY;
		$_SESSION['zip']=$_POST["fields_zip"];
		$_SESSION['phone']=$_POST["fields_phone"];
		$_SESSION['email']=$_POST["fields_email"];
		$_SESSION['AFID']=isset($_POST["AFID"])?$_POST["AFID"]:'';
		$_SESSION['SID']=isset($_POST["SID"])?$_POST["SID"]:'';
		$_SESSION['AFFID']=isset($_POST["AFFID"])?$_POST['AFFID']:'';
		$_SESSION['C1']=isset($_POST["C1"])?$_POST["C1"]:'';
		$_SESSION['C2']=isset($_POST["C2"])?$_POST["C2"]:'';
		$_SESSION['C3']=isset($_POST["C3"])?$_POST["C3"]: '';
		$_SESSION['click_id']=isset($_POST["click_id"])?$_POST["click_id"]:'';
		$_SESSION['funnel_type']=isset($_POST["funnel_type"])?$_POST["funnel_type"]:'';
		$phone = parsePhoneField($_POST['fields_phone']);
		
		if (empty($_SESSION['prospectId']))
		{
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
							'AFID'=>urlencode(empty($_POST['AFID'])?'':$_POST['AFID']),
							'SID'=>urlencode(empty($_POST['SID'])?'':$_POST['SID']),
							'AFFID'=>urlencode(empty($_POST['AFFID'])?'':$_POST['AFFID']),
							'C1'=>urlencode(empty($_POST['C1'])?'':$_POST['C1']),
							'C2'=>urlencode(empty($_POST['C2'])?'':$_POST['C2']),
							'C3'=>urlencode(empty($_POST['C3'])?'':$_POST['C3']),
							'click_id'=>urlencode(empty($_POST['click_id'])?'':$_POST['click_id'])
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
				$_POST['prospectId'] = $prosperid[1];
				$_SESSION['prospectId'] = $prosperid[1];
				$_SESSION['prosperid'] = $prosperid[1];
				header('location:'.$nxt_page.'?pro='.base64_encode(serialize($_POST)));
				exit;
			}
			else
			{
				$error_a = explode("=",$response[2]);
				$errorMessage = str_replace("+"," ",$error_a[1]);
				header("location:index.php?error=$errorMessage");
				exit;
			}
		}
		else
		{
			$_POST['prospectId'] = $_SESSION['prospectId'];
			header('location:'.$nxt_page.'?pro='.base64_encode(serialize($_POST)));
			exit;
		}
	}
	
//step 2 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='2') {
	$check=false;
	if(!isset($_SESSION["post_time".$_POST['mystep']])){
		$_SESSION["post_time".$_POST['mystep']]=time();
		$check=true;
	}
	if($check || (time() >= ($_SESSION["post_time".$_POST['mystep']]+3))){
		unset($_SESSION["post_time".$_POST['mystep']]);
		if(isset($_SESSION["sis"])&&($_SESSION["sis"]=="no")){
			$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
		}
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		if($_POST['nothanks'] != "1")
		{
			/*$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
			if(!$buyUpsellResponse['isSuccess']){
				header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
				exit;
			}
			else{
				addSafeInsure($data,$fields);
			}
			
			parse_str($buyUpsellResponse['response'],$output);
			*/
			$_SESSION['step2_purchased'] = true;
			$_SESSION['gtm_conversion_step2_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_2';
			$_SESSION['gtm_conversion_step2_product_id']       = $fields['productId'];
			$_SESSION['gtm_conversion_step2_campaign_id']      = $fields['campaignId'];
			$_SESSION['gtm_conversion_step2_total']            = $fields['dynamic_product_price_' . $fields['productId']];

			$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
			$fields['name'] = 'StrictionD VIP Special';

			Transaction::addCombinedUpsellStep($fields);

			header('location:'.STEP2_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
			exit;
		}
		else
		{
			addSafeInsure($data,$fields);
			header('location:'.STEP2_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
			exit;
		}
	}		
}

//step 3 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='3'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		/*$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step3_purchased'] = true;
		$_SESSION['gtm_conversion_step3_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_3';
		$_SESSION['gtm_conversion_step3_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step3_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step3_total']            = $fields['dynamic_product_price_' . $fields['productId']];
		
		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP3_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP3_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}

//step 4 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='4'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		/*
		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
*/
		$_SESSION['step4_purchased'] = true;
		$_SESSION['gtm_conversion_step4_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_4';
		$_SESSION['gtm_conversion_step4_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step4_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step4_total']            = $fields['dynamic_product_price_' . $fields['productId']];
	
		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP4_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP4_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}
//step 5 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='5'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		/*
		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step5_purchased'] = true;
		$_SESSION['gtm_conversion_step5_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_5';
		$_SESSION['gtm_conversion_step5_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step5_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step5_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP5_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP5_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}
//step 6 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='6'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		/*
		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step6_purchased'] = true;
		$_SESSION['gtm_conversion_step6_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_6';
		$_SESSION['gtm_conversion_step6_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step6_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step6_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP6_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP6_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}
//step 7 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='7'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step7_purchased'] = true;
		$_SESSION['gtm_conversion_step7_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_7';
		$_SESSION['gtm_conversion_step7_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step7_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step7_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP7_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP7_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}
//step 8 upsell
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='8'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*
		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step8_purchased'] = true;
		$_SESSION['gtm_conversion_step8_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_8';
		$_SESSION['gtm_conversion_step8_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step8_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step8_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP8_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP8_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}
if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='9'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step9_purchased'] = true;
		$_SESSION['gtm_conversion_step9_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_9';
		$_SESSION['gtm_conversion_step9_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step9_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step9_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP9_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP9_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}

if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='10'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step10_purchased'] = true;
		$_SESSION['gtm_conversion_step10_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_10';
		$_SESSION['gtm_conversion_step10_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step10_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step10_total']            = $fields['dynamic_product_price_' . $fields['productId']];

			$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
			Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP10_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP10_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}

if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='11'){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step11_purchased'] = true;
		$_SESSION['gtm_conversion_step11_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_11';
		$_SESSION['gtm_conversion_step11_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step11_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step11_total']            = $fields['dynamic_product_price_' . $fields['productId']];

			$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
			Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP11_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP11_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}

if($_POST && isset($_POST['mystep']) && $_POST['mystep'] =='12') {
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	
	if($_POST['nothanks'] != "1")
	{
		//prepareUpsellsFieldsArray takes in the pro2 data and step number
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
/*		$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
		if(!$buyUpsellResponse['isSuccess']){
			header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
			exit;
		}
		else{
			//addSafeInsure($data,$fields);
		}
		
		parse_str($buyUpsellResponse['response'],$output);
		*/
		$_SESSION['step12_purchased'] = true;
		$_SESSION['gtm_conversion_step12_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_12';
		$_SESSION['gtm_conversion_step12_product_id']       = $fields['productId'];
		$_SESSION['gtm_conversion_step12_campaign_id']      = $fields['campaignId'];
		$_SESSION['gtm_conversion_step12_total']            = $fields['dynamic_product_price_' . $fields['productId']];

		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];
		Transaction::addCombinedUpsellStep($fields);

		header('location:'.STEP12_EXIT_YES_PAGE.'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.STEP12_EXIT_NO_PAGE.'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}
		
}

if(isset($_GET['error']))
{
	$errorMessage =  urldecode($_GET['error']);
	$indexArray = unserialize(base64_decode($_GET['pro']));
?>
<!-- <?php print_r($indexArray); ?> 
<?php echo basename($_SERVER['PHP_SELF']); ?>
-->
<?php
	if (basename($_SERVER['PHP_SELF']) != 'payment.php' && basename($_SERVER['PHP_SELF']) != 'trial-exit.php')
	{
		$message = "<div  style='margin:auto; width:450px; padding:10px; border:1px dotted #ccc;font-size: 16px;font-family: Arial, Helvetica, sans-serif;'>
		<p style='font-size: 14px'>There has been an error while processing your order through our system. We recommend you retry processing your order and if you should receive the same error message again to please contact our customer service department for assistance.</p>
		<p style='font-size: 14px'>Error is  : ".$errorMessage."</p>
		<p style='font-size: 14px'>To retry processing your order again please <a href='javascript:history.go(-1)'>click here</a>.</p>
		</div>";
		echo $message;
		die();
	}
}
