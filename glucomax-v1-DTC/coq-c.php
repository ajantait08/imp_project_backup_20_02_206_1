<?php include 'includes/header.php'; ?>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link href='https://fonts.googleapis.com/css?family=Roboto:900,900italic,700italic,700,400' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Open+Sans:400italic,400,700' rel='stylesheet' type='text/css' />
	<link href='https://fonts.googleapis.com/css?family=Oswald:400,700' rel='stylesheet' type='text/css'>
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
	<link type="text/css" rel="stylesheet" href="css/app.min.v2.css">
<!--  ------------------------------------------------------------------------------------GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
	$_SESSION['PAGE_VARIABLES_SET'] = 4;
}
if($_SESSION['PAGE_VARIABLES_SET'] == 4){
	if(STEP4_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP4_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 5;
}
?>
<script>
 dataLayer=[{
   'funnel': '<?php echo FUNNEL ; ?>',
   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP4_PRODUCT_NAME) ; ?>',
   'previousAction': 'Declined',
   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
 }];
</script>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP4_PRODUCT_NAME;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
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
					<h1>Still Not Sure CoQ10 Can Help You? Why Not Try Just One Bottle?</h1>
					<div class="main-content">
						<img src="images/C0Q10-single-botle.png" width="160" alt="CoQ10" class="right" style="margin-left:15px;margin-bottom:0px;">
						<p>Just click on the link below to add one bottle of CoQ10 to your order for the low price of just $34.10. Remember, your purchase is backed by our full <strong>365-Day Satisfaction Guarantee</strong>. So you’ve got nothing to lose, except more points on your blood-sugar readings, of course.</p>
						<p class="arrow"><a href="javascript:void(0)" id="gcxt-1" class="btn-add-to-cart button-accept">Click Here to Add 1 Bottle of CoQ10 to Your Order for Just $34.10</a></p>
						<br>
						<h4><em style="color: #000085; display: block">That’s a Savings of $44.70, or 57%, Off the Regular Price!</em></h4>
						<p><strong>Why does CoQ10 work so well?</strong> Your body was built to use CoQ10, and chances are, you don’t have enough. Your body naturally produces CoQ10 to protect you against heart attack, stroke and heart disease. Over time, nutrient-poor foods, blood-sugar drugs and simple age rob you of CoQ10. Our proprietary formula gives you back the CoQ10 levels you need for improved heart health, blood sugar and blood pressure. CoQ10 also boosts energy and helps reverse the visible signs of aging.</p>
						<p class="desclaimer text-center"><img class="extra-seals" src="images/fda-lab.jpg" alt="FDA Approved" width="572" height="73" /></p>
						<p class="arrow text-center"><a href="javascript:void(0)" id="gcxt-1" class="btn-add-to-cart button-accept">Click Here to Add 1 Bottle of CoQ10 to Your Order for Just $34.10</a></p>
					</div>
				</div>
				<p><a class="decline button-decline" id="gcxt-1" href="javascript:void(0);" style="color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;">Click Here to Decline This Offer And See Other Heavily Discounted Special Offers</a></p>
				<p><a style="display: block;margin-bottom: 40px;text-align: center;text-decoration: underline;font-size: 12px;font-family: Arial;color: #888;color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;" href="thankyou.php">Click Here to Decline This Offer And To By-Pass All Additional Heavily Discounted Special Offers</a></p>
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
	<form name='opt_in_form' id='opt_in_form' action='<?php echo  $_SERVER['PHP_SELF'];  ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="4" />
	</form>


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
	function subparam(){
		document.getElementById('nothanks').value = '1';

		$j(".decline").on("click", function(){});

		setTimeout(function() {
			$j(".decline").on("click", function(e) {
				e.preventDefault();
				subparam();
			});

		}, 3000);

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
