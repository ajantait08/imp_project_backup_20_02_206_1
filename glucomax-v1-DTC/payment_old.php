<?php include_once 'includes/header.php'; ?>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta name="format-detection" content="telephone=no">

<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<![endif]-->
<link href="https://fonts.googleapis.com/css?family=Hind:400,700" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/checkout.css?var=1.8">
<link rel="stylesheet" type="text/css" href="css/popup.css">
<link rel="stylesheet" type="text/css" href="css/flipclock.css">
<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css">
<link rel="stylesheet" type="text/css" href="css/smarty.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.min.css">

<!--GTM,VWO and HasOffers Tracking Section-->
<?php  include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['kount_session'])){
    $_SESSION['kount_session'] = str_replace('.', '', microtime(true));
}

    if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
        $_SESSION['PAGE_VARIABLES_SET'] = 1;
    }
    if($_SESSION['PAGE_VARIABLES_SET'] == 1){
        if(STEP1_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
            $_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
        } else {
            $_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
            $_SESSION['PAGE_STAGE_NO'] = 1;
            $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
        }
        $_SESSION['PAGE_VARIABLES_SET'] = 2;
    }
    ?>
<script>
 dataLayer=[{
    'parentProduct' : '<?php  echo STEP1_PRODUCT_NAME ; ?>',
   'funnel': '<?php  echo FUNNEL ; ?>',
   'previousFunnelStep':'STEP <?php  echo $_SESSION['PREVIOUS_PAGE_STEP']; ?>',
   'currentFunnelStep': 'STEP <?php  echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME) ; ?>'
 }];
</script>
<?php $_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME; ?>
</head>

<body>
<!-- <div id="loading" class="loading-bg" style="display:none;">
  <div class="loading-bar">
      <h2>Processing, one moment please…</h2>
  </div>
</div> -->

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

<!--================-->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
<form method="post" name='opt_in_form' id='opt_in_form' onsubmit="return form_validator();">
<div class="chk-bg">
	<div class="container">
    	<div class="ckh-in">
            <div class="chk-top-row">
               <div class="logo-wrp">
                 <img src="images/logo.png" class="logo" alt="img">
                <img src="images/20-years-logo.webp" alt="celebrating" class='clbrt-logo'> 
               </div>
                <img src="images/chk-stps.png" class="chk-stps" alt="img">
            </div>
            <div class="red-bar">
                <p>Your Special 40% OFF Savings with FREE Shipping discount expires in:  <img src="images/clk.png" class="clk" alt="img">
            <span class="count-up" id="time">00.00</span></p>
    
            </div>  
            <div class="clear" style="clear: both"></div>
            <p class="approved-txt" style="padding: 10px; text-align: center;margin: 10px 0 7px 0;"><b><span>APPROVED!</span> Free Bottle Packages Confirmed</b> Limited supply available as of <span class="txt-red"><?php echo date("l, m/d/Y"); ?>.</span> We currently have product <span class="txt-bld">in stock</span> and ready to ship within 24 hours. <br> Sell Out Risk: <span class='txt-red'>HIGH</span></p>          
            <div class="pakage-div">
                <div class="pkg-lft">
                    <p class="p1-chk">SELECT YOUR PACKAGE</p>
                    
                    <div class="pkg active link-container-3" id="pkg1">
                        <div class="pkg-top-chk">
                            <p class="p1-pkgchk"><strong style="background: red; padding: 0px 4px 0px 4px; border-radius: 5px;">BEST VALUE</strong> - BUY 3 +<span> 3 FREE</span></p>
                            <p class="p2-pkgchk">Free Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk">
                                <img src="images/btl-6.png" class="btl-5">
                                <div class="save-value"><b>you save</b><em>$280</em></div>
                                <!-- <h5>FOR THOSE LOOKING TO MAXIMIZE WEIGHT LOSS POTENTIAL!</h5> -->
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">6 Month Supply</p>
                                    <p class="retail">RETAIL <del>$480.00</del></p>
                                    <p class="price">TODAYS PRICE $199.95</p>
                                    <p class="p5-pkgchk">$33.33<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg1"><img src="images/select-act.png"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pkg link-container-5" id="pkg2">
                        <div class="pkg-top-chk">
                            <p class="p1-pkgchk">MOST POPULAR - BUY 2 + <span>1 FREE</span></p>
                            <p class="p2-pkgchk">Free Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk">
                                <img src="images/btl-3.png" class="btl-5">
                                <div class="save-value"><b>you save</b><em>$100</em></div>
                                <!-- <h5>FOR THOSE LOOKING TO LOSE A MODERATE AMOUNT OF WEIGHT!</h5> -->
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">3 Month Supply</p>
                                    <p class="retail">RETAIL <del>$240.00</del></p>
                                    <p class="price">TODAYS PRICE $139.90</p>
                                    <p class="p5-pkgchk">$46.63<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg2"><img src="images/select.png"></div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pkg link-container-1" id="pkg3">
                        <div class="pkg-top-chk">

                            <p class="p1-pkgchk"> BUY 1 BOTTLE</p>
                           <!--  <p class="p2-pkgchk">$9.95 Shipping</p> -->
                            <p class="p2-pkgchk">$9.95 Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk" id="bottle1_image">
                                <img src="images/prod1.png" class="btl-5">
                                <div id="you_save">
                                     <div class="save-value"><b>you save</b><em>$10</em></div>
                                </div>
                                <!-- <h5>GOOD FOR THOSE LOOKING TO LOSE SOME WEIGHT!</h5> -->
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">1 Month Supply</p>
                                    <p class="retail">RETAIL <del>$80.00</del></p>
                                    <p class="price">TODAYS PRICE $69.95</p>
                                    <p class="p5-pkgchk">$69.95<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg3">
                                        <img src="images/select.png">
                                    </div>
                                    <p class="cancl"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="risk-free-div">
                        <p class="risk-p1">YOU'RE PROTECTED BY OUR 365-DAY SATISFACTION GUARANTEE!</p>
                        <p class="risk-p2">Simply put, if you don’t see the results you wish for, send us an email or give us a call within the next 365 days and we will return everything you paid. We will even let you keep your product as our way of saying thank you for trying. That's how confident we are in the quality of our products.</p>
                    </div>
                    
                </div>
                <div class="rgt-div-pkg">
                    <div class="rgt-chk">
                        <div class="frm-top">
                            <img src="images/frm-top.png"  alt="img">
                        </div>
                        
                        <div class="timer-bg">
                                <img src="images/timer-bg-brdr.jpg" class="timer-bg-brdr">
                                <div class="timer-bgin">
                                    <img src="images/timeric.png" class="timeric-bnrhm">
                                    <div class="clock"></div>
                                </div>
                                <img src="images/timer-bg-brdr.jpg" class="timer-bg-brdr">
                            </div>
                        
                        <div class="form-in-chk">
<?php  if (isset($_GET['error'])){ ?><p id="error" style="text-align:center;color:#f00"><?php  echo base64_decode($_GET['error']); ?></p><?php } ?>
                            <img src="images/cards.png" class="cards-chk">
                            <div id="yourPriceChange" style="color: white; font-weight: 700; margin-top: 10px; font-family: 'Open Sans', sans-serif;">
                                <span id="yourprice">Your Price: $199.95</span>
                            </div>

                            <div class="sschoose">
                                <div class="onetime-sec">
                                    
                                    <label id="subLabel1">
                                        <input type="radio" id="oneTime" name="one-time" value="yes" >
                                        <img src="images/checked-sub.png" width="15">
                                    </label>
                                    <p class="sschoose-title"><strong>One time purchase</strong></p>
                                </div>

                                <div class="subs-sec">
                                    <label id="subLabel2"> 
                                        <input type="radio" id="subscribe"  name="subscribeAndSave" value="yes" checked="checked">
                                        <img src="images/unchecked-sub.png" width="15">
                                    </label>
                                   <div class="subscrib-wrp">
                                     <p class="sschoose-title"><strong>Subscribe & Save 25%</strong></p>
                                    <p id="sub-details">
                                        Subscription - 6 month supply $149.96 billed every 6 months. 365 day satisfaction guarantee. Cancel anytime.
                                        <b>BEST VALUE!</b>
                                    </p>
                                   </div>
                                </div>
                                
                            </div>
                            <!--==================-->
                            <div id="isbillingsame" style="text-align:center;">
                                Is your billing address the same as this shipping address?
                                <div class="radiodiv-chk">
                                    <input id="radioOne" onclick="toggleBillingAddress(this)" type="radio" name="billingSameAsShipping" value="yes" checked="">&nbsp;Yes
                                    <input id="radioTwo" onclick="toggleBillingAddress(this)" type="radio" name="billingSameAsShipping" value="no">&nbsp;No    
                                </div>
                            </div>
                            <!--==================-->
                            <div style="display: none;" id="billingDiv">
                                
                                <div class="field-chk">
                                    <label>Address:</label>                                        
                                    <input type="text" id="billing_street_address" name="billing_street_address" autocomplete="smarty" aria-autocomplete="list">
                                <ul class="address-menu" style="display:none;"></ul>
                                </div>
                                <div class="field-chk">
                                    <label>City:</label>                                         
                                    <input type="text" id="billing_city" name="billing_city">
                                </div>
                                <div class="field-chk">
                                    <label>Country:</label>                                        
                                    <select class="" id="" style="" name="billing_country" size="1" onchange="SetStateHid(this);">
                                    	<option>United States</option>
                                    </select>
                                </div>
                                <div class="field-chk">
                                    <label>State:</label>                                        
                                    <select class="" id="billing_state" style="" name="billing_state" size="1" onchange="SetStateHid(this);">
                                        <option value="" onclick=""></option>
                                        <option value="AL" onclick="">Alabama (AL)</option>
                                        <option value="AK" onclick="">Alaska (AK)</option>
                                        <option value="AS" onclick="">American Samoa (AS)</option>
                                        <option value="AZ" onclick="">Arizona (AZ)</option>
                                        <option value="AR" onclick="">Arkansas (AR)</option>
                                        <option value="AE-A" onclick="">Armed Forces Africa (AE)</option>
                                        <option value="AA" onclick="">Armed Forces Americas (AA)</option>
                                        <option value="AE-C" onclick="">Armed Forces Canada (AE)</option>
                                        <option value="AE-E" onclick="">Armed Forces Europe (AE)</option>
                                        <option value="AE-M" onclick="">Armed Forces Middle East (AE)</option>
                                        <option value="AP" onclick="">Armed Forces Pacific (AP)</option>
                                        <option value="CA" onclick="">California (CA)</option>
                                        <option value="CO" onclick="">Colorado (CO)</option>
                                        <option value="CT" onclick="">Connecticut (CT)</option>
                                        <option value="DE" onclick="">Delaware (DE)</option>
                                        <option value="DC" onclick="">District of Columbia (DC)</option>
                                        <option value="FM" onclick="">Federated States of Micronesia (FM)</option>
                                        <option value="FL" onclick="">Florida (FL)</option>
                                        <option value="GA" onclick="">Georgia (GA)</option>
                                        <option value="GU" onclick="">Guam (GU)</option>
                                        <option value="HI" onclick="">Hawaii (HI)</option>
                                        <option value="ID" onclick="">Idaho (ID)</option>
                                        <option value="IL" onclick="">Illinois (IL)</option>
                                        <option value="IN" onclick="">Indiana (IN)</option>
                                        <option value="IA" onclick="">Iowa (IA)</option>
                                        <option value="KS" onclick="">Kansas (KS)</option>
                                        <option value="KY" onclick="">Kentucky (KY)</option>
                                        <option value="LA" onclick="">Louisiana (LA)</option>
                                        <option value="ME" onclick="">Maine (ME)</option>
                                        <option value="MD" onclick="">Maryland (MD)</option>
                                        <option value="MA" onclick="">Massachusetts (MA)</option>
                                        <option value="MI" onclick="">Michigan (MI)</option>
                                        <option value="MN" onclick="">Minnesota (MN)</option>
                                        <option value="MS" onclick="">Mississippi (MS)</option>
                                        <option value="MO" onclick="">Missouri (MO)</option>
                                        <option value="MT" onclick="">Montana (MT)</option>
                                        <option value="NE" onclick="">Nebraska (NE)</option>
                                        <option value="NV" onclick="">Nevada (NV)</option>
                                        <option value="NH" onclick="">New Hampshire (NH)</option>
                                        <option value="NJ" onclick="">New Jersey (NJ)</option>
                                        <option value="NM" onclick="">New Mexico (NM)</option>
                                        <option value="NY" onclick="">New York (NY)</option>
                                        <option value="NC" onclick="">North Carolina (NC)</option>
                                        <option value="ND" onclick="">North Dakota (ND)</option>
                                        <option value="MP" onclick="">Northern Mariana Islands (MP)</option>
                                        <option value="OH" onclick="">Ohio (OH)</option>
                                        <option value="OK" onclick="">Oklahoma (OK)</option>
                                        <option value="OR" onclick="">Oregon (OR)</option>
                                        <option value="PA" onclick="">Pennsylvania (PA)</option>
                                        <option value="PR" onclick="">Puerto Rico (PR)</option>
                                        <option value="MH" onclick="">Republic of Marshall Islands (MH)</option>
                                        <option value="RI" onclick="">Rhode Island (RI)</option>
                                        <option value="SC" onclick="">South Carolina (SC)</option>
                                        <option value="SD" onclick="">South Dakota (SD)</option>
                                        <option value="TN" onclick="">Tennessee (TN)</option>
                                        <option value="TX" onclick="">Texas (TX)</option>
                                        <option value="UT" onclick="">Utah (UT)</option>
                                        <option value="VT" onclick="">Vermont (VT)</option>
                                        <option value="VI" onclick="">Virgin Islands of the U.S. (VI)</option>
                                        <option value="VA" onclick="">Virginia (VA)</option>
                                        <option value="WA" onclick="">Washington (WA)</option>
                                        <option value="WV" onclick="">West Virginia (WV)</option>
                                        <option value="WI" onclick="">Wisconsin (WI)</option>
                                        <option value="WY" onclick="">Wyoming (WY)</option></select>
                                </div>
                                <div class="field-chk">
                                    <label>Zip:</label>                                         
                                    <input type="text" name="billing_postcode" id="billing_postcode">
                                </div>
                                
                            </div>
                            <!--==================-->
                            
                            <div class="field-chk">
                                <label>Card Type:</label>                                         
                                <select name="cc_type" size="1" id="cc_type">
                                    <option value = "visa" >Visa</option>
                                    <option value = "master" >Master Card</option>
                                    <option value = "discover" >Discover</option>
                                    <option value = "amex">American Express</option>
                                </select>
                            </div>
                            <div class="field-chk">
                                <label>Card #:</label>                                         
                                <input type="text" name="cc_number" id="cc_number">
                            </div>
                            <div class="field-chk">
                                <label>Exp. Date:</label>                                         
                                <select class="w1-chk mrgn1-chk" name="fields_expmonth" id="fields_expmonth" onchange="update_expire();">
                                    <option value="">Month</option>
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                </select>
                                <select class="w1-chk" name="fields_expyear" id="fields_expyear"  onchange="update_expire();">
                                    <option value="">Year</option><?php  for($i = date('Y'); $i < date('Y') + 15; $i++) { ?><option value="<?php  echo $i - 2000; ?>"><?php  echo $i; ?></option><?php  } ?>

                                </select>
                            </div>
                            <div class="field-chk">
                                <label>CVV:</label>
                                <input type="text" class="w1-chk mrgn1-chk" id="cc_cvv" name="cc_cvv">
                                <a href="cvv.php" class="fancybox fancybox.iframe what">What is this?</a> 
                            </div>
                            
                            <input class="chk-btn pulse" src="images/chk-btn.png" type="image"></a>
                            <img src="images/sec-logos.png" class="security-chk">
                            
                            
                        </div>
                    </div>
                    <div class="revw-box">
                        <p class="revw-p1">Testimonial</p>
                        <p class="revw-p2">This is amazing!</p>
                        <p class="revw-p3">"While I've only been using it for 2 weeks my fasting blood sugars have dropped from 130-145 down to 108 - 80!!! This is amazing. Can't wait to see the results after taking it for a few months."</p>
                        
                        <hr class="rvw-hr">
                        
                        <p class="revw-p2 fc2">My fiancé and I are so happy.</p>
                        <p class="revw-p3">"I bought this for my fiancé who is diabetic and has very high sugar readings and since taking <strong>StrictionD</strong> her numbers have come way down."</p>
                    </div>
               </div>  
            </div>
        </div> 
    </div>
</div>

<!--========footer========-->        
<div class="footer">
	<div class="container">
    	<p class="p1-ftr">This product has not been evaluated by the FDA. This product is not intended to diagnose, treat, cure or prevent any disease. Results in description and testimonials may not be typical results and individual results may vary. This product is intended to be used in conjunction with a healthy diet and regular exercise. Consult your physician before starting any diet, exercise program, and taking any diet pill to avoid any health issues.</p>
    	<ul class="list-ftr">
            <li><a href="/shared/terms-conditions2.php" class="fancybox">TERMS AND CONDITIONS</a></li>
            <li><a href="/shared/privacy-policy.php" class="fancybox">PRIVACY POLICY</a></li>
            <li><a href="/shared/customer-service.php" class="fancybox">CONTACT US</a></li>
        </ul>
        
        <p class="p2-ftr"><script>document.write(new Date().getFullYear())</script> &copy; Healthy Habits</p>

    </div>
</div>
    <input type="hidden" name="pro" id="pro" value="<?php  if(isset($_GET['pro']))echo $_GET['pro']; ?>" />
     <?php  if(isset($_GET['d'])&&$_GET['d']==true){ ?>
     <input type="hidden" name="isDecline" id="isDecline" value="<?php  echo $_GET['d']; ?>" />
     <?php  } ?>
    <input type="hidden" name="sis" id="sis" value="off" />
    <input type="hidden" id="cc_expires" name="cc_expires" />
    <input type="hidden" id="custom_product_type" name="custom_product_type" value="C" />
    <input type="hidden" id="custom_action" name="custom_action" value="" />
    <input type='hidden' id='hasFormSubmitted' value='' />
    <input type="hidden" id="mystep" name="mystep" value="1" />
    <input type="hidden" name="order_offer_shipping_custom_price" id="shipping_custom_price" value="" />
    <input type="hidden" id="discount_active" name="discount_active" value="<?=($_SESSION['FREE_SHIPPING_ACTIVATED']==true)?"1":"0";?>" />
    <!-- kount session identifier needed in LL-->
    <input type="hidden" name="sessionId" value="<?=isset($_SESSION['kount_session']) ? $_SESSION['kount_session'] : '';?>" />
</form>

<div class="pop-content" id="ouibounce-modal">
    <div class="popBox">
        <div class="pop-timer">Last Chance Special Offer <br class="for-m"><img src="images/popup-new/pop-clock.png"> <span id="timer">05:00</span></div>
        <button onclick="activateDiscount()"><img src="images/popup-new/pop-img.png" class="pop-img"></button>
        <p class="pop-close"><img src="images/popup-new/close-icon.png"> No, Thanks</p>
    </div>
</div>

<script type="text/javascript" src="./js/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="./js/lib/jquery-ui-1.13.2.min.js"></script>
<script type="text/javascript" src="./js/bookmarkscroll.js"></script>
<script type="text/javascript" src="./js/flipclock.js"></script>
<script type="text/javascript" src="./js/jquery.fancybox.js"></script>
<script type="text/javascript" src="js/lib/jquery.maskedinput-1.4.1.min.js"></script>
<script type="text/javascript" src="js/lib/colorbox-1.6.3.js"></script>
<script type="text/javascript" src="js/lib/nocache.php"></script>
<script type="text/javascript" src="js/shared.js"></script>
<?php /*include_once 'includes/popups.php';*/ ?>
<?php /*include 'includes/footer.php'; */?>

<script type="text/javascript" src="js/payment.js"></script>

<script>
!function(e,n){"function"==typeof define&&define.amd?define(n):"object"==typeof exports?module.exports=n(require,exports,module):e.ouibounce=n()}(this,function(){return function(e,n){function o(e,n){return"undefined"==typeof e?n:e}function t(e){var n=24*e*60*60*1e3,o=new Date;return o.setTime(o.getTime()+n),"; expires="+o.toUTCString()}function i(){L.addEventListener("mouseleave",u),L.addEventListener("mouseenter",r),L.addEventListener("keydown",c)}function u(e){e.clientY>v||d(T,"true")&&!l||(w=setTimeout(m,p))}function r(){w&&(clearTimeout(w),w=null)}function c(e){g||d(T,"true")&&!l||e.metaKey&&76===e.keyCode&&(g=!0,w=setTimeout(m,p))}function d(e,n){return a()[e]===n}function a(){for(var e=document.cookie.split("; "),n={},o=e.length-1;o>=0;o--){var t=e[o].split("=");n[t[0]]=t[1]}return n}function m(){f(),y()}function f(){e&&(e.style.display="block"),s()}function s(e){var e=e||{};"undefined"!=typeof e.cookieExpire&&(E=t(e.cookieExpire)),e.sitewide===!0&&(b=";path=/"),"undefined"!=typeof e.cookieDomain&&(x=";domain="+e.cookieDomain),"undefined"!=typeof e.cookieName&&(T=e.cookieName),document.cookie=T+"=true"+E+x+b,L.removeEventListener("mouseleave",u),L.removeEventListener("mouseenter",r),L.removeEventListener("keydown",c)}var n=n||{},l=n.aggressive||!1,v=o(n.sensitivity,20),k=o(n.timer,1e3),p=o(n.delay,0),y=n.callback||function(){},E=t(n.cookieExpire)||"",x=n.cookieDomain?";domain="+n.cookieDomain:"",T=n.cookieName?n.cookieName:"viewedOuibounceModal",b=n.sitewide===!0?";path=/":"",w=null,L=document.documentElement;setTimeout(i,k);var g=!1;return{fire:f,disable:s}}});

ll(document).ready(function(e) {
<?php 
// exit url param
if (isset($_GET['pro']))
{
    $pro = $_GET['pro'];
    $indexArray = unserialize(base64_decode($pro));
    // print_r($indexArray);
    // die();
}

if ((!isset($_GET['exit']) || $_GET['exit'] != '0') && (!isset($indexArray['exit']) || $indexArray['exit'] != '0'))
{
?>
    var _ouibounce = ouibounce(document.getElementById('ouibounce-modal'), {
        aggressive: true,
        timer:15000,
        callback: function() {
            setTimeout(updateNew, 1000);
        }
    });

<?php
}
?>


    ll('.pop-close').click(function(e) {
        ll('#ouibounce-modal').hide();
    });

    var $workedNew = jQuery("#timer");
    function updateNew() {
        var myTimeNew = $workedNew.html();
        var ssNew = myTimeNew.split(":");
        var dtNew = new Date();
        dtNew.setHours(0);
        dtNew.setMinutes(ssNew[0]);
        dtNew.setSeconds(ssNew[1]);
        
        var dt2New = new Date(dtNew.valueOf() - 1000);
        var tempNew = dt2New.toTimeString().split(" ");
        var tsNew = tempNew[0].split(":");
        
        var mysetNew = tsNew[1]+":"+tsNew[2];
        $workedNew.html(mysetNew);
        
        if(mysetNew != "00:00") {
            setTimeout(updateNew, 1000);
        }
    }

    window.activateDiscount = function () {
        localStorage.setItem('discountset', 1);
        window.discountActive = true;
        ll('#pkg3').trigger('click');
        ll('#ouibounce-modal').hide();
        jQuery("#bottle1_image img").attr("src","images/btl-1.png");
        jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .p4-pkgchk').html("1 Month Supply");
        jQuery('#pkg3 .p1-pkgchk').html("BUY 1");
        jQuery('#pkg3 .p2-pkgchk').html("Free Shipping");


    };
});
</script>

<script type="text/javascript">

    var clock = jQuery('.clock').FlipClock(600, {
        countdown: true
    });

     function changeTypeOfPlan(){
        if (jQuery("#oneTime").is(":checked")) { 
            jQuery("#yourPriceChange").html('<span id="yourprice">Your Price: $199.95</span><br>');
            //6 bottle
            jQuery("#pkg1 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$33.33<sub>/each</sub>");
            jQuery("#pkg1 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $199.95");
            jQuery("#pkg1 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$280</em>");
            

            //3 bottle
            jQuery("#pkg2 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$46.63<sub>/each</sub>");
            jQuery("#pkg2 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $139.90");
            jQuery("#pkg2 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$100</em>");
            

            //1 bottle
            jQuery("#pkg3 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$69.95<sub>/each</sub>");
            jQuery("#pkg3 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $69.95");
            jQuery("#pkg3 .pkg-btm-chk .pkg-prod-chk #you_save").html("<div class='save-value'><b>you save</b><em>$10</em></div>");
                  
            jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .retail').html("");
            jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .retail').html("RETAIL <del>$80.00</del></p>");
            jQuery('#pkg3 .p2-pkgchk').html("$9.95 Shipping");

            jQuery("#subLabel1 img").attr("src", "images/checked-sub.png");
            jQuery("#subLabel2 img").attr("src", "images/unchecked-sub.png");


            if (jQuery("#pkg1").hasClass("active")) {
              jQuery("#yourprice").html("Your Price: $199.95");
              jQuery('#custom_product_type').val('C');
              jQuery("#sub-details").html('Subscription - 6 month supply $149.96 billed every 6 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');

            jQuery("#shipping_custom_price").val("");

              // S&S Display Block
              jQuery('.subs-sec').css('display', 'block');
            }
            if (jQuery("#pkg2").hasClass("active")) {
              jQuery("#yourprice").html("Your Price: $139.90");
              jQuery('#custom_product_type').val('B');
              jQuery("#sub-details").html('Subscription - 3 month supply $104.93 billed every 3 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');
            jQuery("#shipping_custom_price").val("");

              // S&S Display Block
              jQuery('.subs-sec').css('display', 'block');
            }
            if (jQuery("#pkg3").hasClass("active")) {
                jQuery("#yourprice").html("Your Price: $69.95");
                jQuery('#custom_product_type').val('A');
                jQuery("#sub-details").html('Subscription - 1 month supply $52.46 billed 1 month. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');
                jQuery("#shipping_custom_price").val(9.95);
               // S&S Display Block
               jQuery('.subs-sec').css('display', 'block');

               jQuery("#yourPriceChange").html('<span id="yourprice">Your Price: $69.95</span><br><span id="otpShipping">Shipping: $9.95</span><br><span id="otpTotal" >Total: $79.90</span>');
            }

        } else if (jQuery("#subscribe").is(":checked")) {
            jQuery("#yourPriceChange").html('<span id="yourprice">Your Price: $199.95</span><br>');
            
            //6 bottle
            jQuery("#pkg1 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$24.99<sub>/each</sub>");
            jQuery("#pkg1 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $149.96");
            jQuery("#pkg1 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$330</em>");

            //3 bottle
            jQuery("#pkg2 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$34.98<sub>/each</sub>");
            jQuery("#pkg2 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $104.93");
            jQuery("#pkg2 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$135</em>");

            //1 bottle
            jQuery("#pkg3 .pkg-btm-chk .pkg-prc-chk .pkg-prcin-chk .p5-pkgchk").html("$52.46<sub>/each</sub>");
            jQuery("#pkg3 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $52.46");
            jQuery("#pkg3 .pkg-btm-chk .pkg-prod-chk #you_save").html("<div class='save-value'><b>you save</b><em>$27</em></div>");
            jQuery('#pkg3 .p2-pkgchk').html("Free Shipping");

            jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .retail').html("");
            jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .retail').html("RETAIL <del>$80.00</del></p>");

            if (jQuery("#pkg1").hasClass("active")) {
              jQuery("#yourprice").html("Your Price: $149.96");
              jQuery('#custom_product_type').val('J');
              jQuery("#sub-details").html('Subscription - 6 month supply $149.96 billed every 6 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');

            jQuery("#shipping_custom_price").val("");

              // S&S Display Block
              jQuery('.subs-sec').css('display', 'block');
            }
            if (jQuery("#pkg2").hasClass("active")) {
              jQuery("#yourprice").html("Your Price: $104.93");
              jQuery('#custom_product_type').val('K');
              jQuery("#sub-details").html('Subscription - 3 month supply $104.93 billed every 3 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');

            jQuery("#shipping_custom_price").val("");
              // S&S Display Block
              jQuery('.subs-sec').css('display', 'block');
            }
            if (jQuery("#pkg3").hasClass("active")) {
              jQuery("#yourprice").html("Your Price: $52.46");
              jQuery('#custom_product_type').val('L');
              jQuery("#sub-details").html('Subscription - 1 month supply $52.46 billed 1 month. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');
              jQuery("#shipping_custom_price").val("");

            }
            

            jQuery("#subLabel1 img").attr("src", "images/unchecked-sub.png");
            jQuery("#subLabel2 img").attr("src", "images/checked-sub.png");
        }

        if (window.discountActive ){
            jQuery("#pkg3 .price").html('TODAYS PRICE $25');
            jQuery("#pkg3 .p5-pkgchk").html('$25<sub>/each</sub>');
            jQuery('#pkg3 .pkg-btm-chk .pkg-prc-chk .retail').html("RETAIL <del>$80.00</del></p>");
            jQuery("#pkg3 #you_save").html('<div class="save-value"><b>you save</b><em>$55</em></div>');
            
            jQuery("#shipping_custom_price").val("");
            jQuery('#pkg3 .p2-pkgchk').html("Free Shipping");

            if(jQuery("#pkg3").hasClass("active")){
                jQuery("#yourPriceChange").html('<span id="yourprice">Your Price: $25</span><br>');
                jQuery('#yourprice').html('Your Price: $25');
                jQuery('#custom_product_type').val('I');
                jQuery("#sub-details").html('Subscription - 1 month supply $52.46 only. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b>');
                jQuery('#custom_action').val('shave');

                //S&S Display none for exit popup
                jQuery('.subs-sec').css('display', 'none');
                
            }else{
                jQuery('#custom_action').val('');
            }
        }
    }


    jQuery("#oneTime, #subscribe").click(function() {
        var divClicked = jQuery(this);
       jQuery(this).attr('checked', 'checked');
       jQuery("#oneTime, #subscribe").not(divClicked).removeAttr( "checked" );
       changeTypeOfPlan();  

    });

    // SS prechecked...
    jQuery('#subscribe').triggerHandler('click');

    

    jQuery(document).ready(function() {
         
        jQuery('.fancybox').fancybox();
         
        jQuery('#btn-pkg1').html('<img src="images/select-act.png">');
        jQuery('#btn-pkg2, #btn-pkg3').html('<img src="images/select.png">');
                
        jQuery('#pkg1').click(function(){
            jQuery("#pkg2, #pkg3").removeClass('active');
            jQuery("#pkg1").addClass('active');
            jQuery('#btn-pkg1').html('<img src="images/select-act.png">');
            jQuery('#btn-pkg2, #btn-pkg3').html('<img src="images/select.png">');
            changeTypeOfPlan();
        }); 
             
        jQuery('#pkg2').click(function(){
            jQuery("#pkg3, #pkg1").removeClass('active');
            jQuery("#pkg2").addClass('active');
            jQuery('#btn-pkg2').html('<img src="images/select-act.png">');
            jQuery('#btn-pkg1, #btn-pkg3').html('<img src="images/select.png">');
            changeTypeOfPlan();

        }); 
             
        jQuery('#pkg3').click(function(){
            jQuery("#pkg1, #pkg2").removeClass('active');
            jQuery("#pkg3").addClass('active');
            jQuery('#btn-pkg3').html('<img src="images/select-act.png">');
            jQuery('#btn-pkg2, #btn-pkg1').html('<img src="images/select.png">');

            // S&S disable on exit popup
            if (window.discountActive ){
                jQuery("#oneTime").trigger('click');
            }
            changeTypeOfPlan();
        }); 
     });

    function toggleBillingAddress(radioButtonObj){
       var billingDiv = document.getElementById('billingDiv');
       if (radioButtonObj.value == "no")
       {
          billingDiv.style.display = 'inline';
       }
       else
       {
          billingDiv.style.display = 'none';
       }
    }
    // smarty autocomplete:
    var timeout;
    var delay = 1000;

    jQuery(function() {

      var menu = jQuery(".address-menu");
      var input = jQuery("#billing_street_address");

      function getSuggestions(search, selected) {
        jQuery.ajax({
          url: "https://us-autocomplete-pro.api.smartystreets.com/lookup?",
          data: {
            "key": "130866971403638242",
            "search": search,
            "selected": (selected ? selected : "")
          },
          dataType: "jsonp",
          success: function(data) {
            if (data.suggestions) {
              buildMenu(data.suggestions);
            } else {
              noSuggestions();
            }
          },
          error: function(error) {
            return error;
          }
        });
      }

      function getSingleAddressData(address) {
        jQuery.ajax({
          url: "https://us-street.api.smartystreets.com/street-address?",
          data: {
            "key": "130866971403638242",
            "street": address[0],
            "city": address[1],
            "state": address[2]
          },
          dataType: "jsonp",
          success: function(data) {
            jQuery("#billing_postcode").val(data[0].components.zipcode);
            //jQuery("#data-lat").html(data[0].metadata.latitude);
            //jQuery("#data-lon").html(data[0].metadata.longitude);
            //jQuery("#data-county").html(data[0].metadata.county_name);
            //jQuery("#data-time-zone").html(data[0].metadata.time_zone);
          },
          error: function(error) {
            return error;
          }
        });
      }

      function clearAddressData() {
        jQuery("#billing_city").val("");
        jQuery("#billing_state").val("");
        jQuery("#billing_postcode").val("");
        /*
        jQuery("#data-lat").empty();
        jQuery("#data-lon").empty();
        jQuery("#data-county").empty();
        jQuery("#data-time-zone").empty();
        */
      }

      function noSuggestions() {
        var menu = jQuery(".address-menu");
        menu.empty();
        menu.append("<li class='ui-state-disabled'><div>No Suggestions Found</div></li>");
        menu.menu("refresh");
      }

      function buildAddress(suggestion) {
        var whiteSpace = "";
        if (suggestion.secondary || suggestion.entries > 1) {
          if (suggestion.entries > 1) {
            suggestion.secondary += " (" + suggestion.entries + " more entries)";
          }
          whiteSpace = " ";
        }
        var address = suggestion.street_line + whiteSpace + suggestion.secondary + " " + suggestion.city + ", " + suggestion.state + " " + suggestion.zipcode;
        var inputAddress = jQuery("#billing_street_address").val();
        for (var i = 0; i < address.length; i++) {
          var theLettersMatch = typeof inputAddress[i] == "undefined" || address[i].toLowerCase() !== inputAddress[i].toLowerCase();
          if (theLettersMatch) {
            address = [address.slice(0, i), "<b>", address.slice(i)].join("");
            break;
          }
        }
        return address;
      }

      function buildMenu(suggestions) {
        var menu = jQuery(".address-menu");
        menu.empty();
        suggestions.map(function(suggestion) {
          var caret = (suggestion.entries > 1 ? "<span class=\"ui-menu-icon ui-icon ui-icon-caret-1-e\"></span>" : "");
          menu.append("<li><div data-address='" +
            suggestion.street_line + (suggestion.secondary ? " " + suggestion.secondary : "") + ";" +
            suggestion.city + ";" +
            suggestion.state + ";" + 
            suggestion.zipcode + "'>" +
            caret +
            buildAddress(suggestion) + "</b></div></li>");
        });
        menu.menu("refresh");
      }

      jQuery(".address-menu").menu({
        select: function(event, ui) {
          var text = ui.item[0].innerText;
          var address = ui.item[0].childNodes[0].dataset.address.split(";");
          var searchForMoreEntriesText = new RegExp(/(?:\ more\ entries\))/);
          input.val(address[0]);
          jQuery("#billing_city").val(address[1]);
          jQuery("#billing_state").val(address[2]);
          jQuery("#billing_postcode").val(address[3]);
          console.log(address);
          if (text.search(searchForMoreEntriesText) == "-1") {
            jQuery(".address-menu").hide();
            //getSingleAddressData(address);
          } else {
            jQuery("#billing_street_address").val(address[0] + " ");
            var selected = text.replace(" more entries", "");
            selected = selected.replace(",", "");
            getSuggestions(address[0], selected);
          }
        }
      });

      jQuery("#billing_street_address").keyup(function(event) {
        if (timeout) {
            clearTimeout(timeout);
        }
        timeout = setTimeout(function() {
            if (input.val().length > 0 || input.val() === "") clearAddressData();
            if (event.key === "ArrowDown") {
              menu.focus();
              menu.menu("focus", null, menu.menu().find(".ui-menu-item"));
            } else {
              var textInput = input.val();
              if (textInput) {
                menu.show();
                getSuggestions(textInput);
              } else {
                menu.hide();
              }
            }
        }, delay);
      });

      jQuery(".address-menu").css("width", (jQuery("#billing_street_address").width() + 24) + "px")

    });
</script>
<!-- KOUNT PIXEL -->
<iframe width=1 height=1 frameborder=0 scrolling=no src="https://healthyhabits.sublytics.com/pixel/k?conn_id=9&session_id=<?=$_SESSION['kount_session']?>">
<img width=1 height=1 src="https://healthyhabits.sublytics.com/pixel/k?conn_id=9&session_id=<?=$_SESSION['kount_session']?>">
</iframe>
<!-- /KOUNT PIXEL -->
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
