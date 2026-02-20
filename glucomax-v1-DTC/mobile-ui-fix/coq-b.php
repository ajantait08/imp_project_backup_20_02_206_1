<?php include("inc/top.php"); ?>

<!-- CSS to process -->
<link href="css/selectpackage.css" rel="stylesheet" type="text/css" />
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
  <div class="container">
    <div id="ck-sec1">
      <img src="images/logo.png" alt="" class="s1-top">
    </div>
    <div id="ck-sec2">
      <img src="images/bc-3.jpg" alt="" class="s2-strip">
    </div>
    <p class="up2hding">WAIT&#33; YOUR ORDER<br />IS NOT COMPLETE</p>
    <p class="offer"><span>SPECIAL OFFER&#58;</span><b>Coenzyme Q10&#44;</b> #1 Super
      Antioxidant and Save Over 71% Today&#33; </p>
      <div class="upsell-box upsell-4b">
        <p class="box-heading-up">BUY 2 BOTTLES &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span>GET 1 FREE</span></p>
        <div class="upsell-price">
          <p class="up-txt">Retail Value&#58; <span class="slashed">$238.09</span></p>
          <p class="up-txt2">
            <span style="text-shadow:2px 2px #086374;">$68.94</span>
            <br />
            You Save&#58; 71% or $169.15
          </p>
        </div>
        <ul class="left" style="margin-top: 65px;">
          <li style="font-size: 15px;">Balance Blood Sugar</li>
          <li style="font-size: 15px;">Reduce BP by 10 Points</li>
        </ul>
        <ul class="right" style="margin-top: 65px;">
          <li style="font-size: 15px;">Boost Your Heart Health</li>
          <li style="font-size: 15px;">Increase Energy Levels</li>
        </ul>
      </div>
      <form method="post" action='<?php  echo $_SERVER['PHP_SELF'];  ?>' id="up-form">
        <a href="#" onclick="submitForm()">
          <img src="images/up-btn.png" width="620" height="128" alt="" class="up-btn button-accept" id="ncpb1g2f" />
        </a>
        <input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
      	<input type="hidden" id="nothanks" name="nothanks" value="0" />
      	<input type="hidden" id="mystep" name="mystep" value="3" />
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
