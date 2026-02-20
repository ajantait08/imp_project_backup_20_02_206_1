<?php
include  '../config/config.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';
if(isset($_GET['pro'])){
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if($_GET['s']=='success')
{
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
?>
<?php 

include $_SERVER['DOCUMENT_ROOT'] . '/autoload.php';
if (isset($_SESSION['upsell_products']))
{
	$upsell = $_SESSION['upsell_products'];
}
else
{
	$result = M1Transaction::processChargesUpsell($_SESSION['gtm_conversion_main_orderid']);
	$upsell = $result;

	$_SESSION['upsell_products'] = $upsell;
}
$product_ids = array();
if(empty($_SESSION['products'])){
	$_SESSION['products']=[];
}
foreach($_SESSION['products'] as $product)
{
	$product_ids[] = $product['id'];
}
$sticky_products = getM1Products($product_ids);
for($product_index =0; $product_index < count($_SESSION['products']); $product_index++)
{
	for($index =0; $index < count($sticky_products->data->offers); $index++)
	{
		if ($_SESSION['products'][$product_index]['id'] == $sticky_products->data->offers[$index]->id)
		{
			$_SESSION['products'][$product_index]['name'] = $sticky_products->data->offers[$index]->offer_name;
		}
	}

}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=640, maximum-scale=1.0, user-scalable=no">
<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
<title>Gluco Maxum</title>
<link rel="stylesheet" href="css/master-style.css" />
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css" />
<!-- CSS to process -->
	<link rel="stylesheet" type="text/css" href="css/main.css" />
	<link rel="stylesheet" type="text/css" href="css/order.css" />
	<link rel="shortcut icon" href="images/favicon.ico" type="image/png">
	
	<style>
		.container {
			width:100%;
			display:initial;
		}
		.content {
			margin-top: 3px;
		}
		#header {
			float: none;
			width: 100%;
			height: auto;
		}
		#logo {
			width:100%;
			float:none;
			height:auto;
		}
		#logoImg {
			display: block;
			max-width: 100%;
			height: auto;
			margin:0 auto;
		}
		#top-rgt {
			font-family: 'proxima_novabold';
			width: initial;
			color: #4d4d4d;
			float: none;
			margin-bottom: initial;
			text-transform: uppercase;
			background: none;
			line-height: initial;
			padding-right: initial;
			height: auto;
			margin: 0 auto;
			width: 320px;
			text-align: center;
		}
		.thank-msg {
			max-width:991px;
			margin-bottom: 30px;
		}
		#infooter {
			width:100%;
			display: initial;
		}
		#footer-menu {
			float: none;
			width: 100%;
		}
		.ftrlinks>a {
			display:block;
			width: 320px;
			margin: 0 auto;
			text-align: center;
		}
		#footer_logo {
			float: none;
			margin: 0 auto;
			width: 320px;
			height: auto;
			margin-bottom: 20px;
			text-align: center;
		}
	</style>
<!--  ------------------------------------------------------------------------------------GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->
<?php
	$mystep=13;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
	$_SESSION['PAGE_VARIABLES_SET'] = $mystep+1;
}
if($_SESSION['PAGE_VARIABLES_SET'] == $mystep+1){
	if("Thankyou" == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']="Thankyou";
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 14;
}
?>
<!--tracked information in gtm-->
<?php if(isset($_SESSION['gtm_conversion_step'.$mystep.'_orderid']) && isset($_SESSION['gtm_conversion_step'.$mystep.'_total']) && ($_SESSION['gtm_conversion_step'.$mystep.'_tracked'] == 0 )): ?>
	<!-- Ecommerce Tracking -->
	  <script type="text/javascript">
		  dataLayer=[{
			  'transactionId': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_orderid']; ?>',
			   'transactionTotal': '<?php if($_SESSION ["sisPurchased"] == "yes" && $_SESSION['gtm_conversion_safe_tracked']==false){echo $_SESSION['gtm_conversion_step'.$mystep.'_total']+ $_SESSION['gtm_conversion_safe_total'];}else{echo $_SESSION['gtm_conversion_step'.$mystep.'_total'];} ?>',
			   'transactionProducts': [{
							'name': '<?php echo constant('STEP'.$mystep.'_PRODUCT_NAME') ; ?>',
							'sku': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_product_id']; ?>',
							'category': '<?php echo STEP1_PRODUCT_NAME ; ?>',
							'price': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_total']; ?>',
							'quantity': '1'
				   }],
			   'transactionCampaign': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_campaign_id']; ?>',
			   'funnel': '<?php echo FUNNEL ; ?>',
			   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
			   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
			   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO']."Thankyou") ; ?>',
			   'previousAction': 'Purchased',
			   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
		  }];
	  </script>
	  <?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
	<?php elseif ($_SESSION['gtm_conversion_step'.$mystep.'_tracked'] == 0 ) : ?>
	<script>
	 dataLayer=[{
	   'funnel': '<?php echo FUNNEL ; ?>',
	   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
	   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO']."Thankyou") ; ?>',
	   'previousAction': 'Declined',
	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
	 }];
	</script>
	<?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
		<!-- END: Ecommerce Tracking -->
<?php endif; ?>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO']."Thankyou";		
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared/gtm.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared/analytics.php'; ?>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared/gtm_noscript.php'; ?>
<?php 
if(!isset($_SESSION['postback_conversion_step'.$mystep.'_tracked'])){
	$_SESSION['postback_conversion_step'.$mystep.'_tracked'] = 0;
}
if(!empty($_SESSION['gtm_conversion_step'.$mystep.'_orderid']) && (!empty($_SESSION['gtm_conversion_step'.$mystep.'_total']))){
	if($_SESSION['postback_conversion_step'.$mystep.'_tracked'] == 0){
			if (isset($indexArray['iframe']) && ($indexArray['iframe']==1||$indexArray['iframe']=="1")){
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA_IFRAME');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN_IFRAME');
			}
			elseif (isset($indexArray['iframe']) && ($indexArray['iframe']==0||$indexArray['iframe']=="0")){
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN');
			}
			else{
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN');
			}
			
			$tv_campaign =(isset($paymentArray['campaign_id']))?$paymentArray['campaign_id']:"";
			$tv_transactionId =(isset($_SESSION['click_id']))?$_SESSION['click_id']:"";
			$tv_advSub = $_SESSION['gtm_conversion_step'.$mystep.'_orderid'];
			$tv_amount = $_SESSION['gtm_conversion_step'.$mystep.'_total'];
			
			//transaction_id was point to click_id initially
			//step1_campaignId and hoccode must be set in the $trackingVariables
			$trackingVariables=array(
					'step1_campaignId'=>$tv_campaign,
					'hoccode'=>$hoccode,
					'transaction_id'=>$tv_transactionId,
					'adv_sub'=>$tv_advSub,
					'amount'=>$tv_amount
			);
			echo hasofferPostback($trackingVariables);
		$_SESSION['postback_conversion_step'.$mystep.'_tracked'] = 1;
	}
}
?>
<!-- End Postback Link to communicate back to hasoffers -->
<!--  ------------------------------------------------------------------------------------END: GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->

	<div id="top-content1">
		<div class="container">
			<div id="header">
				<div id="logo"><a href="/"><img id="logoImg" src="images/logo.png" /></a></div>
				<div id="top-rgt">Call Us Toll Free&nbsp;&nbsp; <span>844-248-3710</span></div>
			</div>
			<div class="clearall"></div>

			<div class="content">
				<div style="padding-top:50px;">

					<div class="content-inner" align="center">

						<div class="thank-heading"><br><br>Thank You! </div>
						<div class="thank-msg"><div style="max-width: 500px;">
							<script src="https://fast.wistia.com/embed/medias/cjzvb9begw.jsonp" async></script><script src="https://fast.wistia.com/assets/external/E-v1.js" async></script><div class="wistia_responsive_padding" style="padding:56.25% 0 0 0;position:relative;"><div class="wistia_responsive_wrapper" style="height:100%;left:0;position:absolute;top:0;width:100%;"><div class="wistia_embed wistia_async_cjzvb9begw seo=false videoFoam=true" style="height:100%;width:100%">&nbsp;</div></div></div>
						</div>
						

<br>
<br>
<div class="error">
		<p>Your order details are at the bottom </p>
	<p>of this page. Please scroll down.</p>

</div>
	<div style="text-align: center; border: 3px solid red; width: 95%;padding-bottom: 30px; box-shadow: 3px 3px 6px #726f6f;">
		<a href="https://ohp-oxt.s3.amazonaws.com/Type-II-Diabetes-Prevention-Ebook.pdf">
			<img src="images/diabtes-book.png" style="display: block;margin: 0 auto;">
		</a>
		<p>Free Bonus (a $19.95 value)</p>
		<a href="https://ohp-oxt.s3.amazonaws.com/Type-II-Diabetes-Prevention-Ebook.pdf" class="bookdownload-link">
		Click here to download now
	</a>
	</div>
	<br>
<br>
	Note: Your order has been received and is currently being processed.  It will be shipped within 48 hours; <strong>Please allow 3 to 5 business days to reach you.  You will receive email confirmation as well.</strong>

<br>
<br>
<p style="color:red;font-size:22px;"><strong>Be sure to check your JUNK/SPAM folder for your Order Confirmation.</strong></p>
<br><br>
	Order Number: <?php echo $_SESSION['gtm_conversion_main_orderid']; ?>

<div style="width:80%;">
<div class="summary-row">
	<div class="summary-col gray left">Product</div>
	<div class="summary-col gray right">Price</div>
</div>
<?php 
$total = $_SESSION['products'][0]['price'];
$first_total = $total;
?>
<div class="summary-row">
	<div class="summary-col left"><strong><?php echo $_SESSION['products'][0]['name']; ?></strong></div>
	<div class="summary-col right">$<?php echo $_SESSION['products'][0]['price']; ?></div>
</div>

<div class="summary-row">
	<div class="summary-col gray left"><strong>Order Total</strong></div>
	<div class="summary-col gray right">$<strong><?php echo number_format($total, 2); ?></strong></div>
</div>


<?php	

if (count($_SESSION['products']) > 1 && isset($upsell) && $upsell->success)
{
?>
</div>
<p>&nbsp;</p>
<p>&nbsp;</p>
	Order Number: <?php echo $upsell->data->transaction->order->id; ?>
<div style="width:80%;">
<div class="summary-row">
	<div class="summary-col gray left">Product</div>
	<div class="summary-col gray right">Price</div>
</div>

<?php 
$total = 0;
$product_count = 0;
foreach($_SESSION['products'] as $product)
{
	$product_count++;
	if ($product_count > 1)
	{
		$total = $total + $product['price'];

?>
<div class="summary-row">
	<div class="summary-col left"><strong><?php echo $product['name']; ?></strong></div>
	<div class="summary-col right">$<?php echo $product['price']; ?></div>
</div>
<?php
	}
}
?>
<div class="summary-row">
	<div class="summary-col gray left"><strong>Order Total</strong></div>
	<div class="summary-col gray right">$<strong><?php echo number_format($total, 2); ?></strong></div>
</div>

<?php
}

if (isset($_SESSION['ebook_orderid']))
{
	$total = $total + STEP13_PRODUCT_PRICE;
?>
<p>&nbsp;</p>
<p>&nbsp;</p>
	Order Number: <?php echo $_SESSION['ebook_orderid'] ?>

<div class="summary-row">
	<div class="summary-col left"><strong>CBD Times Digital Magazine</strong></div>
	<div class="summary-col right">$<?php echo STEP13_PRODUCT_PRICE; ?></div>
</div>
<div class="summary-row">
	<div class="summary-col gray left"><strong>Order Total</strong></div>
	<div class="summary-col gray right">$<?php echo STEP13_PRODUCT_PRICE; ?></strong></div>
</div>

<?php
}
?>
<div class="summary-row">
	<div class="summary-col gray left"><strong>Grand Total</strong></div>
	<div class="summary-col gray right">$<strong><?php echo number_format(count($_SESSION['products']) > 1 && isset($upsell) && $upsell->success ? $total + $first_total : $first_total, 2); ?></strong></div>
</div>

</div>

<br>
<br>


<div style="display:flex;justify-content:center;align-items:center">
	<img src="./images/confirm_bot.png" style="max-width:500px"/>
</div>

	<br>
<big>Our Customer Service number is: <br><br>844-248-3710</big>
<br><br>
And we can't wait to hear about your success story with Gluco Maxum!

						</div>

						<br />

					</div>
				</div>

			</div>
			<div class="clearall"></div>

		</div>
	</div>
	<div class="clearall"></div>
	<div id="footer">
		<div id="infooter">
			<img src="images/footer_img.jpg" style="float:left; margin:0;" />
			<div class="clearall"></div>
			<div id="footer-menu" style="display: flex;justify-content: center;width: 100%;">

				<br /><br />
				<p class="ftrlinks" style="clear:both;">

					<a href="javascript:void(0);" id="lnkCVV2" class="privacy-modal" title="Privacy Policy">Privacy Policy</a>  &nbsp;&nbsp;&nbsp;
					<a href="javascript:void(0);" id="lnkCVV2" class="terms-modal" title="Terms &amp; Conditions">Terms &amp; Conditions</a>   &nbsp;&nbsp;&nbsp;
					<a href="javascript:void(0);" id="lnkCVV2" class="customer-modal" title="Contact Us">Contact Us</a> &nbsp;&nbsp;&nbsp;
					<a href="javascript:void(0);" id="lnkCVV2" class="money-modal" title="365 Day Satisfaction Guarantee">365 Day Satisfaction Guarantee</a>
				</p>
			</div>
			<!-- <div id="footer_logo"><img src="images/footer_logo.png" /><span style="font-size: 13px;color: #cccccc;margin-left: 100px;">Copyright&copy; <?php echo date('Y'); ?></span></div> -->
		</div>
	</div>


	<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="js/colorbox/jquery.colorbox-min.js"></script>
	<script type="text/javascript">
	(function ($) {
		$("a.terms-modal").colorbox({
			"width": "80%",
			"height": "70%",
			"html": "<iframe src='/shared/terms-conditions2.php' style='display: block;border:none;' width='100%' height='100%' onload='this.height = this.parentNode.style.height'></iframe>",
			"fixed": true
		});

		$("a.privacy-modal").colorbox({
			"width": "80%",
			"height": "70%",
			"html": "<iframe src='/shared/privacy-policy.php' style='display: block;border:none;' width='100%' height='100%' onload='this.height = this.parentNode.style.height'></iframe>",
			"fixed": true
		});

		$("a.customer-modal").colorbox({
			"width": "80%",
			"height": "70%",
			"html": "<iframe src='/shared/customer-service.php' style='display: block;border:none;' width='100%' height='100%' onload='this.height = this.parentNode.style.height'></iframe>",
			"fixed": true
		});

		$("a.money-modal").colorbox({
			"width": "80%",
			"height": "70%",
			"html": "<iframe src='/shared/guarantee.php' style='display: block;border:none;' width='100%' height='100%' onload='this.height = this.parentNode.style.height'></iframe>",
			"fixed": true
		});
	})(jQuery);
	</script>
	<script>
	function newWindow(mypage,myname,w,h,features) {
		winl = 20;
		wint = 20;
		var settings = 'height=' + h + ',';
		settings += 'width=' + w + ',';
		settings += 'top=' + wint + ',';
		settings += 'left=' + winl + ',';
		settings += features;
		win = window.open(mypage,myname,settings);
		win.window.focus();
	}
	</script>



<script>

const scrollButtons = document.querySelectorAll('.scrollToCalender');

scrollButtons.forEach(button => {
    button.addEventListener('click', () => {
        document.querySelector('#c94GII8LDhoAJzaRzDtd_1727739974349').scrollIntoView({
            behavior: 'smooth'
        });
    });
});

</script>
</body>
</html>
