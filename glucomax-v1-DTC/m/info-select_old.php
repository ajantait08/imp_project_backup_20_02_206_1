<?php
include("inc/top.php");
?>


<link href="css/inner.css?var=2.9" rel="stylesheet" type="text/css">
<link href="fonts/fonts.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
<!--GTM,VWO and HasOffers Tracking Section-->
<?php include $_SERVER['DOCUMENT_ROOT'] . "/shared_bsd/vwo.php"; ?>
<?php
//session variables for tracking only
if(!isset($_SESSION['MOBILE_PAGE_VARIABLES_SET'])){
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 2;
}
if($_SESSION['MOBILE_PAGE_VARIABLES_SET'] == 2){
    $_SESSION['PREVIOUS_PAGE_STEP']=($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME);
    if(STEP1_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
    $_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
    }
    else{
        $_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
        $_SESSION['PAGE_STAGE_NO'] = 1;
        $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
    }
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 3;
}
echo " <script>dataLayer=[{
       'parentProduct' : '".STEP1_PRODUCT_NAME."',
       'funnel': '".FUNNEL."/m',
       'previousFunnelStep': 'STEP ".$_SESSION['PREVIOUS_PAGE_STEP']."',
       'currentFunnelStep': 'STEP ".($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME)."'
     }]</script>";
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<style type="text/css">
  img.clbrt-logo {
    float: right;
    width: 100px;
    padding: 0 8px;margin-top: 15px;
}
</style>

<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<div class="container">
    <img src="images/cp-logo.png" alt="" class="innr-logo">
    <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
    <p class="timer-txt">Your Special 40% OFF Savings with FREE Shipping discount expires in: <img src="images/clock-img.png" alt=""> <span id="timer">10:00</span></p>
     <p class="approved-txt" style="margin-bottom: 0"><b><span>APPROVED!</span> Free Bottle Packages Confirmed</b> Limited supply available as of <span class="txt-red"><?php echo date("l, m/d/Y"); ?>.</span> We currently have product <span class="txt-bld">in stock</span> and ready to ship within 24 hours. <br> Sell Out Risk: <span class="txt-red">HIGH</span></p>
    <p class="sel-hdg">SELECT YOUR PACKAGE</p>

    <div class="pack-box" onclick="location.href='payment.php?product=C<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
        <p class="pack-box-hdg"><strong style="background: red; padding: 0px 4px 0px 4px; border-radius: 5px;">BEST VALUE</strong> - BUY 3 + <span>3 FREE</span></p>
        <div class="pkg-prod-chk n1">
        <img src="images/btl-6.png" alt="" class="sel-prd">
        <!-- <h5>FOR THOSE LOOKING TO MAXIMIZE WEIGHT LOSS POTENTIAL!</h5> -->
            <div class="save-value">
            <b>you save</b><em class="svl">$330</em>
            </div>
        </div>
        <div class="prc-info">
            <p>6 Months Supply</p>
            <p>RETAIL <del>$480.00</del></p>
            <p>TODAYS PRICE $149.96</p>
            <p>$24.99/<sub>each</sub></p>
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div>

    <div class="pack-box"  onclick="location.href='payment.php?product=B<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
        <p class="pack-box-hdg">MOST POPULAR - BUY 2 +  <span>1 FREE</span></p>
        
        <div class="pkg-prod-chk n2">
        <img src="images/btl-3.png" alt="" class="sel-prd">
        <!-- <h5>FOR THOSE LOOKING TO LOSE A MODERATE AMOUNT OF WEIGHT!</h5> -->
            <div class="save-value">
            <b>you save</b><em class="svl">$135</em>
            </div>
        </div>
        <div class="prc-info">
            <p>3 Months Supply</p>
            <p>RETAIL <del>$240.00</del></p>
            <p>TODAYS PRICE $104.93</p>
            <p>$34.98/<sub>each</sub></p>
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div> 
    
    <div class="pack-box" onclick="location.href='payment.php?product=A<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
        <p class="pack-box-hdg">BUY 1 BOTTLE</p>
        
        <div class="pkg-prod-chk n3">
        <img src="images/btl-1.png" alt="" class="sel-prd">
        <!-- <h5>GOOD FOR THOSE LOOKING TO LOSE SOME WEIGHT!</h5> -->
            <div class="save-value">
            <b>you save</b><em class="svl">$27</em>
            </div>
        </div>
        <div class="prc-info">
            <p>1 Month Supply</p>
            <p>RETAIL <del>$80.00</del></p>
            <p>TODAYS PRICE $52.46</p>
            <p>$52.46/<sub>each</sub></p>
            <!-- <p>$9.95 Shipping</p> -->
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div>

    

    

    <div class="clearall"></div> 
    <div class="legal">
         <p class="ftr-txt">
             <a href="/shared/terms-conditions2.php" class="fancybox">Terms and Conditions</a>&nbsp;|&nbsp; 
             <a href="/shared/privacy-policy.php" class="fancybox">Privacy Policy</a>&nbsp;|&nbsp;
             <a href="/shared/customer-service.php" class="fancybox">Contact Us</a><br>
             <span><script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> &copy; StrictionD</span>
         </p>
    </div>
</div> 
        
<?php include("inc/bottom.php"); ?>
<script type="text/javascript">
    jQuery(document).ready(function(){
    var cboxOptions = {
      width: '95%',
      height: '95%',
      maxWidth: '960px',
      maxHeight: '960px',
      left: '145px',
    }

    jQuery('.fancybox').colorbox();
    jQuery(document).scroll(function() {
        jQuery.colorbox.resize({
          width: window.innerWidth > parseInt(cboxOptions.maxWidth) ? cboxOptions.maxWidth : cboxOptions.width,
          height: window.innerHeight > parseInt(cboxOptions.maxHeight) ? cboxOptions.maxHeight : cboxOptions.height
        });
    });

    jQuery('.btn').click(function()
    {
      jQuery(this).attr('width', '');
      jQuery(this).attr('height', '');
      jQuery(this).attr('src', '/images/pleasewait.gif');
    });
    });
</script>
<script type="text/javascript">
	var $worked = jQuery("#timer");
	function update() {
	var myTime = $worked.html();
	var ss = myTime.split(":");
	var dt = new Date();
	dt.setHours(0);
	dt.setMinutes(ss[0]);
	dt.setSeconds(ss[1]);
	
	var dt2 = new Date(dt.valueOf() - 1000);
	var temp = dt2.toTimeString().split(" ");
	var ts = temp[0].split(":");
	
	var myset = ts[1]+":"+ts[2];
	$worked.html(myset);
	
	if(myset != "00:00"){
		setTimeout(update, 1000);
	}
	
	}
	
	setTimeout(update, 1000);
</script> 
<script type="text/javascript" src="js/index.js"></script>
<!-- Provely Tracking Script -->
<script>(function(w,n) { 
if (typeof(w[n]) == 'undefined'){ob=n+'Obj';w[ob]=[];w[n]=function(){w[ob].push(arguments);}; 
d=document.createElement('script');d.source = 'text/javascript';d.async=1; 
d.src='https://s3.amazonaws.com/provely-public/w/provely-2.0.js';x=document.getElementsByTagName('script')[0];x.parentNode.insertBefore(d,x);} 
})(window, 'provelys', ''); 
provelys('config', 'baseUrl', 'https://app.provely.io'); 
provelys('data', 'campaignId', '33904'); 
provelys('config', 'widget', 1); 
</script> 
<!-- Provely Tracking Script -->
</body>
</html>
