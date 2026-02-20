<?php
//ini_set('display_errors', 1);
//error_reporting(E_ALL);
include  './config/config.php';
include './m1_ext/script1.php';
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

// print_r($paymentArray);
// echo $_SESSION['gtm_conversion_main_campaign_id'];
$timestamp = getTimestamp();
$debug_info = var_export($_SESSION, true);
$index_debug = var_export($indexArray, true);
$payment_debug = var_export($paymentArray, true);

if (isset($_SESSION['iframe']) && ($_SESSION['iframe']==1||$_SESSION['iframe']=="1")){
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA_IFRAME;
	else $hoccode=STEP1_POSTBACK_HASH_CAN_IFRAME;
}
elseif (isset($_SESSION['iframe']) && ($_SESSION['iframe']==0||$_SESSION['iframe']=="0")){
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA_IFRAME;
	else $hoccode=STEP1_POSTBACK_HASH_CAN_IFRAME;
}
else{
	if("US"==COUNTRY)$hoccode=STEP1_POSTBACK_HASH_USA_IFRAME;
	else $hoccode=STEP1_POSTBACK_HASH_CAN_IFRAME;
}


file_put_contents($_SERVER['DOCUMENT_ROOT'] . "/debug-log.txt", $timestamp . "\t" . $debug_info . "\t" . $index_debug . "\t" . $payment_debug . "\t" . hasofferPostback(array('step1_campaignId' => $_SESSION['gtm_conversion_main_campaign_id'], 'hoccode' => $hoccode, 'transaction_id' => (isset($indexArray['click_id']))?$indexArray['click_id']:"", 'adv_sub' => $_SESSION['gtm_conversion_main_orderid'], 'amount' => $_SESSION['gtm_conversion_main_total'])), FILE_APPEND);

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Gluco Maxum</title>
<!--Mobile Redirect Script-->
<script type="text/javascript" src="js/mobileRedirect.js"></script>
<iframe src="https://www.abjdoi4kjd.com/?nid=2134&advid=18&transaction_id=<?php echo $indexArray['C1']; ?>" scrolling="no" frameborder="0" width="1" height="1"></iframe>
<script>RedirectSmartphone("./m/index.php");</script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<link href="css/upsell.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css" />
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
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

<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<!-- oasis -->

<iframe src="https://summer-renew.com/p.ashx?o=14316&e=4110&t=<?php echo $_SESSION['gtm_conversion_main_orderid']; ?>" height="1" width="1" frameborder="0"></iframe>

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
			$tv_transactionId =(isset($indexArray['click_id']))?$indexArray['click_id']:"";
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
			echo hasofferPostback($trackingVariables);
		$_SESSION['postback_conversion_main_tracked'] = 1;
	}
}
?>
<style type="text/css">
	img.clbrt-logo {
    float: right;
    width: 100px;
    padding: 0 8px;
}
</style>
<div class="up-bg">
	<div class="up-top-hdr">SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!</div>
	<div id="container">
    	<div class="upBox">
        	<div class="upWdt"> 
                <img src="images/up-logo.png" class="up-logo">
                <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
            </div>
            <!-- <div class="up-hd"><p>Important: Please Click and Watch the Video Below</p></div>
            <div class="vsl">
            	
            	<script src="https://fast.wistia.com/assets/external/E-v1.js" async></script>
				<div class="wistia_responsive_padding" style="padding:56.25% 0 0 0;position:relative;"><div class="wistia_responsive_wrapper" style="height:100%;left:0;position:absolute;top:0;width:100%;"><div class="wistia_embed wistia_async_ebq5m4f2ke videoFoam=true" style="height:100%;position:relative;width:100%"><div class="wistia_swatch" style="height:100%;left:0;opacity:0;overflow:hidden;position:absolute;top:0;transition:opacity 200ms;width:100%;"><img src="https://fast.wistia.com/embed/medias/ebq5m4f2ke/swatch" style="filter:blur(5px);height:100%;object-fit:contain;width:100%;" alt="" aria-hidden="true" onload="this.parentNode.style.opacity=1;" /></div></div></div></div>
            </div> -->
            <p class="up-txt1">TODAY ONLY!.... Get 6 More Bottles at <strong>$20.79 each</strong>. Our lowest price ever.</p>
            <div class="upProdBox">
                <div class="up-prd-lft">
                    <img src="images/up1-prd.png" class="ups-prd">
                    <img src="images/seal.png" class="up-seal">
                    <div class="prd-lftBox">
                        <img src="images/quto-img.png" class="quto-img">
                        <div class="clearall"></div>
                    	<p class="uplft-t1">I have tried several Natural Remedies for blood sugar. Gluco Maxum is the only one that has worked for me.</p>
                        <p class="uplft-t2">- Sandra J.,Pasadena, TX</p>
                    </div>   
                </div>
                <div class="up-prd-rgt">
					<p class="prd-rgr-t1">Lock in Even Greater Savings Add 6 Bottles At <span>Lowest Price Ever</span></p>
                    <div class="clearall"></div>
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
                     <a id="addToCart" href="javascript:void(0);"><img src="images/up-btn.png" class="up-btn pulse"></a>
                  </div>
              	</div>
            </div>
           	<div class="clearall"></div>	
            <a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> No thanks, I’m not interested</a>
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
	<input type="hidden" name="s1ord" id="s1ord" value="<?php if(isset($_SESSION['gtm_conversion_main_orderid']))echo $_SESSION['gtm_conversion_main_orderid'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="11" />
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
