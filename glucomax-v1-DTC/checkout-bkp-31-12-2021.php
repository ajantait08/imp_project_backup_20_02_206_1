<?php include_once 'includes/header.php'; ?>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<meta name="format-detection" content="telephone=no">

<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<![endif]-->
<link href="https://fonts.googleapis.com/css?family=Hind:400,700" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/checkout.css">
<link rel="stylesheet" type="text/css" href="css/popup.css">
<link rel="stylesheet" type="text/css" href="css/flipclock.css">
<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css">
<!--GTM,VWO and HasOffers Tracking Section-->
<?php  include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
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
                <img src="images/logo.png" class="logo" alt="img">
                <img src="images/chk-stps.png" class="chk-stps" alt="img">
            </div>
            <div class="red-bar">
                <p>Your Special 40% OFF Savings with FREE Shipping discount expires in:  <img src="images/clk.png" class="clk" alt="img">
            <span class="count-up" id="time">00.00</span></p>
    
            </div>            
            <div class="pakage-div">
                <div class="pkg-lft">
                    <p class="p1-chk">SELECT YOUR PACKAGE</p>
                    
                    <div class="pkg active link-container-3" id="pkg1">
                        <div class="pkg-top-chk">
                            <p class="p1-pkgchk">Buy 3 Bottles + <span>Get 2 Free</span></p>
                            <p class="p2-pkgchk">Free Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk">
                                <img src="images/btl-5.png" class="btl-5">
                                <div class="save-value"><b>you save</b><em>$210</em></div>
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">5 Month Supply</p>
                                    <p class="retail">RETAIL <del>$400.00</del></p>
                                    <p class="price">TODAYS PRICE $189.95</p>
                                    <p class="p5-pkgchk">$37.99<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg1"><img src="images/select-act.png"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pkg link-container-5" id="pkg2">
                        <div class="pkg-top-chk">
                            <p class="p1-pkgchk">Buy 2 Bottles + <span>Get 1 Free</span></p>
                            <p class="p2-pkgchk">Free Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk">
                                <img src="images/btl-3.png" class="btl-5">
                                <div class="save-value"><b>you save</b><em>$110</em></div>
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">3 Month Supply</p>
                                    <p class="retail">RETAIL <del>$240.00</del></p>
                                    <p class="price">TODAYS PRICE $129.99</p>
                                    <p class="p5-pkgchk">$43.33<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg2"><img src="images/select.png"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pkg link-container-1" id="pkg3">
                        <div class="pkg-top-chk">
                            <p class="p1-pkgchk">Buy 1 Bottle</p>
                            <p class="p2-pkgchk">Free Shipping</p>
                        </div>
                        <div class="pkg-btm-chk">
                            <div class="pkg-prod-chk">
                                <img src="images/btl-1.png" class="btl-5">
                                <div class="save-value"><b>you save</b><em>$30</em></div>
                            </div>
                            <div class="pkg-prc-chk">
                                <div class="pkg-prcin-chk">
                                    <p class="p4-pkgchk">1 Month Supply</p>
                                    <p class="retail">RETAIL <del>$80.00</del></p>
                                    <p class="price">TODAYS PRICE $49.95</p>
                                    <p class="p5-pkgchk">$49.95<sub>/each</sub></p>
                                    <div class="btn-div-chk" id="btn-pkg3"><img src="images/select.png"></div>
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
                            <div id="yourprice" style="color: white; font-weight: 700; margin-top: 10px; font-family: 'Open Sans', sans-serif;">Your Price: $189.95</div>

                            <div class="sschoose">
                                <div class="onetime-sec">
                                    
                                    <label id="subLabel1">
                                        <input type="radio" id="oneTime" name="one-time" value="yes" checked="checked">
                                        <img src="images/checked-sub.png" width="15">
                                    </label>
                                    <p class="sschoose-title"><strong>One time purchase</strong></p>
                                </div>

                                <div class="subs-sec">
                                    <label id="subLabel2"> 
                                        <input type="radio" id="subscribe"  name="subscribeAndSave" value="yes">
                                        <img src="images/unchecked-sub.png" width="15">
                                    </label>
                                    <p class="sschoose-title"><strong>Subscribe & Save 25%</strong></p>
                                    <p id="sub-details">
                                        Subscription - 5 month supply $142.46 billed every 5 months. 365 day satisfaction guarantee. Cancel anytime.
                                    </p>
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
                                    <input type="text" id="billing_street_address" name="billing_street_address">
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

<script type="text/javascript" src="js/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="js/bookmarkscroll.js"></script>
<script type="text/javascript" src="js/flipclock.js"></script>
<script type="text/javascript" src="js/jquery.fancybox.js"></script>

<script type="text/javascript">

	var clock = $('.clock').FlipClock(600, {
		countdown: true
	});

	jQuery(document).ready(function() {
		 
		jQuery('.fancybox').fancybox();
		 
		jQuery('#btn-pkg1').html('<img src="images/select-act.png">');
		jQuery('#btn-pkg2, #btn-pkg3').html('<img src="images/select.png">');
				
		jQuery('#pkg1').click(function()
        {
            if (jQuery("#subscribe").is(":checked")) 
            {
                jQuery('#custom_product_type').val('J');
                jQuery("#pkg2, #pkg3").removeClass('active');
                jQuery("#pkg1").addClass('active');
                jQuery('#btn-pkg1').html('<img src="images/select-act.png">');
                jQuery('#btn-pkg2, #btn-pkg3').html('<img src="images/select.png">');
                jQuery('#yourprice').html('Your Price: $142.46');
                jQuery('#custom_action').val('');
            } 
            else 
            {
    			jQuery("#pkg2, #pkg3").removeClass('active');
    		  	jQuery("#pkg1").addClass('active');
    			jQuery('#btn-pkg1').html('<img src="images/select-act.png">');
    			jQuery('#btn-pkg2, #btn-pkg3').html('<img src="images/select.png">');
    			jQuery('#yourprice').html('Your Price: $189.95');
                jQuery('#custom_product_type').val('C');
                jQuery('#custom_action').val('');
           }

           jQuery('p#sub-details').html('Subscription - 5 month supply $142.46 billed every 5 months. 365 day satisfaction guarantee. Cancel anytime.');
        });	
			 
		jQuery('#pkg2').click(function(){
            
            if (jQuery("#subscribe").is(":checked")) {
                console.log("enter in if con");
                jQuery('#custom_product_type').val('K');
                jQuery("#pkg3, #pkg1").removeClass('active');
                jQuery("#pkg2").addClass('active');
                jQuery('#btn-pkg2').html('<img src="images/select-act.png">');
                jQuery('#btn-pkg3, #btn-pkg1').html('<img src="images/select.png">');
                jQuery('#yourprice').html('Your Price: $97.49');
                jQuery('#custom_action').val('');
            } else {
                console.log("enter in else con");
                jQuery("#pkg3, #pkg1").removeClass('active');
                jQuery("#pkg2").addClass('active');
                jQuery('#btn-pkg2').html('<img src="images/select-act.png">');
                jQuery('#btn-pkg3, #btn-pkg1').html('<img src="images/select.png">');
                jQuery('#yourprice').html('Your Price: $129.99');
                jQuery('#custom_product_type').val('B');
                jQuery('#custom_action').val('');

            }

            jQuery('p#sub-details').html('Subscription - 3 month supply $97.49 billed every 3 months. 365 day satisfaction guarantee. Cancel anytime.');
			
        });	
			 
		jQuery('#pkg3').click(function() {

            if (jQuery("#subscribe").is(":checked")) {
                //jQuery('#custom_product_type').val('L');

                jQuery("#pkg1, #pkg2").removeClass('active');
                jQuery("#pkg3").addClass('active');
                jQuery('#btn-pkg3').html('<img src="images/select-act.png">');
                jQuery('#btn-pkg1, #btn-pkg2').html('<img src="images/select.png">');
                
                if (window.discountActive) {
                    jQuery("#pkg3 .price").html('TODAYS PRICE $25');
                    jQuery("#pkg3 .p5-pkgchk").html('$25<sub>/each</sub>');

                    jQuery('#yourprice').html('Your Price: $25');
                    if (localStorage.getItem("discountset") == "1") {
                        jQuery('#custom_product_type').val('M');
                    } else {
                        jQuery('#custom_product_type').val('I');
                    }
                    
                    jQuery('#custom_action').val('shave');
                } else {
                    jQuery('#yourprice').html('Your Price: $37.46');
                    jQuery('#custom_product_type').val('L');
                    jQuery('#custom_action').val('');
                }

            } else {
    			jQuery("#pkg1, #pkg2").removeClass('active');
    		  	jQuery("#pkg3").addClass('active');
    			jQuery('#btn-pkg3').html('<img src="images/select-act.png">');
                jQuery('#btn-pkg1, #btn-pkg2').html('<img src="images/select.png">');
                
                if (window.discountActive) {
                    jQuery("#pkg3 .price").html('TODAYS PRICE $25');
                    jQuery("#pkg3 .p5-pkgchk").html('$25<sub>/each</sub>');

                    jQuery('#yourprice').html('Your Price: $25');
                    jQuery('#custom_product_type').val('I');
                    jQuery('#custom_action').val('shave');
                } else {
                    jQuery('#yourprice').html('Your Price: $49.95');
                    jQuery('#custom_product_type').val('A');
                    jQuery('#custom_action').val('');
                }
            }

            jQuery('p#sub-details').html('Subscription - 1 month supply $37.46. 365 day satisfaction guarantee. Cancel anytime.');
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
    //....subscription checkbox part...
    jQuery("#oneTime, #subscribe").click(function() {
        var divClicked = jQuery(this);

           jQuery(this).attr('checked', 'checked');
           jQuery("#oneTime, #subscribe").not(divClicked).removeAttr( "checked" );

            if (jQuery("#oneTime").is(":checked")) { 
                //5 bottle
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$37.99<sub>/each</sub>");
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $189.95");
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$210</em>");

                //3 bottle
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$43.33<sub>/each</sub>");
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $129.99");
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$110</em>");

                //1 bottle
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$49.95<sub>/each</sub>");
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $49.95");
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$30</em>");


                
                jQuery("#subLabel1 img").attr("src", "images/checked-sub.png");
                jQuery("#subLabel2 img").attr("src", "images/unchecked-sub.png");


                if (jQuery("#pkg1").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $189.95");
                  jQuery('#custom_product_type').val('C');
                }
                if (jQuery("#pkg2").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $129.99");
                  jQuery('#custom_product_type').val('B');
                }
                if (jQuery("#pkg3").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $49.95");
                  jQuery('#custom_product_type').val('A');
                }

            } else if (jQuery("#subscribe").is(":checked")) {
                //5 bottle
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$28.49<sub>/each</sub>");
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $142.46");
                jQuery(".link-container-3 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$258</em>");

                //3 bottle
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$32.50<sub>/each</sub>");
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $97.49");
                jQuery(".link-container-5 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$143</em>");

                //1 bottle
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prc-chk .p5-pkgchk").html("$37.46<sub>/each</sub>");
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prc-chk .price").html("TODAYS PRICE $37.46");
                jQuery(".link-container-1 .pkg-btm-chk .pkg-prod-chk .save-value").html("<b>you save</b><em>$43</em>");

                if (jQuery("#pkg1").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $142.46");
                  jQuery('#custom_product_type').val('J');
                }
                if (jQuery("#pkg2").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $97.49");
                  jQuery('#custom_product_type').val('K');
                }
                if (jQuery("#pkg3").hasClass("active")) {
                  jQuery("#yourprice").html("Your Price: $37.46");
                  jQuery('#custom_product_type').val('L');
                }

                jQuery("#subLabel1 img").attr("src", "images/unchecked-sub.png");
                jQuery("#subLabel2 img").attr("src", "images/checked-sub.png");
            }

           
        });

	
</script>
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

<?php /*include_once 'includes/popups.php';*/ ?>
<?php include 'includes/footer.php'; ?>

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

    };
});
</script>

</body>
</html>
