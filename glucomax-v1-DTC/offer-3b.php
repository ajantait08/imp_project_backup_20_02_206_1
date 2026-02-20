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
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET_S'])){
	$_SESSION['PAGE_VARIABLES_SET_S'] = 12;
}
if(($_SESSION['PAGE_VARIABLES_SET_S'] == 12)){
	if(true){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP12_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET_S'] = 13;
}
?>
<script>
 dataLayer=[{
   'funnel': '<?php echo FUNNEL ; ?>',
   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP12_PRODUCT_NAME) ; ?>',
   'previousAction': 'Declined',
   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
 }];
</script>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP12_PRODUCT_NAME;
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
<div class="up-bg">
	<div class="up-top-hdr">SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!</div>
	<div id="container">
    	<div class="upBox">
        	<div class="upWdt"> 
                <img src="images/up-logo.png" class="up-logo">
                <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
            </div>
            <div class="up-hd"><p>DON'T NEED 6 BOTTLES? YOU SHOULD TAKE 3!</p></div>
            <p class="up-txt1">Get 3 More Bottles at same lowest price - Just <strong>$20.79 each</strong></p>
            <div class="upProdBox">
                <div class="up-prd-lft">
                    <img src="images/up2-prd.png" class="ups-prd">
                    <img src="images/seal.png" class="up-seal">
                    <div class="prd-lftBox">
                        <img src="images/quto-img.png" class="quto-img">
                        <div class="clearall"></div>
                    	<p class="uplft-t1">I have tried several Natural Remedies for blood sugar. Gluco Maxum is the only one that has worked for me.</p>
                        <p class="uplft-t2">- Sandra J.,Pasadena, TX</p>
                    </div>   
                </div>
                <div class="up-prd-rgt">
					<p class="prd-rgr-t1">Last Chance!... Lock In Huge Savings add 3 Bottles At <span>Lowest Price Ever</span></p>
                    <div class="clearall"></div>
                    <div class="up-price-box">
                     <p class="up-price-box-hd">Claim Your <span>70% Off</span> 3 Month Supply<br>Just Pay One-Time Discount</p>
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
	<input type="hidden" id="mystep" name="mystep" value="12" />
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
