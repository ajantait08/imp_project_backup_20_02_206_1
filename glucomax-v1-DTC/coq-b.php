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
	$_SESSION['PAGE_VARIABLES_SET'] = 3;
}
if($_SESSION['PAGE_VARIABLES_SET'] == 3){
	if(STEP3_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP3_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 4;
}
?>
<script>
 dataLayer=[{
   'funnel': '<?php echo FUNNEL ; ?>',
   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP3_PRODUCT_NAME) ; ?>',
   'previousAction': 'Declined',
   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
 }];
</script>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP3_PRODUCT_NAME;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<!--  ------------------------------------------------------------------------------------ END: GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->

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
					<!-- <div class="subheadline">This <em>Newly Exposed Report</em> Reveals An Ugly Truth...</div> -->
					<p class="red text-center"><small><strong>***IMPORTANT, you will never see this Special Offer Again - Today Only. Don't Miss Out! ***</strong></small></p>
					<h1>Heart Health Is Important. Would You Agree?</h1>
					<h2>If So, Enhanced CoQ10 May Be Just What You Need to<br />Boost Heart Health AND Lower Blood Sugar!</h2>
					<div class="main-content">
						<img src="images/C0Q10-three-bottles.png" width="35%" alt="CoQ10" class="right" style="margin-left:15px;">


						<p>In fact, we’re so confident that CoQ10 can restore your heart health that we’re willing to make you a special offer:</p>
						<p><strong>Order Two Bottles of CoQ10 Now and We’ll Give You the Third Bottle FREE!</strong> You’ll Pay Just $68.94 for 3 Bottles – <span class="red"><em>a savings of $169.15, or 71%, off the regular price.</em></span></p>

						<p class="arrow"><a href="javascript:void(0);" id="gcxt-2plus1" class="btn-add-to-cart button-accept">Click Here to Order Now</a></p>

						<p>What the studies say:</p>
						<p><strong>Reduce Oxidative Stress</strong>: The Diabetes Council recommends CoQ10 as a critical anti-oxidant to reduce oxidative stress which is believed to be at the heart of many, if not all, chronic diseases including diabetes, obesity and heart disease     (<a target="_blank" class="normal-link" href="https://www.thediabetescouncil.com/why-coq10-for-diabetes/" style="font-size: 18px;">https://www.thediabetescouncil.com/why-coq10-for-diabetes/</a>)</p>
						<p><strong>Improves Heart Health</strong>: Heart attack survivors supplementing with CoQ10 reduced their risk of a second heart attack by 45%, according to studies published in the international journal <i>Molecular and Cellular Biochemistry</i>. (<a class="normal-link" href="https://www.ncbi.nlm.nih.gov/pubmed/12841346" target="_blank" style="font-size: 18px;">https://www.ncbi.nlm.nih.gov/pubmed/12841346</a>) </p>

						<p class="desclaimer text-center"><img class="extra-seals" src="images/fda-lab.jpg" alt="FDA Approved" width="572" height="73" /></p>
						<p class="arrow text-center"><a href="javascript:void(0);" id="gcxt-2plus1" class="btn-add-to-cart button-accept">Click Here To Add To Your Order Now</a></p>

					</div>
				</div>
				<p><a class="decline button-decline" id="gcxt-2plus1" href="javascript:void(0);" style="color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;">I Am Not Interested In This Special Offer & Understand I Won’t See This Offer Again.</a></p>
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
	<form name='opt_in_form' id='opt_in_form' action='<?php echo $_SERVER['PHP_SELF']; ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="3" />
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
