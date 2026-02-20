<?php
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

if(isset($_GET['s']) && $_GET['s'] == 'nothanks') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
$indexArray['country'] = 'US';

// echo '<pre>';
// print_r($indexArray);
// print_r($paymentArray);



// For User IP...
function getUserIP() {
	if(array_key_exists('HTTP_X_FORWARDED_FOR', $_SERVER) && !empty($_SERVER['HTTP_X_FORWARDED_FOR']))
	{
		if(strpos($_SERVER['HTTP_X_FORWARDED_FOR'], ',') > 0)
		{
			$addr = explode(",", $_SERVER['HTTP_X_FORWARDED_FOR']);
			return trim($addr[0]);
		}

		else
		{
			return $_SERVER['HTTP_X_FORWARDED_FOR'];
		}
	}

	else
	{
		return $_SERVER['REMOTE_ADDR'];
	}
}

$ipaddress = getUserIP();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>StrictionD</title>
<link href="css/ebook-new.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="./css/colorbox/colorbox.css" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
</style>

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Source+Serif+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap');
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap');
</style>
<style>
@import url('https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap');
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared/vwo.php'; ?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<!--  ------------------------------------------------------------------------------------GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->
<?php
if(!isset($_SESSION['gtm_conversion_step9_tracked'])){
	$_SESSION['gtm_conversion_step9_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step8_tracked'])){
	$_SESSION['gtm_conversion_step8_tracked'] = 0;
}
if(isset($_SESSION['step8_purchased']) && $_SESSION['step8_purchased']){
	$mystep=8;
}
else{
	$mystep=9;
}
$_SESSION['step11_purchased'] = false;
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
		$_SESSION['PAGE_PRODUCT_NAME']=STEP13_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 11;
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
			   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP13_PRODUCT_NAME) ; ?>',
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
	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP13_PRODUCT_NAME) ; ?>',
	   'previousAction': 'Declined',
	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
	 }];
	</script>
	<?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
		<!-- END: Ecommerce Tracking -->
<?php endif; ?>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP13_PRODUCT_NAME;		
?>
</head>

<body>
<div class="up-bg">
	<div class="up-top-hdr">SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!</div>
	<div id="container" class="container-fluid">
    	<div class="upBox ebook-upBox">
            <div class="upWdt upWdt-new">
            <img src="images/up-logo.png" class="up-logo">
            </div>
            <div class="new-ebook-wrpr">
            <div class="new-ebk-hdr">
            <img src="images/stop.png" alt="stop">
            <h3>Must click <span>complete checkout</span> to complete order</h3>
            </div>
            <div class="ebook-mdl">
            <div class="ebk-mdl-img">
            <img src="images/ebook.png" alt="ebook" class="ebook-main-img">
            </div>
            <div class="ebk-mdl-contnt">
            <h4><span>Get</span> the #1 best-selling <br> e-books on wellness and mood improvement every month.</h4>
            <a href="javascript:void(0);" id="addToCart" class="cmplt-checkout-btn">Complete checkout <img src="images/right-arrow.png" alt="arrow"></a>
            <div class="ebknew-secur">
            <img src="images/ebook-secur.png" alt="secure">
            </div>
            <a href="javascript:void(0);" class="no-thank no-thank-new"><img src="images/no-thnx-ebook.png"> No thanks, I decline the offer !</a>
            </div>
            </div>
            </div>
            <div class="clearall"></div>
            </div>
	</div>
</div>

<footer>
    <div class="ftr-txt">
		<a href="/shared/ebook-terms.php" class="fancybox">Terms & Conditions</a> | <a href="/shared/ebook-privacy.php" class="fancybox">Privacy Policy</a> | <a href="/shared/ebook-contact.php" class="fancybox">Contact Us</a><br /><span>Copyright &copy; <?php echo date("Y"); ?> - Healthy Habits</span>
    </div>
</footer>

<form name='opt_in_form' id='opt_in_form' action='<?php echo $_SERVER['PHP_SELF']; ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" name="s1ord" id="s1ord" value="<?php if(isset($_SESSION['gtm_conversion_main_orderid']))echo $_SESSION['gtm_conversion_main_orderid'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="13" />
</form>

<?php include './includes/footer.php';?>

<!-- Loading Gif-->
<div id="loading" class="loading-bg" style="display:none;">
  <div class="loading-bar">
    <h1 style="font-family: 'Open Sans Condensed', sans-serif; font-size: 45px; margin-top: 70px;">Finalizing Your Order</h1>
    <p>Thank you. We are processing your order.</p>
    <p>
      <img src="./images/loader.gif" data-pin-nopin="true">
    </p>
  </div>
</div>

<script type="text/javascript">

	const str = "<?=$indexArray['fields_phone']?>";
	let phn = str.replace(/[^0-9]/g, "");
	let year = '20' + '<?=$paymentArray['fields_expyear']?>';

	const strcc = "<?=$paymentArray['cc_number']?>";
	let cc_number = strcc.replace(/[^0-9]/g, "");


    function loading() {
        // add the overlay with loading image to the page
        showLoadingPopup();


        // Ebook - Revenue Media 

        var upsellProps = {
        	campaignId: 55,
        	affId: 'E765957F',
        	product1_id: 315,
        	product1_qty: 1,
        	salesUrl: window.location.href,
        };

        var clientData = {
        	firstName: '<?=$indexArray['fields_fname']?>',
        	lastName: '<?=$indexArray['fields_lname']?>',
        	postalCode: '<?=$indexArray['fields_zip']?>',
        	city: '<?=$indexArray['fields_city']?>',
        	state: '<?=$indexArray['fields_state']?>',
        	country: '<?=$indexArray['country']?>',
        	address1: '<?=$indexArray['fields_address1']?>',
        	address2: '<?=$indexArray['fields_address2']?>',
        	emailAddress: '<?=$indexArray['fields_email']?>',
        	phoneNumber: phn,
        	cardNumber: cc_number,
        	cardMonth: '<?=$paymentArray['fields_expmonth']?>',
        	cardYear: year,
        	cardSecurityCode: '<?=$paymentArray['cc_cvv']?>',
        	ipAddress: '<?=$ipaddress?>'
        };

        console.log("Request data: ", clientData);

        var searchParams = new URLSearchParams(Object.assign(upsellProps, clientData)).toString();

        //console.log("searchParams: ", searchParams);

        fetch('https://api.revenue.media/upsell?' + (searchParams), {
        	method: 'POST',
        	body: '',
        	redirect: 'follow',

        }).then(response => response.text())
        .then((result) => {console.log(result); 
        	document.opt_in_form.submit();

        })
        .catch((error) => {
        	console.log(error);
        	document.opt_in_form.submit();
        });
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
