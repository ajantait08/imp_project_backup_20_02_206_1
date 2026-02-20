<?php include("inc/top.php"); ?>
<!-- CSS to process -->
<link href="css/selectpackage.css" rel="stylesheet" type="text/css" />
<link href="css/fonts.css" rel="stylesheet" type="text/css" />
<!--  ------------------------------------------------------------------------------------GTM,VWO and HasOffers Tracking Section -----------------------------------------------------------------------------------------------  -->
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
elseif($_SESSION['step3_purchased']){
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
	$_SESSION['PAGE_VARIABLES_SET'] = 6;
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

  <div class="container">
    <div id="ck-sec1">
      <img src="images/logo.png" alt="" class="s1-top">
    </div>
    <div id="ck-sec2">
      <img src="images/bc-3.jpg" alt="" class="s2-strip">
    </div>
    <p class="up2hding">WAIT&#33; YOUR ORDER<br />IS NOT COMPLETE</p>
    <p class="offer"><span>SPECIAL OFFER&#58;</span><b>Try Natural Cleanse Plus&#44;</b> &#35;1 Detoxification Supplement
      and Save Over 66&#37; Today&#33; </p>
      <div class="upsell-box upsell-2a">
        <p class="box-heading-up">BUY 3 BOTTLES &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <div class="upsell-price">
          <p class="up-txt">Retail Value&#58; <span class="slashed">&#36;119.85</span></p>
          <p class="up-txt2">
            <span style="text-shadow:2px 2px #086374;">&#36;60.80</span>
            <br />
            You Save&#58; 66% or $118
          </p>
        </div>
        <ul class="up2left" style="margin-top: 65px;">
          <li>Improve Health 	&#38; Metabolism</li>
          <li>Extreme Antioxident</li>
        </ul>
        <ul class="up2right" style="margin-top: 65px;">
          <li>Increase Energy Levels</li>
          <li>Purify Your System</li>
        </ul>
      </div>
      <form method="post" action='<?php  echo $_SERVER['PHP_SELF'];  ?>' id="up-form">
        <a href="#" onclick="submitForm()">
          <img src="images/up-btn.png" width="620" height="128" alt="" class="up-btn button-accept" id="ncpb1g2f" />
        </a>
        <input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
      	<input type="hidden" id="nothanks" name="nothanks" value="0" />
      	<input type="hidden" id="mystep" name="mystep" value="5" />
      </form>
      <p class="thanks">
        <img src="images/cross.png" alt="">
        <a class="decline button-decline" id="ncpb1g2f" href="javascript:void(0);" style="color: black;font-weight: 700;font-size: 18px;line-height: 26px;text-decoration: underline;">
          No Thanks&#44; I decline this offer
        </a>
      </p>

      <img src="images/ck-logos.png" width="631" height="93" alt=""  class="security"/>
      <div class="footer">
        <?php include 'footer.php';?>

      </div>
    </div>

	<?php include 'inc/popups.php';?>

    <?php include("inc/bottom.php"); ?>

	<script>
    function submitForm() {
      $j('img.up-btn').css('width', '250px');
  	  $j('img.up-btn').css('height', '70px');
  	  $j('img.up-btn').attr('src', '/images/pleasewait.gif');

  	  showLoadingPopup();

  	  document.getElementById('up-form').submit();
    }

    function subparam() {
      document.getElementById('nothanks').value = '1';

      $j(".decline").on("click", function(){});

  		setTimeout(function() {
  			$j(".decline").on("click", function(e) {
  				e.preventDefault();
  				subparam();
  			});

  		}, 3000);

      document.getElementById('up-form').submit();
    }

    $j(document).ready(function() {
      $j(".decline").on("click", function() {
        subparam();
      });
    });

  </script>

  </body>
  </html>
