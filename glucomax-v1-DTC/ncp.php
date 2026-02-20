<?php
include  './config/config.php';
include './m1_ext/script1.php';
if(isset($_GET['pro'])) {
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Gluco Maxum</title>
<!--Mobile Redirect Script-->
<script type="text/javascript" src="js/mobileRedirect.js"></script>
<script>RedirectSmartphone("./m/index.php");</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<link href="css/upsell.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css" />
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,700i&display=swap" rel="stylesheet">

<?php
if(!isset($_SESSION['gtm_conversion_step4_tracked'])){
	$_SESSION['gtm_conversion_step4_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step3_tracked'])){
	$_SESSION['gtm_conversion_step3_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step2_tracked'])){
	$_SESSION['gtm_conversion_step2_tracked'] = 0;
}
if($_SESSION['step2_purchased']){
	$mystep=2;
}
elseif(isset($_SESSION['step3_purchased']) && $_SESSION['step3_purchased']){
	$mystep=3;
}
else{
	$mystep=4;
}
$_SESSION['step5_purchased'] = false;

?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
	$_SESSION['PAGE_VARIABLES_SET'] = $mystep+1;
}
if($_SESSION['PAGE_VARIABLES_SET'] == $mystep+1){
	if(STEP5_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP5_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 4;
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
			   'transactionCampaign': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_campaign_id']; ?>',
			   'funnel': '<?php echo FUNNEL ; ?>',
			   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
			   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
			   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP5_PRODUCT_NAME) ; ?>',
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
	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP5_PRODUCT_NAME) ; ?>',
	   'previousAction': 'Declined',
	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
	 }];
	</script>
	<?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
		<!-- END: Ecommerce Tracking -->
<?php endif; ?>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP5_PRODUCT_NAME;		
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
<div class="up-bg">
	<div class="up-top-hdr">SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!</div>
	<div id="container">
    	<div class="upBox">
        	<div class="upWdt"> 
                <img src="images/up-logo.png" class="up-logo">
                <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
            </div>
            <div class="up-hd"><p>WAIT! YOUR ORDER IS NOT COMPLETE!</p></div>
            <p class="up-txt1">As A VIP Customer You NOW Qualify To Save Up to <strong>50% Off</strong><br>our <strong>Natural Cleanse +</strong> <span>(MSRP $20.40/bottle)</span></p>
            <div class="upProdBox">
                <div class="up-prd-lft">
                    <img src="images/up4-prd.png" class="ups-prd up4-prd">
                    <img src="images/seal.png" class="up-seal">
                    <div class="prd-lftBox up4-lftBox">
                        <img src="images/quto-img.png" class="quto-img">
                        <div class="clearall"></div>
                    	<p class="uplft-t1">A+ product. I absolutely love Natural Cleanse+. I take 2 pills every night, and feel cleansed and reenergized in the morning. My skin has become quite soft as well.</p>
                        <p class="uplft-t2">- Lisa G</p>
                    </div>   
                </div>
                <div class="up-prd-rgt up3-rgt">
					 <p class="up3-t1">Eliminate Toxins Polluting Your Body & <br><span>Improve Your Heart Health Even Faster!</span></p>
                     <p class="up3-t2">Renew your body from the inside out!
Eliminate toxic impacted fecal matter to boost energy, melt away unwanted fat & improve health. </p>
                     <ul class="up3-list">
                     	<li>Eliminates Toxins</li>
                        <li>Boosts Energy Levels</li>
                        <li>Increases Metabolism</li>
                        <li>Improves Digestion</li>
                     </ul>
                     <p class="clearall"></p>
                     <div class="pack-box">
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio1Btl" name="same" class="chkbox" checked><span></span> Get 1 bottle (1 Month Supply) @ $15.30 <span class="save">Save 25%</span></p>  
                             </div>
                        </label>
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio3Btl" name="same" class="chkbox"><span></span> Get 3 bottles (3 Month Supply) @ $12.75 ea <span class="save">Save 37%</span></p>  
                            </div>
                        </label>
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio6Btl" name="same" class="chkbox"><span></span> Get 6 bottles (6 Month Supply) @ $10.20 ea <span class="save">Save 50%</span></p>  
                            </div>
                        </label>
                     </div>
                     <div class="clearall"></div>
                     <a id="addToCart" href="javascript:void(0);"><img src="images/up-btn2.png" class="up-btn pulse"></a>
                 </div>
            </div>
           	<div class="clearall"></div>	
            <a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> No thanks, I’m not interested</a>
            <a href="thankyou.php?<?= $_SERVER['QUERY_STRING'] ?>" class="no-thank-k">Skip to Order Summary Page Now</a>
        </div>
	</div>
</div>

<footer>
    <div class="ftr-txt">
		<a href="/shared/terms-conditions2.php" class="fancybox">Terms & Conditions</a> | <a href="/shared/privacy-policy.php" class="fancybox">Privacy Policy</a> | <a href="/shared/customer-service.php" class="fancybox">Contact Us</a><br /><span>Copyright &copy; <script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> - Healthy Habits</span>
    </div>
</footer>

<form name='opt_in_form' id='opt_in_form' action='<?php echo $_SERVER['PHP_SELF']; ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="7" />
</form>

<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<?php include './includes/footer.php';?>

<!-- Loading Gif-->
<div id="loading" class="loading-bg" style="display:none;">
  <div class="loading-bar">
    <h1 style="font-family: 'Open Sans Condensed', sans-serif; font-size: 45px; margin-top: 70px;">Finalizing Your Order</h1>
    <p>Thank you. We are processing your order.</p>
    <p>
      <img src="images/loader.gif" data-pin-nopin="true">
    </p>
  </div>
</div>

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

            if ($j("#radio1Btl").is(":checked")) {
                $j("#mystep").val("7");
            } else if ($j("#radio3Btl").is(":checked")) {
                $j("#mystep").val("6");
            } else if ($j("#radio6Btl").is(":checked")) {
                $j("#mystep").val("5");
            }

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
