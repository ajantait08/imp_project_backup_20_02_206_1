<?php include 'includes/header.php'; ?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link href='https://fonts.googleapis.com/css?family=Roboto:900,900italic,700italic,700,400' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Open+Sans:400italic,400,700' rel='stylesheet' type='text/css' />
	<link href='https://fonts.googleapis.com/css?family=Oswald:400,700' rel='stylesheet' type='text/css'>
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
	<link type="text/css" rel="stylesheet" href="css/app.min.v2.css">
<!--  ------------------------------------------------------------------------------------GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->
<?php
if(!isset($_SESSION['gtm_conversion_step7_tracked'])){
	$_SESSION['gtm_conversion_step7_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step6_tracked'])){
	$_SESSION['gtm_conversion_step6_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step5_tracked'])){
	$_SESSION['gtm_conversion_step5_tracked'] = 0;
}
if($_SESSION['step5_purchased']){
	$mystep=5;
}
elseif($_SESSION['step6_purchased']){
	$mystep=6;
}
else{
	$mystep=7;
}
$_SESSION['step8_purchased'] = false;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
	$_SESSION['PAGE_VARIABLES_SET'] = $mystep+1;
}
if($_SESSION['PAGE_VARIABLES_SET'] == $mystep+1){
	if(STEP8_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP8_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 9;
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
			   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME) ; ?>',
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
	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME) ; ?>',
	   'previousAction': 'Declined',
	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
	 }];
	</script>
	<?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
		<!-- END: Ecommerce Tracking -->
<?php endif; ?>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME;		
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<!-- Postback Link to communicate back to hasoffers -->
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

<div class="tophead">
<div class="headercontainer" style="width:640px;margin:0 auto;">
<img src="images/logo.png" alt="" class="logo">
</div>
<div class="header" style="width:640px;margin:0 auto;">
<img src="images/bc-3.jpg" alt="" class="s2-strip">
</div>
</div>
	<div id="wrapper">
		<div class="row">
			<div class="large-12 columns video-wrapper">
				<h3 class="red">Wait... Your Order Is Not Complete Yet!!</h3>
				<div id="content">
					<p class="red text-center"><small><strong>***IMPORTANT, you will never see this Special Offer Again - Today Only. Don't Miss Out! ***</strong></small></p>
					<!-- <div class="subheadline">This <em>Newly Exposed Report</em> Reveals An Ugly Truth...</div> -->
					<h1>Keep Your Energy High &amp; <br />Lose Weight <u>FAST!</u></h1>
					<div class="main-content">
						<img src="images/b12-3-bottles.jpg" width="35%" alt="B12 Energizer Plus" class="right" style="margin-left:15px;">
						<p>One of the main complaints of people trying to lose weight is low energy, which can make sticking to a diet and doing the things you need to do to lose weight difficult.</p>
						<p>That’s why we’re including this special offer for B12 Energizer Plus – this powerful supplement delivers “energy-rich” nutrients to your body so that you feel great while those excess pounds come off. With B12 Energizer Plus you’ll:</p>

						<ul>
							<li>Send your energy levels soaring!</li>
							<li>Stop feeling tired and drained!</li>
							<li>Plus, you’ll speed up your metabolism so that you burn fat faster!</li>
						</ul>

						<p class="text-center arrow"><a href="javascript:void(0);" id="b12-3" class="btn-add-to-cart button-accept">Click Here to Add 3 Bottles of B12 Energizer Plus to Your Order for Just $45.84.</a></p>
						<h4>That’s a Savings of $44, or 50%, Off the Regular Price!</h4>
						<p class="text-center">If you feel exhausted, forgetful or just lack energy? <strong>You may have a vitamin B12 deficiency</strong>. Dr. Oz says a B12 deficiency can age you and that adding more B12 to your diet can make you feel younger and healthier!</p>


						<p class="desclaimer text-center"><img class="extra-seals" src="images/fda-lab.jpg" alt="FDA Approved" width="572" height="73" /></p>
						<p class="text-center arrow"><a href="javascript:void(0);" id="b12-3" class="btn-add-to-cart button-accept">Click Here to Add 3 Bottles of B12 Energizer Plus to Your Order for Just $45.84.</a></p>

					</div>
				</div>
				<p><a class="decline button-decline" id="b12-3" href="javascript:void(0);" style="color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;">I have endless amounts of energy and don't need more, and I understand I'll never see this page again.</a></p>
			</div>
		</div>
	</div>
	<footer id="footer">
		<div class="row">
			<div class="large-5 medium-12 columns">
				<div class="small-only-text-center medium-only-text-center copyrighttext">
					&copy; <span class="copyrightyear"><?php echo date("Y",time()); ?></span> Gluco Maxum
				</div>
			</div>
			<div class="large-7 medium-12 columns">
				<div class="footerlinks large-only-text-right medium-only-text-center hide-for-small-only">
					<a class="terms-modal fancybox" href="/shared/terms-conditions2.php" title="Terms of Service" data-reveal-id="myModal" data-reveal-ajax="true">Terms & Conditions</a>
					<a class="privacy-modal fancybox" href="/shared/privacy-policy.php" title="Privacy Policy" data-reveal-id="myModal" data-reveal-ajax="true">Privacy Policy</a>
					<a class="customer-modal fancybox" href="/shared/customer-service.php" title="Contact Us" data-reveal-id="myModal" data-reveal-ajax="true">Contact Us</a>
				</div>
				<div class="footerlinks small-only-text-center show-for-small-only">
					<a class="terms-modal fancybox" href="/shared/terms-conditions2.php" title="Terms of Service" data-reveal-id="myModal" data-reveal-ajax="true">Terms & Conditions</a>
					<a class="privacy-modal fancybox" href="/shared/privacy-policy.php" title="Privacy Policy" data-reveal-id="myModal" data-reveal-ajax="true">Privacy Policy</a>
					<a class="customer-modal fancybox" href="/shared/customer-service.php" title="Contact Us" data-reveal-id="myModal" data-reveal-ajax="true">Contact Us</a>
				</div>
			</div>
			<div class="large-12 columns">
				<div class="cbcopyright">
					<p>On any matter relating to your health or well-being-and prior to undertaking any health-related activity-consult an appropriate health professional. <br />The opinions herein are exactly that, they are the opinions of the author</p>
				</div>
			</div>
		</div>
	</footer>
	<form name='opt_in_form' id='opt_in_form' action='<?php echo  @$_SERVER['PHP_SELF'];  ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="8" />
	</form>

	<div id="myModal" class="reveal-modal" data-reveal></div>

<?php include 'includes/popups.php'; ?>
	<script type="text/javascript" src="js/jquery-1.12.4.min.js"></script>

<?php include 'includes/footer.php'; ?>

<script type="text/javascript">
	var cboxOptions = {
					  width: '95%',
					  height: '95%',
					  maxWidth: '60%',
					  maxHeight: '960px',
					}

  function loading() {
    // add the overlay with loading image to the page
		showLoadingPopup();

		document.opt_in_form.submit();
  }

	function subparam() {
		document.getElementById('nothanks').value = '1';

		$j(".decline").on("click", function(){});

		setTimeout(function() {
			$j(".decline").on("click", function(e) {
	      e.preventDefault();
	      subparam();
	    });
		},
		3000);

		document.opt_in_form.submit();
	}
	$j(document).ready(function(){
		$j('a.fancybox').click(function(e){
		e.preventDefault();
		var url=$j(this).attr('href');
		$j.colorbox({
			fixed:true,
			top:10,
			left:"20%",
			width: cboxOptions.width,
			  height: cboxOptions.height,
			  maxWidth: cboxOptions.maxWidth,
			  maxHeight: cboxOptions.maxHeight,
			  initialWidth: cboxOptions.maxWidth,
			  initialHeight: cboxOptions.maxHeight,
			  reposition:true,
			href:url
			});
		return false;
	});
		$j(".decline").on("click",function(e){
	    e.preventDefault();
	    subparam();
	  });

    $j(".btn-add-to-cart").on("click",function(e){
        e.preventDefault();
        loading();
    });
	});
</script>
</body>
</html>
