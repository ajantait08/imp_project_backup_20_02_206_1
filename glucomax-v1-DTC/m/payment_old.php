<?php include("inc/top.php");
//Kount session identifier
if(!isset($_SESSION['kount_session'])){
    $_SESSION['kount_session'] = str_replace('.', '', microtime(true));
}
if(!isset($_SESSION['selected_product'])){
    $_SESSION['selected_product'] = 'C';
}
$selected_product=(!empty($_GET['product']))?$_GET['product']:$_SESSION['selected_product'];

global $pid;
if(isset($_GET["product"]) && $_GET['product'] != ''){
	$pid = $_GET["product"];
}

function removeqsvar($url, $varname) {
    list($urlpart, $qspart) = array_pad(explode('?', $url), 2, '');
    parse_str($qspart, $qsvars);
    unset($qsvars[$varname]);
    $newqs = http_build_query($qsvars);
    return $urlpart . '?' . $newqs;
}

$go_back_url = removeqsvar("info-select.php?".$_SERVER['QUERY_STRING'], "product");

?>

<link href="css/inner.css" rel="stylesheet" type="text/css">
<link href="fonts/fonts.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
<?php include $_SERVER['DOCUMENT_ROOT'] . "/shared_bsd/vwo.php"; ?>
<?php
//session variables for tracking only
if(!isset($_SESSION['MOBILE_PAGE_VARIABLES_SET'])){
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 3;
}
if($_SESSION['MOBILE_PAGE_VARIABLES_SET'] == 3){
    $_SESSION['PREVIOUS_PAGE_STEP']=($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME);
    if(STEP1_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
    $_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
    }
    else{
        $_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
        $_SESSION['PAGE_STAGE_NO'] = 1;
        $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
    }
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 4;
}
echo " <script>dataLayer=[{
       'parentProduct' : '".STEP1_PRODUCT_NAME."',
       'funnel': '".FUNNEL."/m',
       'previousFunnelStep': 'STEP ".$_SESSION['PREVIOUS_PAGE_STEP']."',
       'currentFunnelStep': 'STEP ".($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME)."'
     }]</script>";
$_SESSION['PREVIOUS_PAGE_STEP']=($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME);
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
<div id="loading" class="loading-bg" style="display:none;">
  <div class="loading-bar">
      <h2>Processing, one moment please…</h2>
  </div>
</div>

<form method="post" action='<?php  echo $_SERVER['PHP_SELF'];  ?>' id="checkout-form" name="opt_in_form" accept-charset='ISO-8859-1' enctype='application/x-www-form-urlencoded;charset=ISO-8859-1'>
<div class="container">
    <img src="images/cp-logo.png" alt="" class="innr-logo">
      <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
    <p class="approved-txt"><b><span>APPROVED!</span> Free Bottle Packages Confirmed</b> Limited supply available as of <span class="txt-red"><?php echo date("l, m/d/Y"); ?>.</span> We currently have product <span class="txt-bld">in stock</span> and ready to ship within 24 hours. <br> Sell Out Risk: <span class="txt-red">HIGH</span></p>

    <p class="innr-hdg">ENTER YOUR PAYMENT INFORMATION</p>
    <div <?php if($pid == 'C'){ ?> style="display:block;" <?php }else{ ?> style="display:none;" <?php } ?>>
        <script type="text/javascript">
            
        </script>
        <div class="smrhding">
            <p>Order Summary</p>     
        </div>
        <div id="odrsmry">
            <div class="detailbox">
                <div class="lftbox">
                    <img src="images/con-pro6.png" alt="" class="lftbtl">
                    <div class="save-value">
                        <b>you save</b><em class="svl">$280</em>
                    </div>
                </div>
                <div class="rgtbox">
                	<a href="<?=$go_back_url?>" class="cp-button">Change Package</a>
                <ul class="rgtlist1">

                   <li class="borderb0"><span>StrictionD</span><br>
                  BEST VALUE - BUY 3 + 3 FREE </li>

                  <li>
                        <div class="sschoose">
                           <div class="sschoose-inner">
                              <div class="onetime-sec">
                                 <label id="subLabel1">
                                    <input type="checkbox" id="oneTime" name="one-time" value="yes" >
                                    <!-- <img src="images/checked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>One time purchase</strong></p>
                              </div>
                              <div class="subs-sec">
                                 <label id="subLabel2">
                                    <input type="checkbox" id="subscribe"  name="subscribeAndSave" value="yes" checked="checked" class="C">
                                    <!-- <img src="images/unchecked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>Subscribe & Save </strong> <span>- SAVE 25%</span></p>
                              </div>
                           </div>
                           <p class="subscription-txt">
                           </p>
                           <img src="images/red-arrow-pointing.png" class="red-arw-icon">
                        </div>
                    </li>

                </ul>  
                   
                <ul class="rgtlist2">
                   <li>Subtotal:</li>
                   <li id="bsub">$199.95</li>
                   <li>S&H: </li>
                   <li>$0.00</li>
                   <li>TOTAL</li>
                   <li id="ttlval">$199.95</li>
                </ul>
                
            </div>
                <img src="images/post.jpg">
            </div> 
        </div>
    </div>
    
    <div <?php if($pid == 'B'){ ?> style="display:block;" <?php }else{ ?> style="display:none;" <?php } ?>>


        <div class="smrhding">
            <p>Order Summary</p>     
        </div>
        <div id="odrsmry2">
            <div class="detailbox">
                <div class="lftbox">
                    <img src="images/con-pro3.png" alt="" class="lftbtl">
                    <div class="save-value">
                        <b>you save</b><em class="svl">$100</em>
                    </div>
                </div>
                <div class="rgtbox">
                	<a href="<?=$go_back_url?>" class="cp-button">Change Package</a>
                    <ul class="rgtlist1">
                       <li class="borderb0"><span>StrictionD</span><br>
                      MOST POPULAR - BUY 2 + 1 FREE </li>
                      <li>
                        <div class="sschoose">
                           <div class="sschoose-inner">
                              <div class="onetime-sec">
                                 <label id="subLabel1">
                                    <input type="checkbox" id="oneTime1" name="one-time" value="yes" >
                                    <!-- <img src="images/checked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>One time purchase</strong></p>
                              </div>
                              <div class="subs-sec">
                                 <label id="subLabel2">
                                    <input type="checkbox" id="subscribe1"  name="subscribeAndSave" value="yes" checked="checked" class="B">
                                    <!-- <img src="images/unchecked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>Subscribe & Save </strong> <span>- SAVE 25%</span></p>
                              </div>
                           </div>
                           <p class="subscription-txt">
                           </p>
                           <img src="images/red-arrow-pointing.png" class="red-arw-icon">
                        </div>
                    </li>
                    </ul>  
                       
                    <ul class="rgtlist2">
                       <li>Subtotal:</li>
                       <li id="bsub1">$139.90</li>
                       <li>S&H: </li>
                       <li>$0.00</li>
                       <li>TOTAL</li>
                       <li id="ttlval1">$139.90</li>
                    </ul>
                    
                </div>
                <img src="images/post.jpg">
            </div> 
        </div>
    </div>
    
    <div <?php if($pid == 'A'){ ?> style="display:block;" <?php }else{ ?> style="display:none;" <?php } ?>>
        <div class="smrhding">
            <p>Order Summary</p>     
        </div>
        <div id="odrsmry3">
            <div class="detailbox">
                <div class="lftbox">
                    <img src="images/con-pro1.png" alt="" class="lftbtl">
                    <div class="save-value">
                        <b>you save</b><em class="svl">$10</em>
                    </div>
                </div>
                <div class="rgtbox">
                	<a href="<?=$go_back_url?>" class="cp-button">Change Package</a>
                    <ul class="rgtlist1">
                       <li class="borderb0"><span>StrictionD</span><br>
                      Buy 1 Bottle </li>
                      <li>
                        <div class="sschoose">
                           <div class="sschoose-inner">
                              <div class="onetime-sec">
                                 <label id="subLabel1">
                                    <input type="checkbox" id="oneTime2" name="one-time" value="yes" >
                                    <!-- <img src="images/checked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>One time purchase</strong></p>
                              </div>
                              <div class="subs-sec">
                                 <label id="subLabel2">
                                    <input type="checkbox" id="subscribe2"  name="subscribeAndSave" value="yes" checked="checked" class="A">
                                    <!-- <img src="images/unchecked-sub.png" width="15"> -->
                                 </label>
                                 <p class="sschoose-title"><strong>Subscribe & Save </strong> <span>- SAVE 25%</span></p>
                              </div>
                           </div>
                           <p class="subscription-txt">
                           </p>
                           <img src="images/red-arrow-pointing.png" class="red-arw-icon">
                        </div>
                    </li>
                    </ul>  
                       
                    <ul class="rgtlist2">
                       <li>Subtotal:</li>
                       <li id="bsub2">$69.95</li>
                       <li>S&H: </li>
                       <li class="shipping_cost">$9.95</li>
                       <li>TOTAL</li>
                       <li id="ttlval2">$79.90</li>
                    </ul>
                    
                </div>
                <img src="images/post.jpg">
            </div> 
        </div>
    </div>
    
    <div class="clearfix"></div>
      
    <div class="trialfrmmid">

        <div class="sameas">             	            
            <p> Is your billing address the same as this shipping address?</p>
            <p>
    <input id="radioOne" type="radio" name="billingSameAsShipping" value="yes" checked="">&nbsp;Yes
    <input id="radioTwo" type="radio" name="billingSameAsShipping" value="no">&nbsp;No
</p>

            <img src="images/cards.png" alt="" class="card"> 
<?php  if (isset($_GET['error'])){ ?><p id="error" style="text-align:center;color:#f00"><?php  echo base64_decode($_GET['error']); ?></p><?php } ?>
        </div> 

        <div class="clearall"></div>
        <div style="display:none" id="billingDiv">
            <div class="frmelmnts2">
                <label>Address:</label>
                <input type="text" name="billing_street_address" id="billing_street_address" placeholder="">
            </div>
            <div class="clearfix"></div>
            <div class="frmelmnts2">
                <label>City:</label>
                <input type="text" name="billing_city" id="billing_city" placeholder="">
            </div>
            <div class="clearfix"></div>
            <div class="frmelmnts2" >
                <label>State:</label>
                <select name="billing_state" id="billing_state">
                    <option value="" onClick=""></option>
                    <option value='AL' onclick=''  >Alabama (AL)</option>
                    <option value='AK' onclick=''  >Alaska (AK)</option>
                    <option value='AS' onclick=''  >American Samoa (AS)</option>
                    <option value='AZ' onclick=''  >Arizona (AZ)</option>
                    <option value='AR' onclick=''  >Arkansas (AR)</option>
                    <option value='AE-A' onclick=''  >Armed Forces Africa (AE)</option>
                    <option value='AA' onclick=''  >Armed Forces Americas (AA)</option>
                    <option value='AE-C' onclick=''  >Armed Forces Canada (AE)</option>
                    <option value='AE-E' onclick=''  >Armed Forces Europe (AE)</option>
                    <option value='AE-M' onclick=''  >Armed Forces Middle East (AE)</option>
                    <option value='AP' onclick=''  >Armed Forces Pacific (AP)</option>
                    <option value='CA' onclick=''  >California (CA)</option>
                    <option value='CO' onclick=''  >Colorado (CO)</option>
                    <option value='CT' onclick=''  >Connecticut (CT)</option>
                    <option value='DE' onclick=''  >Delaware (DE)</option>
                    <option value='DC' onclick=''  >District of Columbia (DC)</option>
                    <option value='FM' onclick=''  >Federated States of Micronesia (FM)</option>
                    <option value='FL' onclick=''  >Florida (FL)</option>
                    <option value='GA' onclick=''  >Georgia (GA)</option>
                    <option value='GU' onclick=''  >Guam (GU)</option>
                    <option value='HI' onclick=''  >Hawaii (HI)</option>
                    <option value='ID' onclick=''  >Idaho (ID)</option>
                    <option value='IL' onclick=''  >Illinois (IL)</option>
                    <option value='IN' onclick=''  >Indiana (IN)</option>
                    <option value='IA' onclick=''  >Iowa (IA)</option>
                    <option value='KS' onclick=''  >Kansas (KS)</option>
                    <option value='KY' onclick=''  >Kentucky (KY)</option>
                    <option value='LA' onclick=''  >Louisiana (LA)</option>
                    <option value='ME' onclick=''  >Maine (ME)</option>
                    <option value='MD' onclick=''  >Maryland (MD)</option>
                    <option value='MA' onclick=''  >Massachusetts (MA)</option>
                    <option value='MI' onclick=''  >Michigan (MI)</option>
                    <option value='MN' onclick=''  >Minnesota (MN)</option>
                    <option value='MS' onclick=''  >Mississippi (MS)</option>
                    <option value='MO' onclick=''  >Missouri (MO)</option>
                    <option value='MT' onclick=''  >Montana (MT)</option>
                    <option value='NE' onclick=''  >Nebraska (NE)</option>
                    <option value='NV' onclick=''  >Nevada (NV)</option>
                    <option value='NH' onclick=''  >New Hampshire (NH)</option>
                    <option value='NJ' onclick=''  >New Jersey (NJ)</option>
                    <option value='NM' onclick=''  >New Mexico (NM)</option>
                    <option value='NY' onclick=''  >New York (NY)</option>
                    <option value='NC' onclick=''  >North Carolina (NC)</option>
                    <option value='ND' onclick=''  >North Dakota (ND)</option>
                    <option value='MP' onclick=''  >Northern Mariana Islands (MP)</option>
                    <option value='OH' onclick=''  >Ohio (OH)</option>
                    <option value='OK' onclick=''  >Oklahoma (OK)</option>
                    <option value='OR' onclick=''  >Oregon (OR)</option>
                    <option value='PA' onclick=''  >Pennsylvania (PA)</option>
                    <option value='PR' onclick=''  >Puerto Rico (PR)</option>
                    <option value='MH' onclick=''  >Republic of Marshall Islands (MH)</option>
                    <option value='RI' onclick=''  >Rhode Island (RI)</option>
                    <option value='SC' onclick=''  >South Carolina (SC)</option>
                    <option value='SD' onclick=''  >South Dakota (SD)</option>
                    <option value='TN' onclick=''  >Tennessee (TN)</option>
                    <option value='TX' onclick=''  >Texas (TX)</option>
                    <option value='UT' onclick=''  >Utah (UT)</option>
                    <option value='VT' onclick=''  >Vermont (VT)</option>
                    <option value='VI' onclick=''  >Virgin Islands of the U.S. (VI)</option>
                    <option value='VA' onclick=''  >Virginia (VA)</option>
                    <option value='WA' onclick=''  >Washington (WA)</option>
                    <option value='WV' onclick=''  >West Virginia (WV)</option>
                    <option value='WI' onclick=''  >Wisconsin (WI)</option>
                    <option value='WY' onclick=''  >Wyoming (WY)</option>
                </select>
            </div>
            <div class="clearfix"></div>
            <div class="frmelmnts2">
                <label>Zip:</label>
                <input type="text" id="billing_postcode" name="billing_postcode">
            </div>
        </div> 

        <div class="clearfix"></div>
        <div style="display:block;" id="cardDiv">
            <div class="frmelmnts2">
                <label>Card Type</label>
                  <select name="cc_type" id="cc_type">
                    <option selected value="">Please Select</option>
                    <option value="master">Master Card</option>
                    <option value="visa">Visa</option>
                    <option value="discover">Discover</option>
                    <option value="amex">American Express</option>
                  </select>
            </div>
            <div class="frmelmnts2">
                <label> Card Number </label>
                <input type="tel" name="cc_number" id="cc_number" >
            </div>
            <div class="clearfix"></div>
            <div class="frmelmnts2">
                <label>Expiry Date</label>
                <select class="short" id="fields_expmonth" name="fields_expmonth" onchange="update_expire();">
                    <option selected="" value="">Month</option>
                    <option value="01">(01) January</option>
                    <option value="02">(02) February</option>
                    <option value="03">(03) March</option>
                    <option value="04">(04) April</option>
                    <option value="05">(05) May</option>
                    <option value="06">(06) June</option>
                    <option value="07">(07) July</option>
                    <option value="08">(08) August</option>
                    <option value="09">(09) September</option>
                    <option value="10">(10) October</option>
                    <option value="11">(11) November</option>
                    <option value="12">(12) December</option>
                </select>
                <select class="short2" id="fields_expyear" name="fields_expyear" onchange="update_expire();">
                    <option value="" selected>Year</option>
                    <?php for($i = date("Y"); $i < date("Y") + 10;$i++) { ?>
                      <option value="<?php echo $i - 2000 ?>"><?php echo $i; ?></option>
                      <?php } ?>
                </select>
            </div>
            <div class="clearfix"></div>
            <div class="frmelmnts2">
                <label>CVV </label>
                <input type="tel" class="short" name="cc_cvv" id="cc_cvv" placeholder="CVV">
                <img src="images/cvv.png" alt="" class="cvv" />
            </div>
        </div>

    </div>

    <div class="clearall"></div>
    <div class="shpbtm">
        <img src="images/scr-img.png" alt="">
        <a href="javascript:void(0)" id="checkout-buy" ><img src="images/pay-btn.png" alt="" class="ship-btn pulse"></a>
        <img src="images/loogs.png" alt="" class="loogs">
    </div>
    <p class="seal"><img src="images/seal.png" alt=""><span>YOU'RE PROTECTED BY OUR
365-DAY SATISFACTION GUARANTEE!</span><br>Simply put, if you don’t see the results you wish for, send us an email or give us a call within the next 365 days and we will return everything you paid. We will even let you keep your product as our way of saying thank you for trying. That's how confident we are in the quality of our products.</p>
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
    <input type="hidden" name="pro" id="pro" value="<?php  if(isset($_GET['pro']))echo $_GET['pro']; ?>" />
    <?php  if(isset($_GET['d'])&&$_GET['d']==true){ ?>
    <input type="hidden" name="isDecline" id="isDecline" value="<?php  echo $_GET['d']; ?>" />
    <?php  } ?>
    <input type="hidden" name="sis" id="sis" value="off" />
    <input type="hidden" id="cc_expires" name="cc_expires" value="" />
    <input type="hidden" id="custom_product_type" name="custom_product_type" value="<?=$selected_product?>" />
    <input type="hidden" id="custom_action" name="custom_action" value="<?php echo ($selected_product == "E") ? "shave" : "" ?>" />
    <input type="hidden" name="order_offer_shipping_custom_price" id="shipping_custom_price" value="<?= $pid == 'A'?9.95:''?>" />
    <input type='hidden' id='hasFormSubmitted' value='' />
    <input type="hidden" id="mystep" name="mystep" value="1" />
    <!-- kount session identifier needed in LL-->
    <input type="hidden" name="sessionId" value="<?=$_SESSION['kount_session']?>" />
</form>

<?php include("inc/bottom.php"); ?>
<script type="text/javascript" src="js/payment.js"></script>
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
    //......
    var urlParams = new URLSearchParams(window.location.search);
    var productval = urlParams.get('product');
    console.log(productval);
    jQuery("#oneTime, #subscribe").click(function() {
        var divClicked = jQuery(this);
           jQuery("#oneTime, #subscribe").not(divClicked).removeAttr( "checked" );
        

           jQuery(this).attr('checked', 'checked');
          if (jQuery("#oneTime").is(":checked")) {
            jQuery("#bsub").html("$199.95");
            jQuery("#ttlval").html("$199.95");
            jQuery(".svl").html("$280");
            jQuery(".subscription-txt").html('');


             if( productval == 'C' ) {
                //6 bottle
                jQuery('#custom_product_type').val('C');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('B');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('A');
                
             }

          } else if (jQuery("#subscribe").is(":checked")) {
            jQuery("#bsub").html("$149.96");
            jQuery("#ttlval").html("$149.96");
            jQuery(".svl").html("$330");

            jQuery(".subscription-txt").html('<em>Subscription - 6 month supply $149.96 billed every 6 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b></em>');

             if( productval == 'C' ) {
                //6 bottle
                jQuery('#custom_product_type').val('J');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('K');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('L');
                
             }
          }

    });
    //...........
    jQuery("#oneTime1, #subscribe1").click(function() {
        var divClicked = jQuery(this);

           jQuery("#oneTime1, #subscribe1").not(divClicked).removeAttr( "checked" );
        
           jQuery(this).attr('checked', 'checked');
          if (jQuery("#oneTime1").is(":checked")) {
            jQuery("#bsub1").html("$139.90");
            jQuery("#ttlval1").html("$139.90");
            jQuery(".svl").html("$100");

            jQuery(".subscription-txt").html('');


             if( productval == 'C' ) {
                //6 bottle
                jQuery('#custom_product_type').val('C');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('B');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('A');
                
             }

          } else if (jQuery("#subscribe1").is(":checked")) {
              jQuery("#bsub1").html("$104.93");
              jQuery("#ttlval1").html("$104.93");
              jQuery(".svl").html("$135");

            jQuery(".subscription-txt").html('<em>Subscription - 3 month supply $104.93 billed every 3 months. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b></em>');

             if( productval == 'C' ) {
                //6 bottle
                jQuery('#custom_product_type').val('J');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('K');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('L');
                
             }
          }

    });
    //............
    jQuery("#oneTime2, #subscribe2").click(function() {
           var divClicked = jQuery(this);
           jQuery("#oneTime2, #subscribe2").not(divClicked).removeAttr( "checked" );
           
           jQuery(this).attr('checked', 'checked');
          if (jQuery("#oneTime2").is(":checked")) {
            jQuery("#bsub2").html("$69.95");
            jQuery("#ttlval2").html("$79.90");
            jQuery("#save_text").removeClass("save-value");
            jQuery(".svl").html("$10");
            jQuery(".shipping_cost").text('$9.95');
            jQuery("#shipping_custom_price").val(9.95);

            jQuery(".subscription-txt").html('');


             if(productval == 'C') {
                //6 bottle
                jQuery('#custom_product_type').val('C');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('B');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('A');
                
             }

          } else if (jQuery("#subscribe2").is(":checked")) {

            jQuery("#bsub2").html("$52.46");
            jQuery("#ttlval2").html("$52.46");
            jQuery("#save_text").addClass("save-value");
            jQuery(".svl").html("$27");
            jQuery("#shipping_custom_price").val("");
            jQuery(".shipping_cost").text('$0.00');

            jQuery(".subscription-txt").html('<em>Subscription - 1 month supply $52.46 billed every 1 month. 365 day satisfaction guarantee. Cancel anytime. <b>BEST VALUE!</b></em>');

            
             if( productval == 'C' ) {
                //5 bottle
                jQuery('#custom_product_type').val('J');

             } else if(productval == 'B'){
                //3 bottle
                jQuery('#custom_product_type').val('K');

             } else if(productval == 'A'){
                //1 bottle
                jQuery('#custom_product_type').val('L');
                
             }
          }
    });

    // SS prechecked...
    jQuery('.' + productval).triggerHandler('click');
    });
</script>
<script type="text/javascript">
function update_expire()
{
   var month = document.getElementById("fields_expmonth");
   var month_value = month.options[month.selectedIndex].value;
   var year = document.getElementById("fields_expyear");
   var year_value = year.options[year.selectedIndex].value;
   if ((month_value != '' ) && (year_value != ''))
   {
      document.getElementById('cc_expires').value = month_value +  year_value;
   }
   else
   {
      document.getElementById('cc_expires').value = '';
   }
}
	jQuery(document).ready(function(){

	jQuery("#radioOne").click(function(){
		jQuery("#billingDiv").slideUp("slow");
	});

    jQuery("#radioTwo").click(function(){
        jQuery("#billingDiv").slideDown("slow");
    });


	jQuery(".smrhding").click(function(){
		jQuery("#odrsmry,#odrsmry2,#odrsmry3").slideToggle();
		if (jQuery(".smrhding").hasClass("rotate")) {
			jQuery(".smrhding").removeClass("rotate");
		}
		else{
			jQuery(".smrhding").addClass("rotate");
		}
	});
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
