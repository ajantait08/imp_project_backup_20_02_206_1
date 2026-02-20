<?php
include  '../config/config.php';
include '../m1_ext/script1.php';
if(isset($_GET['pro'])) {
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s'] == 'success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}

function getTimestamp()
{
        $t = microtime(true);
        $micro = sprintf("%06d",($t - floor($t)) * 1000000);
        return date("YmdHis") . $micro;
}

$timestamp = getTimestamp();


$debug_info = var_export($_SESSION, true);
$index_debug = var_export($indexArray, true);
$payment_debug = var_export($paymentArray, true);

if (isset($_SESSION['iframe']) && ($_SESSION['iframe']==1||$_SESSION['iframe']=="1")){
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA_IFRAME;
	else $hoccode=STEP1_POSTBACK_HASH_CAN_IFRAME;
}
elseif (isset($_SESSION['iframe']) && ($_SESSION['iframe']==0||$_SESSION['iframe']=="0")){
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA;
	else $hoccode=STEP1_POSTBACK_HASH_CAN;
}
else{
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA;
	else $hoccode=STEP1_POSTBACK_HASH_CAN;
}


file_put_contents($_SERVER['DOCUMENT_ROOT'] . "/debug-log.txt", $timestamp . "\t" . $debug_info . "\t" . $index_debug . "\t" . $payment_debug . "\t" . hasofferPostback(array('step1_campaignId' => $_SESSION['gtm_conversion_main_campaign_id'], 'hoccode' => $hoccode, 'transaction_id' => (isset($indexArray['click_id']))?$indexArray['click_id']:"", 'adv_sub' => $_SESSION['gtm_conversion_main_orderid'], 'amount' => $_SESSION['gtm_conversion_main_total'])), FILE_APPEND);
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>StrictionD</title>
<meta name="viewport" content="width=640, user-scalable=0">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<style> 
	/* CSS Document */
	body {
		top: 0;
		bottom: 0;
		left: 0;
		right: 0;
		margin: auto;
		padding: 0;
		background: #fff;
		font-family: 'Open Sans', sans-serif;
		font-weight: 400;
	}

	div,
	ul,
	h1,
	h2,
	h3,
	h4,
	h5,
	li,
	p,
	img,
	form,
	input,
	textarea {
		margin: 0;
		padding: 0;
	}

	table,
	tr,
	td {
		border: 0;
	}

	a {
		outline: none;
		color: inherit;
		text-decoration: none;
	}

	a:hover {
		outline: none;
		text-decoration: none;
	}

	img {
		border: none;
		max-width: 100%;
	}

	li {
		list-style: none;
	}

	* {
		box-sizing: border-box;
	}

	.clearall {
		clear: both;
		font-size: 1px;
		line-height: 1px;
		height: 1px;
	}

	#container {
		width: 640px;
		margin: 0 auto;
	}

	/*============Upsell Page===============*/
	.up-bg {
		float: left;
		width: 100%;
		text-align: center;
		height: auto;
		background: #fff;
		padding-bottom: 5px;
	}

	.up-top-hdr {
		float: left;
		width: 100%;
		height: 38px;
		background: #ea0000;
		font-size: 18px;
		line-height: 18px;
		color: #fff;
		border-bottom: 4px dashed #fff;
		padding: 8px;
		position: relative;
	}

	.upBox {
		float: left;
		width: 100%;
		background: #fff;
		padding: 0 0 0 0;
		padding: 0 0 25px 0;
		margin-top: 0px;
	}

	.upWdt {
		float: left;
		width: 100%;
		text-align: center;
		padding: 12px 0 6px;display: flex;
	    justify-content: center;
	}

	.up-logo {
		display: inline-block;
		vertical-align: middle;    margin-right: 8px;
	}

	.up-hd {
		background: #ff0000;
		float: left;
		width: 100%;
		height: 50px;
		text-align: center;
		padding: 11px 0;
	}

	.up-hd p {
		font-size: 27px;
		line-height: 30px;
		color: #fff;
		font-weight: 700;
		text-transform: uppercase;
	}
	.up-hd-big p{
		font-size: 20px;
	}

	.up-txt1 {
		display: inline-block;
		font-size: 24px;
		line-height: 32px;
		color: #000000;
		margin: 12px 0 5px;
		padding: 0 65px;
	}

	.upProdBox {
		float: left;
		width: 100%;
		background: #fff;
		border-radius: 10px;
	}

	.up-prd-lft {
		float: left;
		width: 96%;
		background: #27702d;
		border-radius: 10px;
		position: relative;
		text-align: center;
		padding-top: 27px;
		margin: 20px 2% 0 2%;
		overflow: hidden;
	}

	.ups-prd {
		display: inline-block;
		vertical-align: middle;
	}

	.up-seal {
		position: absolute;
		top: 31px;
		right: 84px;
	}

	.prd-lftBox {
		float: left;
		width: 100%;
		background: #16561b;
		text-align: left;
		padding: 15px 10px;
		margin-top: 13px;
	}

	.uplft-t1 {
		font-size: 24px;
		line-height: 27px;
		color: #fff;
	}

	.uplft-t2 {
		font-size: 24px;
		color: #fff;
		font-weight: 600;
		margin-top: 10px;
	}

	.quto-img {
		float: left;
		margin: -30px 0 4px 0;
	}

	.up-prd-rgt {
		float: left;
		width: 96%;
		margin: 20px 2% 0 2%;
		text-align: center;
	}

	.prd-rgr-t1 {
		font-size: 33px;
		line-height: 40px;
		color: #27702d;
		height: 80px;
		font-weight: 700;
	}

	.prd-rgr-t1 span {
		text-decoration: underline;
	}

	.up-price-box {
		background: #e8f6e9;
		border: 2px dashed #ff0000;
		border-radius: 8px;
		margin: 0px auto 0 auto;
		padding: 15px 0;
	}

	.up-price-box-hd {
		font-size: 30px;
		line-height: 38px;
		text-align: center;
		color: #000000;
	}

	.up-price-box-hd span {
		font-weight: 700;
		color: #27702d;
	}

	ul.up1-prc-list {
		margin: 25px 0 15px;
		text-align: center;
		display: inline-block;
	}

	ul.up1-prc-list li {
		background: url(images/up-line-1.png) right 8px no-repeat;
		width: 210px;
		display: inline-block;
		float: left;
		margin: 0 0 0 0;
		padding: 0 0 0 0;
		position: relative;
	}

	ul.up1-prc-list li:nth-child(2) {
		background: none;
	}

	.up1-prc-list-p1 {
		font-size: 23px;
		line-height: 32px;
		text-align: center;
		color: #000000;
		margin: 0 0 0 0;
		padding: 0 0 5px 13px;
	}

	.up1-prc-list-p2,
	.up1-prc-list-p3 {
		font-size: 57px;
		line-height: 43px;
		text-align: center;
		color: #000000;
		font-weight: 700;
		margin: -4px 0 0 0;
		padding: 0 0 0 0;
		position: relative;
	}

	.up1-prc-list-p3 {
		color: #27702d;
	}

	.up1-prc-list-p2 sup,
	.up1-prc-list-p3 sup {
		font-weight: 400;
		font-size: 25px;
		margin-left: -5px;
	}

	.up1-prc-list-p2 span,
	.up1-prc-list-p3 span {
		font-weight: 400;
		font-size: 16px;
		line-height: 19px;
		position: absolute;
		top: 35px;
		right: 28px;
		border-top: 1px solid #000;
		width: 44px;
	}

	.up1-prc-list-p3 span {
		right: 24px;
		border-top: 1px solid #27702d;
		font-size: 20px;
	}

	.red-cut {
		position: absolute;
		top: 34px;
		left: 26px;
	}

	.up-btn {
		display: block;
		margin: 15px auto 0 auto;
	}

	a.no-thank {
		display: block;
		font-size: 20px;
		line-height: 20px;
		text-align: center;
		color: #8a8a8a;
		margin: 0 auto 0 auto;
		text-decoration: underline;
		padding: 18px 0 0 0;
		font-weight: bold;
	}

	a.no-thank-k {
		display: block;
		font-size: 20px;
		line-height: 20px;
		text-align: center;
		color: #8a8a8a;
		margin: 0 auto 0 auto;
		text-decoration: underline;
		padding: 18px 0 0 0;
		font-weight: bold;
	}

	a.no-thank img {
		display: inline-block;
		vertical-align: middle;
		margin: -3px 8px 0 0;
	}

	/*============Upsell 3 Page===============*/
	.up-txt1 span {
		font-size: 15px;
	}

	.up-txt3 {
		padding: 0 12px;
	}

	.up3-prd {
		float: left;
		margin: 0 0 0 30px;
	}

	.up5-prd {
		margin-left: 65px;
	}

	.up3-seal {
		position: absolute;
		left: 128px;
		top: 13px;
	}

	.up3-rgt {
		margin-top: 10px;
	}

	.up3-t1 {
		font-size: 34px;
		line-height: 40px;
		color: #000;
		font-weight: 700;
		margin-top: 5px;
		height: 84px;
	}

	.up3-t1 span {
		font-size: 33px;
		color: #27702d;
	}

	.up3-t2 {
		font-size: 30px;
		line-height: 40px;
		color: #4e76b0;
		font-weight: 500;
		font-style: italic;
		height: 79px;
		margin-top: 6px;
	}

	ul.up3-list {
		float: right;
		width: 60%;
		text-align: left;
		margin-top: 0px;
	}

	ul.up3-list li {
		background: url(images/up3-tike.png) no-repeat left 7px;
		float: left;
		width: 100%;
		font-size: 28px;
		color: #fff;
		font-weight: 600;
		padding-left: 40px;
		margin-top: 6px;
	}

	.up-prcBox {
		display: inline-block;
		margin: 20px 0 0;
	}

	.prcDv {
		display: inline-block;
		vertical-align: middle;
		text-align: center;
		position: relative;
		padding-right: 20px;
		margin-right: 10px;
	}

	.prc-txt {
		font-size: 19px;
		line-height: 19px;
		color: #fff;
		margin-bottom: 5px;
	}

	.rtl-prc {
		display: inline-block;
		vertical-align: middle;
		position: relative;
		color: #fff;
	}

	.ofr-prc {
		color: #fff;
	}

	.float-prc1 {
		font-size: 60px;
		line-height: 44px;
		font-weight: bold;
		display: inline-block;
		vertical-align: middle;
	}

	.float-prc1 sup {
		font-size: 58%;
	}

	.float-prc2 {
		font-size: 36px;
		line-height: 25px;
		display: inline-block;
		vertical-align: middle;
		margin: 13px 0 0 2px;
		font-weight: bold;
		text-align: center;
	}

	.float-prc2 span {
		border-top: 1px solid #fff;
		display: inline-block;
		vertical-align: middle;
		font-weight: normal;
		font-size: 18px;
		line-height: 20px;
		margin-left: 0px;
	}

	.up-redcut {
		width: 100%;
		position: absolute;
		left: 7px;
		top: 7px;
	}

	.pack-box {
		float: left;
		width: 100%;
		margin-top: 3px;
	}

	.pack-row {
		float: left;
		width: 100%;
		height: 53px;
		padding: 8px 8px;
		border: 1px solid #000;
		margin-top: 7px;
	}

	.pack-row p {
		float: left;
		width: 100%;
		font-size: 18px;
		line-height: 35px;
		color: #010101;
		text-align: left;
		font-weight: 600;
		padding-left: 25px;
		position: relative;
	}

	.pack-row p .chkbox {
		position: absolute;
		opacity: 0;
	}

	.pack-row p .chkbox+span {
		position: absolute;
		top: 7px;
		left: 0;
		width: 20px;
		height: 20px;
		background: #fff;
		border: 1px solid #000;
		border-radius: 50%;
	}

	.pack-row p .chkbox:checked+span:after {
		content: "";
		position: absolute;
		top: 3.4px;
		left: 3.4px;
		width: 8px;
		height: 8px;
		background: #000;
		border: 2px solid #000;
		border-radius: 50%;
	}

	.pack-row p .save {
		float: right;
		font-size: 20px;
		line-height: 30px;
		color: #fff;
		text-align: center;
		background: #27702d;
		position: relative;
		height: 35px;
		padding: 0 20px;
		font-weight: 700;
		text-transform: uppercase;
	}

	.pack-row p .save:before,
	.pack-row p .save:after {
		content: '';
		position: absolute;
		top: 0;
		border-top: 17px solid #27702d;
		border-bottom: 18px solid #27702d;
	}

	.pack-row p .save:before {
		border-left: 12px solid #fff;
		left: 0;
	}

	.pack-row p .save:after {
		border-right: 12px solid #fff;
		right: 0;
	}

	/*----------------
	   FOOTER
	----------------*/
	footer {
		float: left;
		width: 100%;
		text-align: center;
		border-top: 1px solid #d8d8d8;
		padding: 30px 0;
	}

	.ftr-height {
		height: 65px;
	}

	.ftr-txt {
		font-size: 14px;
		line-height: 24px;
		text-align: center;
		color: #000;
	}

	.ftr-txt span {
		float: left;
		width: 100%;
		margin-top: 15px;
	}

	.ftr-txt a,
	.ftr-txt a:hover {
		color: #000;
		text-decoration: none;
		padding: 0 5px;
		text-transform: uppercase;
	}

	/*-------------pulse-------------------*/
	.pulse {
		animation-name: pulse;
		-webkit-animation-name: pulse;
		animation-duration: 1.5s;
		-webkit-animation-duration: 1.5s;
		animation-iteration-count: infinite;
		-webkit-animation-iteration-count: infinite;
	}

	@keyframes pulse {
		0% {
			transform: scale(0.9);
		}

		50% {
			transform: scale(1);
		}

		100% {
			transform: scale(0.9);
		}
	}

	@-webkit-keyframes pulse {
		0% {
			-webkit-transform: scale(0.95);
		}

		50% {
			-webkit-transform: scale(1);
		}

		100% {
			-webkit-transform: scale(0.95);
		}
	}

	.loading-bg {
		position: fixed;
		left: 0;
		top: 0;
		bottom: 0;
		right: 0;
		background: rgba(0, 0, 0, 0.8);
		height: 100%;
		z-index: 999;
	}

	.loading-bar {
		width: 400px;
		height: 75px;
		position: fixed;
		top: 50%;
		left: 50%;
		padding: 0 10px;
		margin: -100px 0 0 -210px;
		background: rgba(255, 255, 255, 1);
		border-radius: 5px;
		text-align: center;
	}

	.vdosec {
		border: 2px solid #000;
		float: left;
		width: 96%;
		margin: 15px 2%;
	}
</style>
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css"/>
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet"/>
<iframe src="https://www.abjdoi4kjd.com/?nid=2134&advid=18&transaction_id=<?php echo $indexArray['C1']; ?>" scrolling="no" frameborder="0" width="1" height="1"></iframe>
<?php
if(!isset($_SESSION['gtm_conversion_main_tracked'])){
	$_SESSION['gtm_conversion_main_tracked'] = 0;
}
$_SESSION['step11_purchased'] = false;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php

if(!isset($_SESSION['PAGE_VARIABLES_SET_S'])){
	$_SESSION['PAGE_VARIABLES_SET_S'] = 11;
}

if($_SESSION['PAGE_VARIABLES_SET_S'] == 11){
	if(STEP11_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP11_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET_S'] = 12;
}
?>
<!--tracked information in gtm-->
<?php if(isset($_SESSION['gtm_conversion_main_orderid']) && isset($_SESSION['gtm_conversion_main_total']) && ($_SESSION['gtm_conversion_main_tracked'] == 0)): ?>
	 	<script type="text/javascript">
			      dataLayer=[{
			    	  'transactionId': '<?php echo $_SESSION['gtm_conversion_main_orderid']; ?>',
			    	   'transactionTotal': '<?php if($_SESSION ["sisPurchased"] == "yes" && $_SESSION['gtm_conversion_safe_tracked']==false){echo $_SESSION['gtm_conversion_main_total']+ $_SESSION['gtm_conversion_safe_total'];}else{echo $_SESSION['gtm_conversion_main_total'];} ?>',
			    	   'transactionProducts': [{
			    	                'name': '<?php echo STEP1_PRODUCT_NAME ; ?>',
			    	                'sku': '<?php echo $_SESSION['gtm_conversion_main_product_id']; ?>',
			    	                'category': '<?php echo STEP1_PRODUCT_NAME ; ?>',
			    	                'price': '<?php echo $_SESSION['gtm_conversion_main_total']; ?>',
			    	                'quantity': '1'
			    	       }
			    	   <?php
		    	       if($_SESSION ["sisPurchased"] == "yes" && $_SESSION['gtm_conversion_safe_tracked']==false){
		    	       ?>,{
			    	                'name': '<?php echo SAFE_PRODUCT_NAME ; ?>',
			    	                'sku': '<?php echo $_SESSION['gtm_conversion_safe_product_id']; ?>',
			    	                'category': '<?php echo SAFE_PRODUCT_NAME ; ?>',
			    	                'price': '<?php echo $_SESSION['gtm_conversion_safe_total']; ?>',
			    	                'quantity': '1'
			    	       	   }
		    	       <?php }?>
		    	       ],
			    	   'transactionCampaign': '<?php echo $_SESSION['gtm_conversion_main_campaign_id']; ?>',
					   'funnel': '<?php echo FUNNEL ; ?>',
			    	   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
			    	   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
			    	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP11_PRODUCT_NAME) ; ?>',
			    	   'previousAction': 'Purchased',
			    	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
			      }];
			  </script>
			  <?php $_SESSION['gtm_conversion_main_tracked'] = 1; ?>
			  <?php elseif ($_SESSION['gtm_conversion_main_tracked'] == 0 ) : ?>
				<script>
				 dataLayer=[{
				   'funnel': '<?php echo FUNNEL ; ?>',
				   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
				   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
				   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP11_PRODUCT_NAME) ; ?>',
				   'previousAction': 'Declined',
				   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
				 }];
				</script>
			<?php $_SESSION['gtm_conversion_main_tracked'] = 1; ?>
<!-- end tracked information in gtm-->
 <?php endif; ?>
 <?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP11_PRODUCT_NAME;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<style type="text/css">
	img.clbrt-logo {
    float: right;
    width: 100px;
    padding: 0 8px;
}
</style>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<!-- Postback Link to communicate back to hasoffers -->
<?php
if(!isset($_SESSION['postback_conversion_main_tracked'])){
	$_SESSION['postback_conversion_main_tracked'] = 0;
}
if(!empty($_SESSION['gtm_conversion_main_orderid']) && (!empty($_SESSION['gtm_conversion_main_total']))){
	if($_SESSION['postback_conversion_main_tracked'] == 0){
			if (isset($indexArray['iframe']) && ($indexArray['iframe']==1||$indexArray['iframe']=="1")){
				if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA_IFRAME;
				else $hoccode=STEP1_POSTBACK_HASH_CAN_IFRAME;
			}
			elseif (isset($indexArray['iframe']) && ($indexArray['iframe']==0||$indexArray['iframe']=="0")){
				if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA;
				else $hoccode=STEP1_POSTBACK_HASH_CAN;
			}
			else{
				if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA;
				else $hoccode=STEP1_POSTBACK_HASH_CAN;
			}

			$tv_campaign = $_SESSION['gtm_conversion_main_campaign_id'];
			$tv_transactionId =(isset($_SESSION['click_id']))?$_SESSION['click_id']:"";
			$tv_advSub = $_SESSION['gtm_conversion_main_orderid'];
			$tv_amount = $_SESSION['gtm_conversion_main_total'];

			//transaction_id was point to click_id initially
			//step1_campaignId and hoccode must be set in the $trackingVariables
			$trackingVariables=array(
					'step1_campaignId'=>$tv_campaign,
					'hoccode'=>$hoccode,
					'transaction_id'=>$tv_transactionId,
					'adv_sub'=>$tv_advSub,
					'amount'=>$tv_amount
			);
/*			echo '<!-- ';
			print_r($trackingVariables);
			print_r($paymentArray);
			echo 'testing';
			print_r($indexArray);
			echo ' -->';*/
			echo hasofferPostback($trackingVariables);
		$_SESSION['postback_conversion_main_tracked'] = 1;
	}

}
?>
<div id="container">
	<div class="up-bg">
    	<div class="up-top-hdr">SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!</div>
    	<div class="upBox">
        	<div class="upWdt"> 
                <img src="images/up-logo.png" class="up-logo">
                <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
            </div>
            <!-- <div class="up-hd"><p>WAIT! NEW VIP CUSTOMER ONE-TIME SPECIAL!</p></div> -->
            <div class="up-hd up-hd-big"><p>IMPORTANT: PLEASE CLICK AND WATCH THE VIDEO BELOW</p></div>
			<div class="vdosec">
				<script src="SD-Upsell VSL-70%off-no-price-version mobile" async></script><script src="https://fast.wistia.com/assets/external/E-v1.js" async></script><div class="wistia_responsive_padding" style="padding:56.25% 0 0 0;position:relative;"><div class="wistia_responsive_wrapper" style="height:100%;left:0;position:absolute;top:0;width:100%;"><div class="wistia_embed wistia_async_tdbblcduvr videoFoam=true" style="height:100%;position:relative;width:100%"><div class="wistia_swatch" style="height:100%;left:0;opacity:0;overflow:hidden;position:absolute;top:0;transition:opacity 200ms;width:100%;"><img src="https://fast.wistia.com/embed/medias/tdbblcduvr/swatch" style="filter:blur(5px);height:100%;object-fit:contain;width:100%;" alt="" aria-hidden="true" onload="this.parentNode.style.opacity=1;" /></div></div></div></div>
			</div>
            <p class="up-txt1">TODAY ONLY!.... Get 6 More Bottles at <strong>$20.79 each</strong>. Our lowest price ever.</p>
            <p class="prd-rgr-t1">Lock in Even Greater Savings Add 6 Bottles At <span>Lowest Price Ever</span></p>
            <div class="upProdBox">
                <div class="up-prd-lft">
                    <img src="images/up1-prd.png" class="ups-prd">
                    <!-- <img src="images/seal2.png" class="up-seal"> -->
                    <img src="images/seal.png" class="up-seal">
                    <div class="prd-lftBox">
                        <img src="images/quto-img.png" class="quto-img">
                        <div class="clearall"></div>
                    	<p class="uplft-t1">I have tried several Natural Remedies for blood sugar. Striction D is the only one that has worked for me.</p>
                        <p class="uplft-t2">- Sandra J.,Pasadena, TX</p>
                    </div>   
                </div>
                <div class="up-prd-rgt">
                    <div class="up-price-box">
                     <p class="up-price-box-hd">Claim Your <span>70% Off</span> 6 Month Supply<br>Just Pay One-Time Discount</p>
                     <ul class="up1-prc-list">
                        <li><p class="up1-prc-list-p1">Retail Price:</p>
                            <p class="up1-prc-list-p2">$69 <sup>.95</sup></p>
                             <img src="images/red-cut.png" class="red-cut">
                         </li> 
                         <li><p class="up1-prc-list-p1">Offer Price:</p>
                            <p class="up1-prc-list-p3">$20 <sup>.79</sup> <span>each</span></p>
                         </li>   
                     </ul>
                     <p class="clearall"></p>
                     <a id="addToCart" href="javascript:void(0);"><img src="images/up-btn2.png" class="up-btn pulse"></a>
                  </div>
              	</div>
            </div>
           	<div class="clearall"></div>	
            <a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> No thanks, I’m not interested</a>
			<!-- <a href="javascript:void(0);" class="no-thank">Skip to Order Summary Page Now</a> -->
        </div>
	</div>
    <footer>
		<div class="ftr-height">
    		<div class="ftr-txt">
				<a href="/shared/terms-conditions.php" class="fancybox">Terms & Conditions</a> | <a href="/shared/privacy-policy.php" class="fancybox">Privacy Policy</a> | <a href="/shared/customer-service.php" class="fancybox">Contact Us</a><br /><span>Copyright &copy; <script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> - Healthy Habits</span>
    		</div>
		</div>
	</footer>
</div>

<form name='opt_in_form' id='opt_in_form' action='<?php echo $_SERVER['PHP_SELF']; ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" name="s1ord" id="s1ord" value="<?php if(isset($_SESSION['gtm_conversion_main_orderid']))echo $_SESSION['gtm_conversion_main_orderid'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="11" />
</form>

<?php include './inc/bottom.php';?>

<script type="text/javascript">
    function loading() {
        // add the overlay with loading image to the page
        showLoadingPopup();
        document.opt_in_form.submit();
    }

    function subparam() {
		document.getElementById('nothanks').value = '1';
		$j(".no-thank").on("click", function(){});

		setTimeout(function() {
			$j(".no-thank").on("click", function(e) {
				e.preventDefault();
				subparam();
			});
		}, 3000);

		document.opt_in_form.submit();
	}

	$j(document).ready(function() {
        $j(".no-thank").on("click",function(e) {
            e.preventDefault();
            subparam();
        });

        $j("#addToCart").on("click",function(e) {
            e.preventDefault();
            loading();
		});
		
		var cboxOptions = {
			width: '95%',
			height: '95%',
			maxWidth: '960px',
			maxHeight: '960px',
		}
		
		$j('a.fancybox').click(function(e){
			e.preventDefault();
			var url=$j(this).attr('href');
			$j.colorbox({
				width: cboxOptions.width,
				height: cboxOptions.height,
				maxWidth: cboxOptions.maxWidth,
				maxHeight: cboxOptions.maxHeight,
				href:url
				});
			return false;
		});
	});
</script>

</body>
</html>
