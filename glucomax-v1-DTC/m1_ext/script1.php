<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/shared/functions.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';
//include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/m1.php';

//redirectToHTTPS();

function setConfig() {
    /* return array(
        'partner' => 'D8914AAB',
        'idFunnel' => 2,
        'domain' => 'https://ohp.highcrestpublishing.com',
        'apiKey' => 'Arwm3vhjwWCP4SMX',
        'apiToken' => 'Vm0xMFUwNVZOWEZhUlRWc1lteHdjRlJZY0dGaWF6VllWMjVTVkZwNk1Eaz0=',
        'apiEndpoint' => 'https://iq.highcrestpublishing.com/api/checkout/',
        'sk' => 'Nq5LhNy8fppwWLrCAxjQ93und64FkrMy'
    ); */
	return array(
        'partner' => 'D8914AAB',
        'idFunnel' => 99,
        'domain' => 'https://ohp.digimag99.com',
        'apiKey' => 'XORTRcj7Lh',
        'apiToken' => 'VjBVNVUxWkdTbXBoYW1STllVRT0=',
        'apiEndpoint' => 'https://iq.highcrestpublishing.com/api/checkout/',
        'sk' => 'Nq5LhNy8fppwWLrCAxjQ93und64FkrMy'
    );
}

function detectIp() {
    // IP
    if (!empty(getenv('HTTP_CLIENT_IP'))){
        $ipaddress = getenv('HTTP_CLIENT_IP');
    } else if(!empty(getenv('HTTP_X_FORWARDED_FOR'))){
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    } else if(!empty(getenv('HTTP_X_FORWARDED'))){
        $ipaddress = getenv('HTTP_X_FORWARDED');
    } else if(!empty(getenv('HTTP_FORWARDED_FOR'))){
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    } else if(!empty(getenv('HTTP_FORWARDED'))){
        $ipaddress = getenv('HTTP_FORWARDED');
    } else if(!empty(getenv('REMOTE_ADDR'))){
        $ipaddress = getenv('REMOTE_ADDR');
    } else {
        $ipaddress = 'UNKNOWN';
    }

    if(strpos($ipaddress, ',')){
        $ips = explode(',', $ipaddress);
        $ipaddress = reset($ips);
    }

    return $ipaddress;
}

function prepareCart($config){
    
    // These default values are set by EMV
    $cart = new stdClass();
    $cart->funnel = new stdClass();
    // Funnel ID for this offer
    $cart->funnel->id = $config['idFunnel'];
    // Funnel domain for this offer
    $cart->funnel->domain = $config['domain'];
    $cart->funnel->step = 1;
    $cart->funnel->path = '';
    $cart->funnel->pageType = "upsellPage1";
    $cart->person = new stdClass();
    $cart->person->sid = session_id(); // Server session id
    $cart->person->ipv6 = detectIp();
    $cart->person->address = new stdClass();
    $cart->person->address->billing = new stdClass();
    $cart->person->address->shipping = new stdClass();
    $cart->person->payment = new stdClass();
    $cart->person->payment->creditcard = new stdClass();
    $cart->tracking = new stdClass();
    $cart->tracking->pageUrl = $_SERVER['REQUEST_URI'];
    $cart->tracking->userAgent = $_SERVER['USER_AGENT'];
    $cart->tracking->referrerUrl = $_SERVER['HTTP_REFERER'];
    $cart->affiliate = new stdClass();
    $cart->affiliate->affiliate = $config['partner'];
    $cart->affiliate->click = '';
    $cart->credentials = new stdClass();
    $cart->credentials->key = $config['apiKey'];
    $cart->credentials->token = $config['apiToken'];
    return $cart;
}

function transmitCart($cart, $config){
    try {
        
        $endpoint = $config['apiEndpoint'];
        
        // Initiae curl
        $ch = curl_init( $endpoint );

        // Setup request to send json via POST.
        $payload = json_encode( $cart );
        curl_setopt( $ch, CURLOPT_POSTFIELDS, json_encode( $cart ) );

        // Add Headers
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        
        // Do we want a response back?
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        
        // Capture the result
        $result = curl_exec($ch);

        // Close/Destroy curl
        curl_close($ch);
        
        return $result;
        
    } catch (Exception $e) {
        
    }
}

function encryptData($config, $data) {
    $sk = $config['sk'];

    if (is_array($data)) {
        foreach ($data as $key => $value) {
            if(function_exists('openssl_encrypt')) {
                $data[$key] = openssl_encrypt($value, "AES-128-ECB", md5($sk));
            }
        }
    } else {
        if(function_exists('openssl_encrypt')) {
            $data = openssl_encrypt($data, "AES-128-ECB", md5($sk));
        }
    }
    return $data;
}

function sendHighCrestPublishing($fields, $price)
{
	$config = setConfig();
	$cart = prepareCart($config);

	// Customer email.
	$cart->person->email = urldecode($fields['email']);

	// Customer Billing Address
	$cart->person->address->billing->zip = urldecode($fields['billingZip']);
	$cart->person->address->billing->city = urldecode($fields['billingCity']);
	$cart->person->address->billing->state = urldecode($fields['billingState']);
	$cart->person->address->billing->country = 'US';
	$cart->person->address->billing->address1 = urldecode($fields['billingAddress1']);
	$cart->person->address->billing->lastName = urldecode($fields['lastName']);
	$cart->person->address->billing->firstName = urldecode($fields['firstName']);

	// Customer Shipping Address
	$cart->person->address->shipping->zip = urldecode($fields['shippingZip']);
	$cart->person->address->shipping->city = urldecode($fields['shippingState']);
	$cart->person->address->shipping->phone = urldecode($fields['phone']);
	$cart->person->address->shipping->state = urldecode($fields['shippingState']);
	$cart->person->address->shipping->country = 'US';
	$cart->person->address->shipping->address1 = urldecode($fields['shippingAddress1']);
	$cart->person->address->shipping->lastName = urldecode($fields['lastName']);
	$cart->person->address->shipping->firstName = urldecode($fields['firstName']);

	// Customer Payment Information (encryption is required)
	$cart->person->payment->creditcard->code = encryptData($config, $fields['CVV']);
	$cart->person->payment->creditcard->type = $fields['creditCardType'];
	$cart->person->payment->creditcard->year = '20' . substr($fields['expirationDate'], -2);
	$cart->person->payment->creditcard->month = substr($fields['expirationDate'], 0, 2);
	$cart->person->payment->creditcard->number = encryptData($config, $fields['creditCardNumber']);

	// Attached Affiliate
	$cart->affiliate->affiliateSub1 = urldecode($fields['SID']);
	$cart->affiliate->affiliateSub2 = urldecode($fields['C1']);
	$cart->affiliate->affiliateSub3 = urldecode($fields['C2']);

	// Item provided by system
	$cart->items = (object) array(array("id" => 1355, "qty" => "1"));

	//print_r(json_encode($cart));
	// Submit the cart
	$result = transmitCart($cart, $config);

	// Receive and decode the result
	if(!is_null($result)){
		$result = json_decode($result);
	}
	$orderDate = date('F d, Y');

	// Check if we have the expected result
	//print_r(json_encode($cart));
	//print_r($result);
	$_SESSION['ebook_request'] = $cart;
	$_SESSION['ebook_result'] = $result;
	if(isset($result->cart) AND isset($result->cart->idCart)){
		// Order id was returned by the CRM
/*		$cartCheckoutStatus = 'Success!';
		$cardTitle = 'Order Number';
		$cardContent = $result->cart->crmOrderId;*/
		$_SESSION['ebook_orderid'] = $result->cart->crmOrderId;
		return true;
	} else {
		// Something unexpected happened.
/*		$errors = (array) $result->errors;
		$cartCheckoutStatus = 'Failed!';
		$cardTitle = 'Please review errors:';
		$cardContent = implode($errors,',');*/
		return false;
	}
}


function konnektive_post($fields, $price)
{
	$mapping_array = [
		'firstName' => ['firstName', 'shipFirstName'],
		'lastName' => ['lastName', 'shipLastName'],
		'billingAddress1' => 'address1',
		'billingCity' => 'city',
		'billingState' => 'state',
		'billingZip' => 'postalCode',
		'billingCountry' => 'country',
		'email' => 'emailAddress',
		'phone' => 'phoneNumber',
		'shippingAddress1' => 'shipAddress1',
		'shippingCity' => 'shipCity',
		'shippingZip' => 'shipPostalCode',
		'shippingState' => 'shipState',
		'shippingCountry' => 'shipCountry',
		'creditCardNumber' => 'cardNumber',
		'CVV' => 'cardSecurityCode',
		'ipAddress' => 'ipAddress'
	];
	foreach($fields as $key => $value)
	{
		foreach ($mapping_array as $field_name => $map_name)
		{
			if ($field_name == $key)
			{
				if (is_array($map_name))
				{
					foreach($map_name as $map_fields)
					{
						$konnektive_data[$map_fields] = urldecode($value);
					}
				}
				else
				{
					$konnektive_data[$map_name] = urldecode($value);
				}
			}
		}
	}
	$konnektive_data['phoneNumber'] = str_replace(" ", "", str_replace("-", "", str_replace(")", "", str_replace("(", "", $konnektive_data['phoneNumber']))));
	$konnektive_data['paySource'] = 'CREDITCARD';
	$konnektive_data['cardMonth'] = substr($fields['expirationDate'], 0, 2);
	$konnektive_data['cardYear'] = '20' . substr($fields['expirationDate'], -2);
	$konnektive_data['loginId'] = 'Optimal-API';
	$konnektive_data['password'] = 't@p&SbCcUC7q';
	$konnektive_data['affId'] = 'D8914AAB';
	$konnektive_data['campaignId'] = 265;
	$konnektive_data['product1_id'] = 3105;
	$konnektive_data['product1_price'] = $price;
	$konnektive_data['sourceValue1'] = 'OptimalHeal';
	$url = 'https://api.konnektive.com/order/import/';
	$result = m1::sendAPIRequest($url, $konnektive_data);
	$_SESSION['ebook_request'] = $konnektive_data;
	$_SESSION['ebook_result'] = $result;
	if ($result->result == 'SUCCESS')
	{
		$_SESSION['ebook_orderid'] = $result->message->orderId;
		return true;
	}
	else
	{
		return false;
	}
}


if($_POST && isset($_POST['mystep'])){
	
	$_SESSION["sis"] = isset($_POST["sis"]) && $_POST["sis"] == "on" ? "yes" : "no";
	$step=intval($_POST['mystep']);
	if($_POST['nothanks'] != "1")
	{
		$fields = prepareUpsellsFieldsArray($_POST['pro2'],$_POST['mystep']);
		$data = unserialize(base64_decode($_POST['pro2']));
		$fields['mainOrderId'] = $_SESSION['gtm_conversion_main_orderid'];

		// probably should refactor this to read the product name, and make the price dynamic to the step
		if ($_POST['mystep'] == '13')
		{
			$fields['name'] = 'ebook';
			$success = sendHighCrestPublishing($fields, STEP13_PRODUCT_PRICE);
			if ($success)
			{
				$_SESSION['step'.$step.'_purchased'] = true;
				$_SESSION['gtm_conversion_step'.$step.'_orderid']          = $_SESSION['ebook_orderid'];
				$_SESSION['gtm_conversion_step'.$step.'_product_id']       = STEP13_PRODUCT_ID_USA;
				$_SESSION['gtm_conversion_step'.$step.'_campaign_id']      = 265;
				$_SESSION['gtm_conversion_step'.$step.'_total']            = STEP13_PRODUCT_PRICE;
				$_SESSION['gtm_conversion_step'.$step.'_tracked']            = 0;
			}
			else
			{
				$_SESSION['step'.$step.'_purchased'] = false;
				$_SESSION['gtm_conversion_step'.$step.'_tracked']            = 0;
			}
		}
		else
		{
			$fields['name'] = 'StrictionD VIP Special';
			M1Transaction::addCombinedUpsellStep($fields, true);
			/*$buyUpsellResponse = buyUpsell($data,$fields,$_POST['mystep']);
			if(!$buyUpsellResponse['isSuccess']){
				header('location:thankyou.php?s=success&pro2='.base64_encode(serialize($_POST)));
				exit;
			}
			else{
				$step1_orderid = !empty($_SESSION['gtm_conversion_main_orderid'])?$_SESSION['gtm_conversion_main_orderid']:$_POST('s1ord');
				stop_recurring($step1_orderid);
			}
			
			parse_str($buyUpsellResponse['response'],$output);
			*/
			$_SESSION['step'.$step.'_purchased'] = true;
			$_SESSION['gtm_conversion_step'.$step.'_orderid']          = $_SESSION['gtm_conversion_main_orderid'] . '_' . $step;
			$_SESSION['gtm_conversion_step'.$step.'_product_id']       = $fields['productId'];
			$_SESSION['gtm_conversion_step'.$step.'_campaign_id']      = $fields['campaignId'];
			$_SESSION['gtm_conversion_step'.$step.'_total']            = $fields['dynamic_product_price_' . $fields['productId']];
		}
		
		header('location:'.constant('STEP'.$step.'_EXIT_YES_PAGE').'?s=success&pro2=' . $_POST['pro2']);
		exit;
	}
	else
	{
		header('location:'.constant('STEP'.$step.'_EXIT_NO_PAGE').'?s=nothanks&pro2=' . $_POST['pro2']);
		exit;
	}	
}
?>