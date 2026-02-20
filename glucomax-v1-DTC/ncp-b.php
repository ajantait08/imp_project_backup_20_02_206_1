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
	$_SESSION['PAGE_VARIABLES_SET'] = 6;
}
if($_SESSION['PAGE_VARIABLES_SET'] == 6){
	if(STEP6_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP6_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 7;
}
?>
<script>
 dataLayer=[{
   'funnel': '<?php echo FUNNEL ; ?>',
   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP6_PRODUCT_NAME) ; ?>',
   'previousAction': 'Declined',
   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
 }];
</script>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP6_PRODUCT_NAME;		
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
					<h1>Discover Why the Key to Weight Loss & <br />Lower Blood Sugar Might Be Your Colon!</h1>
					<div class="main-content">

						<p>Did you know that the average American, eating a typical diet, could have as much as 10 pounds of excess waste sitting in his or her colon at any one time? It’s true and this undigested waste can lead to a whole host of health problems as it begins to rot, putrefy and release parasites, poisonous gases and toxic liquid into our systems.</p>
						<p>Here are just some of the many benefits associated with taking Natural Cleanse Plus:</p>

						<ul>
							<li>Supports youthful aging with powerful antioxidants like Acai Berry and Resveratrol</li>
							<li>Minimizes harmful effects of stress by replenishing Adaptogens in the body</li>
							<li>Helps vital organs, such as the liver, urinary tract, gallbladder and colon, operate more efficiently</li>
							<li>Helps body convert food nutrients into healthy brain chemicals, which in turn causes you to crave healthier foods</li>
							<li>Reduces visible signs of aging by replenishing antioxidants in the body</li>
							<li>Helps protect your body against dangers of environmental pollutants<img src="images/NCP-3-bottles.jpg" width="35%" alt="Natural Cleanse Plus" class="right" style="margin-left:15px;"></li>
							<li>Plus, don’t forget it helps the body burn excess fat!</li>
						</ul>
						<p class="text-center arrow"><a href="javascript:void(0);" id="ncp-2plus1" class="btn-add-to-cart button-accept">Click Here to Claim This Special Offer Now</a></p>
						<p>We’re so sure Natural Cleanse Plus will help you improve your health, boost your immune system, flatten your stomach, increase your metabolism and give you a greater feeling of well-being that we are willing to make the following offer: Buy two bottles, get one free! <span class="highlight">You’ll Pay Just $40.85 for 3 Bottles – a savings of $137.95, or 77%, off the regular price.</span></p>


						<p>You clean your body, your hair, your teeth … you also need to clean your colon for good health and weight loss!</p>


						<p class="desclaimer text-center"><img class="extra-seals" src="images/fda-lab.jpg" alt="FDA Approved" width="572" height="73" /></p>
						<p class="text-center arrow"><a href="javascript:void(0);" id="ncp-2plus1" class="btn-add-to-cart button-accept">Click Here to Claim This Special Offer Now</a></p>

					</div>
				</div>
				<p><a class="decline button-decline" id="ncp-2plus1" href="javascript:void(0);" style="color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;">I don't want to get rid of harmful toxins inside of me, and I understand I'll never see this page again.</a></p>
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
	<input type="hidden" id="mystep" name="mystep" value="6" />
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
