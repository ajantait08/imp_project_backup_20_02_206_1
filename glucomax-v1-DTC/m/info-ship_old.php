<?php include("inc/top.php"); ?>

<link href="css/inner.css" rel="stylesheet" type="text/css">
<link href="fonts/fonts.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="../css/jquery-ui.min.css">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
//session variables for tracking only
if(!isset($_SESSION['MOBILE_PAGE_VARIABLES_SET'])){
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 1;
}
if($_SESSION['MOBILE_PAGE_VARIABLES_SET'] == 1){
    $_SESSION['PREVIOUS_PAGE_STEP']=($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME);

    if(STEP1_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
    $_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
    }
    else{
        $_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
        $_SESSION['PAGE_STAGE_NO'] = 1;
        $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
    }
    $_SESSION['MOBILE_PAGE_VARIABLES_SET'] = 2;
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
<div class="container">
    <img src="images/cp-logo.png" alt="" class="innr-logo">
     <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
    <p class="innr-hdg">VERIFY YOUR SHIPPING INFO</p>
    <form id="shipping-form" method="post" name="opt_in_form">
    <div class="trialfrmmid">
        <div class="frmelmnts1">																					
            <label>First Name&#58;</label>
            <input type="text" id="fields_fname" name="fields_fname" >
        </div>        
        <div class="frmelmnts3">
            <label>Last Name&#58;</label>
            <input type="text" id="fields_lname" name="fields_lname" >
        </div>       	        						
        <div class="frmelmnts2">
            <label>Address&#58;</label>
            <input type="text" id="fields_address1" name="fields_address1">
            <ul class="address-menu" style="display:none;"></ul>
        </div>
        <div class="frmelmnts2">
            <label>Zip&#58;</label>
            <input type="text" id="fields_zip" name="fields_zip">
        </div>
        <div class="frmelmnts2">
            <label>City&#58;</label>
            <input type="text" id="fields_city" name="fields_city">
        </div>          
        <div class="frmelmnts2">																					
            <label>State&#58;</label>
            <select style="width: 99%;" name="fields_state" id="fields_state">
                <option value="" onClick="">Select State</option>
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
        <div class="frmelmnts2">
            <label>Phone Number&#58;</label>
            <input type="tel" id="fields_phone" name="fields_phone" >
        </div>	
        <div class="frmelmnts2">
            <label>E-mail&#58;</label>						
            <input type="text" id="fields_email" name="fields_email"  >
        </div>
    </div>	
    <div class="clearall"></div> 
    <div class="shpbtm"> 
        <img src="images/scr-img.png" alt="">           	
        <a href="javascript:void(0);" id="shipping-buy" class="ship-btn pulse"><img src="images/ship-btn.png" alt="" /></a>
        <img src="images/loogs.png" alt="" class="loogs"> 
    </div>
        <input type='hidden' name = 'mystep' value='prospect' />
        <input type='hidden' name = 'next_step' value='info-select' />
        <!-- <input type="hidden" name="funnel_type" value="order created from: SD-V2M" /> -->
        <input type="hidden" name="funnel_type" value="order created from: SD-V2M" />
        <input type='hidden' id='campaign_id' name='campaign_id' value='<?php echo STEP1_CAMPAIGN_ID_USA; ?>' />
        <!-- <input type="hidden" id="discount_active" name="discount_active" value="<?=($_SESSION['FREE_SHIPPING_ACTIVATED']==true)?"1":"0";?>" /> -->
        <input type="hidden" name="hasFormSubmitted" id="hasFormSubmitted" value="" />
        <?php
           foreach($_GET as $key => $value) {
              echo "<input type='hidden' name='".strtoupper(safeRequest($key))."' value='".safeRequest($_GET[$key])."'>";
              echo "<input type='hidden' name='".safeRequest($key)."' value='".safeRequest($_GET[$key])."'>";
           }
        ?>

    </form>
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
    jQuery('#fields_email').change(function(){
      jQuery.ajax('../includes/prospect_list.php?name=' + jQuery('#fields_fname').val() + ' ' + jQuery('#fields_lname').val() + '&email=' + jQuery('#fields_email').val());
    });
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

<script type="text/javascript" src="js/lib/colorbox-1.6.3.js"></script>
<script type="text/javascript" src="js/lib/jquery-ui-1.13.2.min.js"></script>
<script type="text/javascript" src="js/index.js"></script>

<script type="text/javascript">

  jQuery(document).ready(function(){
    var timeout;
    var delay = 1000;

    jQuery(function() {

      var menu = jQuery(".address-menu");
      var input = jQuery("#fields_address1");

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
            jQuery("#fields_zip").val(data[0].components.zipcode);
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
        jQuery("#fields_city").val("");
        jQuery("#fields_state").val("");
        jQuery("#fields_zip").val("");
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
        var inputAddress = jQuery("#fields_address1").val();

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
          jQuery("#fields_city").val(address[1]);
          jQuery("#fields_state").val(address[2]);
          jQuery("#fields_zip").val(address[3]);

          
          console.log(address);
          if (text.search(searchForMoreEntriesText) == "-1") {
            jQuery(".address-menu").hide();
            //getSingleAddressData(address);
          } else {
            jQuery("#fields_address1").val(address[0] + " ");
            var selected = text.replace(" more entries", "");
            selected = selected.replace(",", "");
            getSuggestions(address[0], selected);
          }
        }
      });

      jQuery("#fields_address1").keyup(function(event) {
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

      jQuery(".address-menu").css("width", (jQuery("#fields_address1").width() + 24) + "px")

    });
  });
</script>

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
