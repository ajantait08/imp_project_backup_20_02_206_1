<?php
include  '../config/config.php';
include $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';
if(isset($_GET['pro'])) {
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
//Kount session identifier
if(!isset($_SESSION['kount_session'])){
    $_SESSION['kount_session'] = str_replace('.', '', microtime(true));
}
if(!isset($_SESSION['selected_product'])){
    $_SESSION['selected_product'] = 'C';
}
$selected_product=(!empty($indexArray['product']))?$indexArray['product']:$_SESSION['selected_product'];

global $pid;
if(isset($indexArray["product"]) && $indexArray['product'] != ''){
	$pid = $indexArray["product"];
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
<!DOCTYPE html>
<html lang="en" style="overflow: hidden; padding-right: 0px;">
    <head>
         <meta charset="utf-8" />
<title>Gluco Maxum Blood Sugar</title>
<meta name="description" content="" />
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<meta http-equiv="content-language" content="en-us" />
<meta name="apple-mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-status-bar-style" content="black" />
<meta name="HandheldFriendly" content="true" />
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" />
<link rel="shortcut icon" href="../flow_assets/3dcaefc96f40/logo.png" type="image/x-icon"> 
<meta name="robots" content="noindex,nofollow">

<link rel="stylesheet" href="../assets/vanilla-modal/modal.css">
<link rel="stylesheet" type="text/css" href="../css/jquery-ui.min.css">

<style type="text/css">.form-error { display: none }
    
    input[type=text]:focus, input[type=tel]:focus, input[type=email]:focus, select:focus {
        border: 1px solid grey;
        border-bottom: 1px solid #1e90ff;
        outline:none;
    }
    span.help-block.form-error {
        display: none;
    }

    .has-error input[type=email],.has-error input[type=text],.has-error input[type=tel],.has-error.has-success input#phone_mask,.has-error select{
        border: 1px solid #ff5e45 !important;
        background-image: url('../assets/images/icon-validation-bad.png') !important;
        background-position: right center !important;
        background-repeat: no-repeat !important;
        background-size: 30px !important;
    }

    .has-success input[type=email], .has-success input[type=text],.has-success input[type=tel], .has-success select{
        background-image: url('../assets/images/icon-validation-good.png') !important;
        background-position: right center !important;
        background-repeat: no-repeat !important;
        background-size: 30px !important;
    }
    
    body.device-mobile .pac-container { top: 340px !important; }
    
    input::placeholder { color: #aaa !important; }
    
    .floating-labels { position: relative; margin-bottom: 10px; }
    .floating-labels input { position: relative !important;  z-index: 1 !important; height: 25px; padding: 18px 0 0 10px !important; box-sizing: content-box !important; width: 95% !important; background: rgba(255,255,255, 0) !important; }
    .floating-labels select {  padding: 5px 0 5px 10px; box-sizing: content-box; width: 95%; }
    .floating-labels input::placeholder { opacity: 0; }
    
    .floating-labels label { font-size: 15px; font-family:montserrat, sans-serif; transition: all .2s; cursor: text;  position: absolute;top: 50%; transform: translateY(-50%); left: 10px; opacity: 0.6; font-weight: normal;}
    
        
    .floating-labels input:focus + label, .floating-labels input:not(:placeholder-shown) + label { font-size: 12px; color: #3498db; top: 25% ; z-index: 2; }
    .floating-labels select + label { display: none; }
    
    @supports (-ms-ime-align:auto) { 
        .floating-labels label  { display: none; }
        .floating-labels input {height: 43px; padding: 0 0 0 10px !important; }    
    } 
	
    .optout-link { display: none; }
</style>
<script type='text/javascript'>
    function getDate(days) 
    {
        var dayNames = new Array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
        var monthNames = new Array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
        var now = new Date();
        now.setDate(now.getDate() + days);
        var nowString = monthNames[now.getMonth()] + " " + now.getDate() + ", " + now.getFullYear();
        document.write(nowString);
    }

    
    var offer_vars = {"slug":"v1","customer_service_phone":"1-844-248-3710 ","trial_length":"30 day","shipping_price":"0","msrp":"189.99"};

</script>

        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/app.css" data-navigate-track="reload" />
        <link rel="stylesheet" href="./assets/css/LandingPageForm.css" data-navigate-track="reload" />
         <link rel="stylesheet" href="./assets/css/CreditCardForm.css" data-navigate-track="reload" />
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

  <style>
        @media(max-width:892px){
            .m-fullid{
                max-width: 100% !important;
            }
        }
    </style>
    </head>
    <body class="font-sans antialiased">       
        <div id="headlessui-portal-root">
            <div data-headlessui-portal="">
                
                <div>
                    <div class="relative z-[1000]" id="headlessui-dialog-12" role="dialog" aria-modal="true" data-headlessui-state="open" aria-labelledby="headlessui-dialog-title-15">
                        <div class="fixed inset-0">
                            <div class="flex h-full items-center justify-center text-center">
                                <div id="headlessui-dialog-panel-14" data-headlessui-state="open" class="w-screen h-screen transform bg-white text-left align-middle transition-all">
                                    <h3 id="headlessui-dialog-title-15" data-headlessui-state="open" class="text-lg font-medium leading-6 text-gray-900 relative"></h3>
                                    <div class="">
                                        <div data-v-8812a7f4="">
                                            <div data-v-8812a7f4="" class="m-fullid" style="max-width: 600px; height: 100vh; overflow: scroll;">
                                                <div data-v-8812a7f4="" id="app">
                                                    <div data-v-8812a7f4="" id="pagecontainer" class="checkout-page">
                                                        <div data-v-8812a7f4="" id="top-1">
                                                            <header data-v-8812a7f4="" class="headerd">
                                                                <div data-v-8812a7f4="" class="header__warningd" style="margin-top: 40px; border-top: 40px solid rgb(241, 241, 241);"></div>
                                                                <div data-v-8812a7f4="" class="container row">
                                                                    <img data-v-8812a7f4="" src="../flow_assets/3dcaefc96f40/custom_image_1.png" alt="" class="header__logoD" style="position: relative; top: -40px;" />
                                                                </div>
                                                            </header>
                                                            <div data-v-8812a7f4="" class="breadcrumbs">
                                                                <ul data-v-8812a7f4="" class="breadcrumbs__list">
                                                                    <li data-v-8812a7f4="" class="breadcrumbs__item"><span data-v-8812a7f4="">Qualify Now</span></li>
                                                                    <li data-v-8812a7f4="" class="breadcrumbs__item breadcrumbs__item_2"><span data-v-8812a7f4="">Select Package</span></li>
                                                                    <li data-v-8812a7f4="" class="breadcrumbs__item breadcrumbs__item_3 breadcrumbs__item_active"><span data-v-8812a7f4="">Confirm Order</span></li>
                                                                </ul>
                                                            </div>
                                                            <div data-v-8812a7f4="" style="padding-top: 8px; padding-bottom: 8px;">
                                                                <p data-v-8812a7f4="" style="color: rgb(0, 0, 0); font-family: Roboto, sans-serif; text-align: center; font-size: 20px; font-weight: 700;">Final Step - Payment Information</p>
                                                                <p data-v-8812a7f4="" style="color: rgb(0, 0, 0); font-family: Roboto, sans-serif; text-align: center; font-size: 12px;">Your order will be processed on our secure servers</p>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="flex flex-col">
                                                                <div data-v-8812a7f4="" id="payment-info" class="rounded-md" style="margin: 0px auto;">
                                                                    <div data-v-8812a7f4="" class="max-w-sm mx-auto rounded-md">
                                                                        <div data-v-8812a7f4="" class="place-items-center justify-center"><div data-v-8812a7f4="" class="font-helvetica-neue"></div></div>
                                                            <form id='payment-form' class='checkout-form' method="post" onsubmit="return submit_form();">
                                                                <input type="hidden" name="pro" id="pro" value="<?php  if(isset($_GET['pro']))echo $_GET['pro']; ?>" />
                                                                <?php  if(isset($_GET['d'])&&$_GET['d']==true){ ?>
                                                                <input type="hidden" name="isDecline" id="isDecline" value="<?php  echo $_GET['d']; ?>" />
                                                                <?php  } ?>
                                                                <input type="hidden" name="sis" id="sis" value="off" />
                                                                <input type="hidden" id="cc_expires" name="cc_expires" value="" />
                                                                <input type="hidden" id="custom_product_type" name="custom_product_type" value="<?=$selected_product?>" />
                                                                <input type="hidden" id="custom_action" name="custom_action" value="" />
                                                                <input type="hidden" name="order_offer_shipping_custom_price" id="shipping_custom_price" value="" />
                                                                <input type='hidden' id='hasFormSubmitted' value='' />
                                                                <input type="hidden" id="mystep" name="mystep" value="1" />
                                                                <!-- kount session identifier needed in LL-->
                                                                <input type="hidden" name="sessionId" value="<?=$_SESSION['kount_session']?>" />
                                                            
                                                                        <div data-v-8812a7f4="" class="flex flex-col justify-items-center text-center" style="padding: 1.5em;">
                                                                            <div data-v-8812a7f4="" class="h-7"><h2 data-v-8812a7f4="" class="m-2 font-bold text-[#6f6c6c] font-opensans">We Accept:</h2></div>
                                                                            <div data-v-8812a7f4="" class="flex flex-row justify-center flex-nowrap h-12 gap-1 columns-6 place-items-center">
                                                                                <div data-v-8812a7f4="" class="basis-1/6"></div>
                                                                                <!-- <div data-v-8812a7f4="">
                                                                                    <div data-v-8812a7f4="" class="basis-1/6 place-items-center">
                                                                                        <img data-v-8812a7f4="" src="./assets/images/visa2.png" class="object-scale-down max-h-9 h-16" alt="href" />
                                                                                    </div>
                                                                                </div>
                                                                                <div data-v-8812a7f4="">
                                                                                    <div data-v-8812a7f4="" class="basis-1/6 place-items-center">
                                                                                        <img data-v-8812a7f4="" src="./assets/images/master2.png" class="object-scale-down max-h-9 h-16" alt="href" />
                                                                                    </div>
                                                                                </div> -->
                                                                                <div data-v-8812a7f4="">
                                                                                    <div data-v-8812a7f4="" class="basis-1/6 place-items-center">
                                                                                        <img data-v-8812a7f4="" src="./images/cards.png" class="object-scale-down max-h-9 h-16" alt="href" />
                                                                                    </div>
                                                                                </div>
                                                                                <div data-v-8812a7f4="" class="basis-1/6"></div>
                                                                            </div>
                                                                            <div>
                                                                                <input
                                                                                    id="billingSameAsShipping"
                                                                                    type="checkbox"
                                                                                    checked
                                                                                    name="billingSameAsShipping"
                                                                                    class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                                                                    value="yes"
                                                                                />
                                                                                <label for="billingSameAsShipping" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Billing same as Shipping</label>
                                                                            </div>
                                                                            <div class="my-1" id="billAddress" style="display:none">

                                                                                <div class="flex flex-col" style="text-align: left; padding: 0px;">
                                                                                    <!-- <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">First Name:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='text'  name='billing_first_name' data-group='1'  placeholder='First Name' required data-field='billing_first_name' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Last Name:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='text'  name='billing_last_name' data-group='1'  placeholder='Last Name' required data-field='billing_last_name' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                             
                                                                                        </div>
                                                                                    </div> -->
                                                                                       
                                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Country:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <select
                                                                                                name='billing_country'
                                                                                                class='form-control w-full border-1 border-gray-300   rounded-md shadow-sm'
                                                                                                
                                                                                                id='billing_country'
                                                                                                data-group='1'
                                                                                                data-state='state'
                                                                                                data-field='billing_country'
                                                                                            >
                                                                                                <option selected='selected' value='US' data-states='{&quot;AL&quot;:&quot;Alabama&quot;,&quot;AK&quot;:&quot;Alaska&quot;,&quot;AZ&quot;:&quot;Arizona&quot;,&quot;AR&quot;:&quot;Arkansas&quot;,&quot;CA&quot;:&quot;California&quot;,&quot;CO&quot;:&quot;Colorado&quot;,&quot;CT&quot;:&quot;Connecticut&quot;,&quot;DE&quot;:&quot;Delaware&quot;,&quot;FL&quot;:&quot;Florida&quot;,&quot;GA&quot;:&quot;Georgia&quot;,&quot;HI&quot;:&quot;Hawaii&quot;,&quot;ID&quot;:&quot;Idaho&quot;,&quot;IL&quot;:&quot;Illinois&quot;,&quot;IN&quot;:&quot;Indiana&quot;,&quot;IA&quot;:&quot;Iowa&quot;,&quot;KS&quot;:&quot;Kansas&quot;,&quot;KY&quot;:&quot;Kentucky&quot;,&quot;LA&quot;:&quot;Lousiana&quot;,&quot;ME&quot;:&quot;Maine&quot;,&quot;MD&quot;:&quot;Maryland&quot;,&quot;MA&quot;:&quot;Massachusetts&quot;,&quot;MI&quot;:&quot;Michigan&quot;,&quot;MN&quot;:&quot;Minnesota&quot;,&quot;MS&quot;:&quot;Mississippi&quot;,&quot;MO&quot;:&quot;Missouri&quot;,&quot;MT&quot;:&quot;Montana&quot;,&quot;NE&quot;:&quot;Nebraska&quot;,&quot;NV&quot;:&quot;Nevada&quot;,&quot;NH&quot;:&quot;New Hampshire&quot;,&quot;NJ&quot;:&quot;New Jersey&quot;,&quot;NM&quot;:&quot;New Mexico&quot;,&quot;NY&quot;:&quot;New York&quot;,&quot;NC&quot;:&quot;North Carolina&quot;,&quot;ND&quot;:&quot;North Dakota&quot;,&quot;OH&quot;:&quot;Ohio&quot;,&quot;OK&quot;:&quot;Oklahoma&quot;,&quot;OR&quot;:&quot;Oregon&quot;,&quot;PA&quot;:&quot;Pennsylvania&quot;,&quot;RI&quot;:&quot;Rhode Island&quot;,&quot;SC&quot;:&quot;South Carolina&quot;,&quot;SD&quot;:&quot;South Dakota&quot;,&quot;TN&quot;:&quot;Tennessee&quot;,&quot;TX&quot;:&quot;Texas&quot;,&quot;UT&quot;:&quot;Utah&quot;,&quot;VT&quot;:&quot;Vermont&quot;,&quot;VA&quot;:&quot;Virginia&quot;,&quot;WA&quot;:&quot;Washington&quot;,&quot;WV&quot;:&quot;West Virginia&quot;,&quot;WI&quot;:&quot;Wisconsin&quot;,&quot;WY&quot;:&quot;Wyoming&quot;,&quot;DC&quot;:&quot;Washington, DC&quot;}'>United States</option>
                                                                                            </select>                                                                                            
                                                                                            
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                                                                                                          <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Zip:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='tel'  id="billing_zip" name='billing_postcode' data-group='1'  placeholder='Zip / Postal' required data-field='billing_zip' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                             
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                                                                                                          <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Address:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='text'  id="billing_address" name='billing_street_address' data-group='1'  placeholder='Address' required data-field='billing_address' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                             <ul class="address-menu" style="display:none;"></ul>
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                    <!-- <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Address 2:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='text'  name='billing_address_2' data-group='1'  placeholder='Apt / Suite #'  data-field='billing_address_2' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                             
                                                                                           
                                                                                        </div>
                                                                                    </div> -->
                                                                                       
                                                                                                                                                                          <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">City:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <input value='' type='text'  id='billing_city' name='billing_city' data-group='1'  placeholder='City' required data-field='billing_city' class='form-control  w-full border-1 border-gray-300   rounded-md shadow-sm'>                                                                                            
                                                                                             
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                                                                                                          <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">State:</label>
                                                                                        <div data-v-faf15e1e="" class="relative">
                                                                                             <select name='billing_state' required class='form-control   w-full border-1 border-gray-300   rounded-md shadow-sm' data-field='state' data-group='1'  id='billing_state' data-default='' placeholder='State'><option value=''>Select a State</option><option value='AL' >Alabama</option><option value='AK' >Alaska</option><option value='AZ' >Arizona</option><option value='AR' >Arkansas</option><option value='CA' >California</option><option value='CO' >Colorado</option><option value='CT' >Connecticut</option><option value='DE' >Delaware</option><option value='FL' >Florida</option><option value='GA' >Georgia</option><option value='HI' >Hawaii</option><option value='ID' >Idaho</option><option value='IL' >Illinois</option><option value='IN' >Indiana</option><option value='IA' >Iowa</option><option value='KS' >Kansas</option><option value='KY' >Kentucky</option><option value='LA' >Lousiana</option><option value='ME' >Maine</option><option value='MD' >Maryland</option><option value='MA' >Massachusetts</option><option value='MI' >Michigan</option><option value='MN' >Minnesota</option><option value='MS' >Mississippi</option><option value='MO' >Missouri</option><option value='MT' >Montana</option><option value='NE' >Nebraska</option><option value='NV' >Nevada</option><option value='NH' >New Hampshire</option><option value='NJ' >New Jersey</option><option value='NM' >New Mexico</option><option value='NY' >New York</option><option value='NC' >North Carolina</option><option value='ND' >North Dakota</option><option value='OH' >Ohio</option><option value='OK' >Oklahoma</option><option value='OR' >Oregon</option><option value='PA' >Pennsylvania</option><option value='RI' >Rhode Island</option><option value='SC' >South Carolina</option><option value='SD' >South Dakota</option><option value='TN' >Tennessee</option><option value='TX' >Texas</option><option value='UT' >Utah</option><option value='VT' >Vermont</option><option value='VA' >Virginia</option><option value='WA' >Washington</option><option value='WV' >West Virginia</option><option value='WI' >Wisconsin</option><option value='WY' >Wyoming</option><option value='DC' >Washington, DC</option></select>                                                                                            
                                                                                             
                                                                                        </div>
                                                                                    </div>
                                                                                       
                                                                                                                                                                    </div>
                                                                            </div>
                                                                            <!----><!----><!---->
                                                                            <h2 data-v-8812a7f4="" class="pl-[0.8em] font-[600] text-[1em]" style="margin-top: 1em;">Payment Information</h2>
                                                                            <div data-v-8812a7f4="" class="flex flex-col pl-3 pr-3 mt-3">
                                                                                <label data-v-8812a7f4="" for="cc_type" class="text-left text-xs">Card Type:</label>
                                                                                <div data-v-8812a7f4="" class="flex flex-row space-x-4">
                                                                                    <div data-v-0bda78a8="" data-v-8812a7f4="" class="form-group col-span-12 focus:outline-none basis-1/2 text-left">
                                                                                        <!---->
                                                                                        <div data-v-9605e01c="" class="relative">
                                                                                                <select
                                                                                                    data-v-9605e01c=""
                                                                                                    class="bg-white border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded"
                                                                                                    required=""
                                                                                                    id="cc_type"
                                                                                                    name="cc_type"
                                                                                                    style="padding-bottom: 1px; padding-top: 1px; border: 1px solid gray;"
                                                                                                >
                                                                                                <option value = "visa" >Visa</option>
                                                                                                <option value = "master" >Master Card</option>
                                                                                                <option value = "discover" >Discover</option>
                                                                                                <option value = "amex">American Express</option>
                                                                                                </select>
                                                                                                <!----><!---->
                                                                                            </div>
                                                                                    </div>
                                                                                    
                                                                                </div>
                                                                            </div>
                                                                            <div data-v-d70e9656="" data-v-8812a7f4="" class="form-group col-span-12 relative">
                                                                                <label data-v-d70e9656="" for="card_number" class="text-sm" style="font-size: 0.75em; font-weight: 400; text-align: left; display: inline-block; width: 100%;">
                                                                                    Card Number:
                                                                                </label>
                                                                                <div data-v-d70e9656="" class="relative">
                                                                                    <input
                                                                                        data-v-d70e9656=""
                                                                                        id="ccnum"
                                                                                        name="cc_number"
                                                                                        required
                                                                                        type="tel"
                                                                                        class="required w-full border-1 border-gray-300 focus:border-[#51cbee] focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm read-only:bg-gray-200 read-only:border-gray-200 read-only:ring-gray-200"
                                                                                        pattern="(\D*\d){15,}"
                                                                                        placeholder="Card Number"
                                                                                        style="border: 1px solid gray;"
                                                                                    />
                                                                                    <!----><!---->
                                                                                </div>
                                                                            </div>
                                                                            <p data-v-8812a7f4="" class="text-red-500 font-bold my-2 leading-[1.2em] text-left px-4" style="font-size: 0.7em; margin: 0.25em;"></p>

                                                                            <div data-v-8812a7f4="" class="flex flex-col pl-3 pr-3 mt-3">
                                                                                <label data-v-8812a7f4="" for="card_number" class="text-left text-xs">Card Expiry Date:</label>
                                                                                <div data-v-8812a7f4="" class="flex flex-row space-x-4 relative">
                                                                                    <div data-v-8812a7f4="" class="w-1/2 relative">
                                                                                        <div data-v-9605e01c="" data-v-8812a7f4="" class="form-group col-span-12">
                                                                                            <!---->
                                                                                            <div data-v-9605e01c="" class="relative">
                                                                                                <select
                                                                                                    data-v-9605e01c=""
                                                                                                    class="bg-white border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded"
                                                                                                    required=""
                                                                                                    id="fields_expmonth"
                                                                                                    name="fields_expmonth"
                                                                                                    onchange="update_expire();"
                                                                                                    style="padding-bottom: 1px; padding-top: 1px; border: 1px solid gray;"
                                                                                                >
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
                                                                                                <!----><!---->
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div data-v-8812a7f4="" class="w-1/2 relative">
                                                                                        <div data-v-9605e01c="" data-v-8812a7f4="" class="form-group col-span-12">
                                                                                            <!---->
                                                                                            <div data-v-9605e01c="" class="relative">
                                                                                                <select
                                                                                                    data-v-9605e01c=""
                                                                                                    class="bg-white border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded"
                                                                                                    required=""
                                                                                                    id="fields_expyear"
                                                                                                    name="fields_expyear"
                                                                                                    onchange="update_expire();"
                                                                                                    style="padding-bottom: 1px; padding-top: 1px; border: 1px solid gray;"
                                                                                                >
                                                                                                    <option value="">Year</option>
                                                                                                    <?php for($i = date("Y"); $i < date("Y") + 10;$i++) { ?>
                                                                                                        <option value="<?php echo $i - 2000 ?>"><?php echo $i; ?></option>
                                                                                                        <?php } ?>
                                                                                                </select>
                                                                                                <!----><!---->
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div data-v-8812a7f4="" class="flex flex-col pl-3 pr-3 mt-3">
                                                                                <label data-v-8812a7f4="" for="cvv" class="text-left text-xs">CVV:</label>
                                                                                <div data-v-8812a7f4="" class="flex flex-row space-x-4">
                                                                                    <div data-v-0bda78a8="" data-v-8812a7f4="" class="form-group col-span-12 focus:outline-none basis-1/2 text-left">
                                                                                        <!---->
                                                                                        <div data-v-0bda78a8="" class="relative">
                                                                                            <input
                                                                                                data-v-0bda78a8=""
                                                                                                class="w-full border-2 border-gray-300 focus:border-[#51cbee] focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm read-only:bg-gray-200 read-only:border-gray-200 read-only:ring-gray-200 shadow flex-1 w-full rounded required"
                                                                                                required=""
                                                                                                pattern="[0-9]*"
                                                                                                type="tel"
                                                                                                required
                                                                                                id="cvv"
                                                                                                name="cc_cvv"
                                                                                                maxlength="4"
                                                                                                placeholder="CVV"
                                                                                                style="border: 1px solid gray;"
                                                                                            />
                                                                                            <!----><!---->
                                                                                        </div>
                                                                                    </div>
                                                                                    <div data-v-8812a7f4="" class="basis-1/2 underline text-sm text-left cursor-pointer flex flex-col justify-center">
                                                                                         <a href="#vmodal" id='what-is-cvv' data-modal-url="cvv.php"><p data-v-8812a7f4="" style="color: rgb(0, 0, 238); text-decoration: underline; font-size: 16px;">What is this?</p></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div data-v-8812a7f4="" class="flex flex-row justify-items-center mt-3">
                                                                                <div data-v-8812a7f4="" style="width: 100px;">
                                                                                    <img data-v-8812a7f4="" id="" src="./assets/images/lock-img.svg" class="h-2.5 mt-0.5" alt="href" style="margin-top: 3px; margin-left: 30px;" />
                                                                                </div>
                                                                                <label data-v-8812a7f4="" for="secure-lock" class="text-xs">Secure 256-bit SSL Encryption</label>
                                                                            </div>
                                                                            <div data-v-8812a7f4="" class="pulse-shrink h-20 mt-3 ml-2 mr-2 mb-2 rounded-[5px]" onclick="$('#submit_btn').click()">
                                                                                <div data-v-8812a7f4="" class="text-white text-xl relative place-items-center" style="background: rgb(253, 104, 6) !important; border-radius: 5px;">
                                                                                    <img data-v-8812a7f4="" class="absolute top-[30%] left-[40%] h-8" src="./assets/images/right-arrow.svg" />
                                                                                    <button type="button" data-v-8812a7f4=""  class="h-20 font-bold indent-[10px] leading-[1.15] text-[22px]">RUSH MY ORDER!</button>
                                                                                </div>
                                                                            </div>
                                                                            <button style="height: 0;width: 0;padding: 0;margin: 0;" id="submit_btn"></button>
                                                                            <div data-v-8812a7f4="" class="flex flex-row justify-center mt-3 mb-4" style="margin: 2em 0px;display: none;"><input data-v-8812a7f4="" id="vip-checkbox" type="checkbox" checked="checked" class="enable w-3.5 h-3.5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" style="width: 20px; height: 20px; margin: auto 0.5em auto 0px;"><label data-v-8812a7f4="" for="vip-checkbox" class="ml-2 text-xs font-[600]">Become A VIP &amp; Save 20%!</label></div>
                                                                        </div>
                                                                    </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="money-back clearfix" style="display: flex;">
                                                                <img data-v-8812a7f4="" height="100" src="../images/risk-free1.png" alt="" style="margin: 5px;width: 90px;" />
                                                                <!-- <p data-v-8812a7f4="" style="font-size: 12px !important;">
                                                                    <b data-v-8812a7f4="">Money-Back Guarantee!</b> We're so confident that Gluco Maxum will work for you that we are offering a
                                                                    <b data-v-8812a7f4="">60-day Money-Back Guarantee!</b> So, feel confident that you will get your result, or your money back!
                                                                </p> -->
                                                                <p style="font-size: 12px !important;">Simply put, if you don’t see the results you wish for, send us an email
                                                                or give us a call within the next 365 days and we will return everything
                                                                you paid.  That's how confident we are in the quality of our
                                                                products. <a href="#vmodal" data-modal-url="/shared/guarantee1.php" style="text-decoration: underline;cursor:grab;">Click here for full details.</a>
                                                            </p>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="linebreak" style="padding-left: 15px; padding-right: 15px; margin: 20px 0px 12px;"></div>
                                                            <div data-v-8812a7f4="" class="bottom-icons" style="margin-top: 0px !important; padding: 2px 8px 0px;">
                                                                <div data-v-8812a7f4="" class="delivery-b fast-delivery" style="margin-top: 0px;">
                                                                    <span data-v-8812a7f4=""><b data-v-8812a7f4="">Fast, Free Shipping</b> For A Limited Time</span>
                                                                </div>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="footer-in">
                                                                <ul data-v-8812a7f4="">
                                                                    <li data-v-8812a7f4=""><img data-v-8812a7f4="" src="./assets/images/dbdd725d7b31220664b5062e9d7e5d97.svg" alt="" /></li>
                                                                    <li data-v-8812a7f4=""><img data-v-8812a7f4="" src="./assets/images/bd25f78fcbc4ad609e6dc1ea2e66f768.svg" alt="" /></li>
                                                                    <li data-v-8812a7f4=""><img data-v-8812a7f4="" src="./assets/images/8febc8d455a56c34a74f836b8649f8f0.svg" alt="" /></li>
                                                                </ul>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="linebreak" style="padding-left: 15px; padding-right: 15px; margin: 20px 0px 12px;"></div>
                                                            <div data-v-8812a7f4="" class="secure-in">
                                                                <span data-v-8812a7f4="">
                                                                    Secure Server <br data-v-8812a7f4="" />
                                                                    Protected by <br data-v-8812a7f4="" />
                                                                    SSL
                                                                </span>
                                                            </div>
                                                            <div data-v-8812a7f4="" class="linebreak" style="padding-left: 15px; padding-right: 15px; margin: 20px 0px 12px;"></div>
                                                            <div data-v-8812a7f4="" id="footer">
                                                                <div style='position: absolute; overflow: hidden; width: 1px; height: 1px;'>
    </div>
<style type='text/css'>footer{font-family: 'Open Sans','Arial', san-serif; color:#8a8a8a !important;font-size:12px; }
    footer p a{color:#8a8a8a;font-size:12px;}
    footer p a:hover{text-decoration:underline;}
    footer p{text-align:center;clear:both;font-size:12px;color:#8a8a8a;}
    
    .footerlinks { padding: 20px 0; }
    .footerlinks a { font-size: 12px; }
    footer { padding: 20px 10px !important; max-width: 900px; margin: 20px auto; clear: both; display: block; box-sizing: border-box;}
    
    .error-message { color: #be0000; max-width: 600px; }
    
    p.retake-link { text-align: right !important; }
    
    div.modal-inner.soft-modal-inner p.retake-link a { cursor: pointer !important; text-decoration: underline !important; font-size: 12px !important; float: none !important; }
    
    .submitting-text { color: black; font-family: sans-serif; text-transform: uppercase; font-size: 18px; display: block; max-width: 400px;}
    .dots { color: black; font-size: 28px; }
    
    .shipping-fields { margin-top: 10px !important; }
    .shipping-fields label { width: 150px; text-align: right; padding-right: 10px; display: inline-block; vertical-align: top; }
    .shipping-fields .shipping-field { width: 300px; display: inline-block;vertical-align: top; }
    
    .shipping-fields input, .shipping-fields select { width: 100%; box-sizing: border-box; margin: 0; height:auto !important;}
    
    .shipping-fields input { padding: 6px 5px !important; text-indent: 0 !important;}
    .shipping-fields select { padding: 5px 5px !important;}
    .shipping-fields button { border: 0;width: 100%; display: block; cursor: pointer; position: relative; outline: 0; padding: 20px 15px;  background: #2288D0;  color: #fff;    font-size: 20px; }

    body.device-mobile .update-shipping-form .shipping-fields label { text-align: left; }
    
    #form-submit.disabled, [type="submit"].disabled, #kformSubmit.disabled { opacity: 0.2; }

    .addon-offer-snippet {
        padding: 15px 0; font-size: 14px; font-weight: bold; text-align: center; width: 100%;
    }

    #threeds_overlay { top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); overflow: hidden; overflow-y: auto; position: fixed; display: block; transition: opacity 0.2s, z-index 0s 0.2s; z-index: 999 }
    #threeds_challenge { width: 500px; height: 400px; border: none; position: fixed; top: 20px; border-radius: 5px; box-shadow: 0 0 5px rgba(0, 0, 0, 0.5); left: -250px; margin-left: 50%; z-index: 1000 }
    #threeds_overlay_close { position: fixed; display: block; top: 30px; left: 50%; margin-left: 238px; z-index: 9999 }
    #threeds_overlay_close .threeds_close { cursor: pointer; }
    #threeds_overlay_close .threeds_close:after, 
    #threeds_overlay_close .threeds_close:before { content: ""; height: 20px; width: 20px; border-top: 1px solid #000; position: absolute; top: 7px; right: -8px; -moz-transform: rotate(-45deg); -ms-transform: rotate(-45deg); -webkit-transform: rotate(-45deg); transform: rotate(-45deg); }
    #threeds_overlay_close .threeds_close:before { right: 6px; -moz-transform: rotate(45deg); -ms-transform: rotate(45deg); -webkit-transform: rotate(45deg); transform: rotate(45deg); }
    #threeds_overlay_close .threeds_close:hover { opacity: 0.3; }

</style>

<footer>
    <div id="footer_trial_disclaimer">
					<div>We are committed to maintaining the highest quality products and the utmost integrity in business practices. All products sold on this website are certified by Good Manufacturing Practices (GMP), which is the highest standard of testing in the supplement industry.</div>
			<br>

			<div>*Due to limited inventory levels on any given day, we must limit sales to 250 maximum per day.
			Representations regarding the efficacy and safety of Gluco Maxum Blood Sugar have not been evaluated by the Food and Drug Administration.</div>

			<div>This product is not intended to diagnose, treat, cure, or prevent any disease. This product is intended to be used in conjunction with a healthy diet and regular exercise. Consult your physician before starting any diet, exercise program, and taking any diet pill to avoid any health issues.</div>

			</div>
        
    
    <div class="footer">
        <p class="copyright">
            &copy; 2024 Gluco Maxum Blood Sugar &mdash; All rights reserved.
        </p>
        <p class="customerservice">
            Customer Service: 1-844-248-3710  </p>
        <p class="footerlinks">
            <a href="#vmodal" data-modal-url="/shared/terms-conditions2.php">Terms &amp; Conditions</a> |
            <a href="#vmodal" data-modal-url="/shared/privacy-policy.php">Privacy Policy</a> |
            <a href="#vmodal" data-modal-url="/shared/customer-service.php">Contact Us</a> |
            <a href="#vmodal" data-modal-url="/shared/guarantee1.php">365 Day Satisfaction Guarantee</a>
			
			        </p>
    </div>
</footer>


<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/app.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<div class="modal softModal">
    <div class="modal-inner soft-modal-inner">
        <a data-modal-close>&times;</a>
        <div class="modal-content soft-modal-content"></div>
    </div>
</div>

<script>
    var softModal = new VanillaModal.default( {
        modal: ".softModal",
        modalInner: ".soft-modal-inner",
        modalContent: ".soft-modal-content"
    } );
</script>

<div id="vmodal" style="display:none"></div>

<div id="vmodal-submitting" style="display:none">
    <div class='vmodal-custom-content'>
        <div style='text-align: center;'>            
            <div style='margin: 20px 0;'><span class='submitting-text'>Submitting Your Information</span><span class='dots'></span></div>  
            
            <div><img src='../assets/images/secure.png' width='400'></div>
        </div>
    </div>
</div>

<!-- <div id="vmodal-shipping-form" style="visibility: hidden; position: absolute; top: 0;">
    <div class='error-message'></div>
    
    <form method='post' class='update-shipping-form' action='https://tryGluco Maxum.com/'>
        <input type='hidden' name='action' value='prospect'>

                    <div class="shipping-fields">
                <label>
                    First Name:
                </label>
                <div class='shipping-field'>
                    <input value='' type='text'  name='first_name' data-group='1'  placeholder='First Name' required data-field='first_name' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    Last Name:
                </label>
                <div class='shipping-field'>
                    <input value='' type='text'  name='last_name' data-group='1'  placeholder='Last Name' required data-field='last_name' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    Country:
                </label>
                <div class='shipping-field'>
                    <select
                            name='country'
                            class='form-control '
                            
                            id='country'
                            data-group='1'
                            data-state='state'
                            data-field='country'
                         >
                            <option selected='selected' value='US' data-states='{&quot;AL&quot;:&quot;Alabama&quot;,&quot;AK&quot;:&quot;Alaska&quot;,&quot;AZ&quot;:&quot;Arizona&quot;,&quot;AR&quot;:&quot;Arkansas&quot;,&quot;CA&quot;:&quot;California&quot;,&quot;CO&quot;:&quot;Colorado&quot;,&quot;CT&quot;:&quot;Connecticut&quot;,&quot;DE&quot;:&quot;Delaware&quot;,&quot;FL&quot;:&quot;Florida&quot;,&quot;GA&quot;:&quot;Georgia&quot;,&quot;HI&quot;:&quot;Hawaii&quot;,&quot;ID&quot;:&quot;Idaho&quot;,&quot;IL&quot;:&quot;Illinois&quot;,&quot;IN&quot;:&quot;Indiana&quot;,&quot;IA&quot;:&quot;Iowa&quot;,&quot;KS&quot;:&quot;Kansas&quot;,&quot;KY&quot;:&quot;Kentucky&quot;,&quot;LA&quot;:&quot;Lousiana&quot;,&quot;ME&quot;:&quot;Maine&quot;,&quot;MD&quot;:&quot;Maryland&quot;,&quot;MA&quot;:&quot;Massachusetts&quot;,&quot;MI&quot;:&quot;Michigan&quot;,&quot;MN&quot;:&quot;Minnesota&quot;,&quot;MS&quot;:&quot;Mississippi&quot;,&quot;MO&quot;:&quot;Missouri&quot;,&quot;MT&quot;:&quot;Montana&quot;,&quot;NE&quot;:&quot;Nebraska&quot;,&quot;NV&quot;:&quot;Nevada&quot;,&quot;NH&quot;:&quot;New Hampshire&quot;,&quot;NJ&quot;:&quot;New Jersey&quot;,&quot;NM&quot;:&quot;New Mexico&quot;,&quot;NY&quot;:&quot;New York&quot;,&quot;NC&quot;:&quot;North Carolina&quot;,&quot;ND&quot;:&quot;North Dakota&quot;,&quot;OH&quot;:&quot;Ohio&quot;,&quot;OK&quot;:&quot;Oklahoma&quot;,&quot;OR&quot;:&quot;Oregon&quot;,&quot;PA&quot;:&quot;Pennsylvania&quot;,&quot;RI&quot;:&quot;Rhode Island&quot;,&quot;SC&quot;:&quot;South Carolina&quot;,&quot;SD&quot;:&quot;South Dakota&quot;,&quot;TN&quot;:&quot;Tennessee&quot;,&quot;TX&quot;:&quot;Texas&quot;,&quot;UT&quot;:&quot;Utah&quot;,&quot;VT&quot;:&quot;Vermont&quot;,&quot;VA&quot;:&quot;Virginia&quot;,&quot;WA&quot;:&quot;Washington&quot;,&quot;WV&quot;:&quot;West Virginia&quot;,&quot;WI&quot;:&quot;Wisconsin&quot;,&quot;WY&quot;:&quot;Wyoming&quot;,&quot;DC&quot;:&quot;Washington, DC&quot;}'>United States</option>
                        </select>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    Zip:
                </label>
                <div class='shipping-field'>
                    <input value='' type='tel' pattern='^[0-9]{5}' name='zip' data-group='1'  placeholder='Zip / Postal' required data-field='zip' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    Address:
                </label>
                <div class='shipping-field'>
                    <input value='' type='text' pattern='^(?=.*[0-9])(?=.*[a-zA-Z])(?=.*[ ])([a-zA-Z0-9&#39;\/\-\. #@%&`´‘’]+)$' name='address' data-group='1'  placeholder='Address' required data-field='address' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    Address 2:
                </label>
                <div class='shipping-field'>
                    <input value='' type='text' pattern='^([a-zA-Z0-9&#39;\/\-\. #@%&`´‘’]+)$' name='address_2' data-group='1'  placeholder='Apt / Suite #'  data-field='address_2' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    City:
                </label>
                <div class='shipping-field'>
                    <input value='' type='text' pattern='^[a-zA-Z. ]{3,}$' name='city' data-group='1'  placeholder='City' required data-field='city' class='form-control  '>                </div>
            </div>
                    <div class="shipping-fields">
                <label>
                    State:
                </label>
                <div class='shipping-field'>
                    <select name='state' required class='form-control   ' data-field='state' data-group='1'  id='state' data-default='' placeholder='State'><option value=''>Select a State</option><option value='AL' >Alabama</option><option value='AK' >Alaska</option><option value='AZ' >Arizona</option><option value='AR' >Arkansas</option><option value='CA' >California</option><option value='CO' >Colorado</option><option value='CT' >Connecticut</option><option value='DE' >Delaware</option><option value='FL' >Florida</option><option value='GA' >Georgia</option><option value='HI' >Hawaii</option><option value='ID' >Idaho</option><option value='IL' >Illinois</option><option value='IN' >Indiana</option><option value='IA' >Iowa</option><option value='KS' >Kansas</option><option value='KY' >Kentucky</option><option value='LA' >Lousiana</option><option value='ME' >Maine</option><option value='MD' >Maryland</option><option value='MA' >Massachusetts</option><option value='MI' >Michigan</option><option value='MN' >Minnesota</option><option value='MS' >Mississippi</option><option value='MO' >Missouri</option><option value='MT' >Montana</option><option value='NE' >Nebraska</option><option value='NV' >Nevada</option><option value='NH' >New Hampshire</option><option value='NJ' >New Jersey</option><option value='NM' >New Mexico</option><option value='NY' >New York</option><option value='NC' >North Carolina</option><option value='ND' >North Dakota</option><option value='OH' >Ohio</option><option value='OK' >Oklahoma</option><option value='OR' >Oregon</option><option value='PA' >Pennsylvania</option><option value='RI' >Rhode Island</option><option value='SC' >South Carolina</option><option value='SD' >South Dakota</option><option value='TN' >Tennessee</option><option value='TX' >Texas</option><option value='UT' >Utah</option><option value='VT' >Vermont</option><option value='VA' >Virginia</option><option value='WA' >Washington</option><option value='WV' >West Virginia</option><option value='WI' >Wisconsin</option><option value='WY' >Wyoming</option><option value='DC' >Washington, DC</option></select>                </div>
            </div>
                
        <div class="shipping-fields submit">
            <button type='submit'>Update Shipping Address</button>
        </div>
    </form>
</div> -->


<script>    
    function vmodal()
	{
        $( "a[href='#vmodal']" ).click( function ( e ) {
            e.preventDefault();
            var self = this;
            
            $( "#vmodal" ).load( $( self ).data( "modal-url" ), function () {
                softModal.open( "#vmodal" );
                
                if (typeof popup_callback === 'function') {
                    popup_callback( $( self ).data( "modal-url" ));
                }
            } );
        } );
	}
	
	
    $('.show-after-load').hide();
    
    setTimeout(function() {
        $('.show-after-load').fadeIn('fast');    
    }, 500);
    
    var submitting = false;
    
    $(function() {
		vmodal();
		
        if ($('[data-state]').length) {
            $('[data-state]').change(function() {

                var states = ($(this).find('option:selected').data('states')); 

                if (typeof states == 'object') {

                    var field = $('#'+$(this).data('state'));
                    var attrs = {};
                    
                    if (field && field[0]) {
                        $.each(field[0].attributes, function(idx, attr) {
                            attrs[attr.nodeName] = attr.nodeValue;
                        });
                    }

                    var empty_option = attrs['placeholder'] || 'State';

                    if (empty_option === 'State')
                        empty_option = 'Select State';
  
                    if (!Object.keys(states).length) {
                        if (!field.is("input")) {
                            attrs['type'] = 'text';
                            field.replaceWith($("<input />", attrs));
                        }
                    }
                    else {
                        if (!field.is("select")) {
                            delete attrs['type'];
                            var new_field = $("<select />", attrs);
                            field.replaceWith(new_field);
                            field = new_field;
                        }

                        field.html("<option value='' selected='selected'>" + empty_option + "</option>");
                        var def = field.data('default');
                        
                        for(var i in states)
                        {
                            var sel = def && i == def ? "selected='selected'" : '';
                            
                            field.append("<option value='"+i+"' "+sel+">"+states[i]+"</option>");
                        }
                        
                        field.trigger('change').blur();
                    }
                }
            });

            $('[data-state]').trigger('change');
        }            
        
        $.validate( {
            modules: "html5",
            scrollToTopOnError: false,
            validateOnBlur: true,
            errorMessagePosition: "top"
        } );
        
                    $('#zip,#fields_zip,[id*=zip],[id*=Zip]').mask( '00000' );
            $('#phone,#fields_phone,[name*=phone],[name*=Phone]').mask( '(000) 000-0000' );
                
        $('#ccnum').mask('0000 0000 0000 0009');
        //$('#ccexp').mask('00 / 00');
        $('#cvv').mask('000');  
        
        $('#ccnum').on('blur', function() {
            $('#3ds_ccnum').val( $(this).val().replace(/[^0-9]/g, ''));    
        });
        
        $('.toTop').click( function () {
            var body = $( "html, body" );
            body.stop().animate( {
                scrollTop: 0
            }, 500, 'swing', function () {} );
        });   
        
        $(".toForm").click(function() {
            $([document.documentElement, document.body]).animate({
                scrollTop: $("form").offset().top
            }, 500);
        });
        
                    $('input[id*="zip"]').blur(function(e) {
                let group = $(this).data('group');
                let country = $('[name*="country"][data-group="'+group+'"]').val() ? $('[name*="country"][data-group="'+group+'"]').val()  : 'US';

                if (country === 'US') {
                    $.ajax({
                        url: "https://api.zippopotam.us/" + country + "/" + $(this).val(),
                        method: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            try {
                                if (data.places[0]["state abbreviation"]) {
                                    $('[name*="state"][data-group="' + group + '"]').val(data.places[0]["state abbreviation"]);

                                    $('[name*="state"][data-group="' + group + '"]').trigger('blur');
                                }
                                if (data.places[0]["place name"]) {
                                    $('[name*="city"][data-group="' + group + '"]').val(data.places[0]["place name"]);

                                    $('[name*="city"][data-group="' + group + '"]').trigger('blur');
                                }
                            } catch (e) {
                            }
                        },
                        error: function (xhr) {
                            console.log(xhr.status);
                        }
                    });
                }
            });
                
        if ($('#countdown').length) {
            var timer = 299;
            
            if (typeof localStorage != 'undefined') {
                timer = parseInt(localStorage.getItem('reservation_countdown'));
            }
            
            if (isNaN(timer)) timer = 299;
            
            if (timer < 0 ) timer = 0;
            
            $('#countdown').html(get_time_string(timer));
            
            startTimer(timer, $('#countdown').get('0'));   
        }
        
        animate_dots();

            });
    
    
    if ($('#vmodal-error').length) {
        softModal.open('#vmodal-error');
    }
    
    /* $('.prospect-form,.checkout-form,.upsell-form,.full-checkout-form').submit(function(e) {
        e.preventDefault();
        
		var self = this;
		
        $('#vmodal').html($('#vmodal-submitting').html());
		

		softModal.open('#vmodal');
		
        if ($(self).hasClass('prospect-form')) {
            vmodal_msg('Submitting Your Information');

        } else {
           
        }
        
        submit_form(self);

    }); */
    
    function animate_dots()
    {
        $('.dots').each(function() {
            let dots = $(this).html();
            
            if (dots.length < 8) {
                dots += '.';
            } else {
                dots = '.';    
            }
            
            $(this).html(dots);
        });
        
        setTimeout(animate_dots, 750);
    }

    function update_phone_field(field_name)
    {
        phone1 = document.getElementById(field_name + "_phone1").value;
        phone2 = document.getElementById(field_name + "_phone2").value;
        phone3 = document.getElementById(field_name + "_phone3").value;
        document.getElementById(field_name).value = phone1 + phone2 + phone3;
    }

    function update_expire()
    {
        var month = document.getElementById("fields_expmonth");
        var month_value = month.options[month.selectedIndex].value;
        var year = document.getElementById("fields_expyear");
        var year_value = year.options[year.selectedIndex].value;
        if ((month_value != '' ) && (year_value != ''))
        {
            document.getElementById("cc_expires").value = month_value +  year_value;
        }
        else
        {
            document.getElementById("cc_expires").value = '';
        }
    }
    function startTimer(duration, display) 
    {
        var timer = duration;
        
        setInterval(function () {
            display.textContent = get_time_string(timer);
            
            if (timer) {
                timer--;
            }
            
            if (typeof localStorage != 'undefined') {
                localStorage.setItem('reservation_countdown', timer);
            }
        }, 999);
    }    
    
    function get_time_string(timer)
    {
        var minutes, seconds;
        minutes = parseInt(timer / 60, 10);
        seconds = parseInt(timer % 60, 10);

        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        return minutes + ":" + seconds + "!";
    }
    
    function vmodal_msg(msg)
    {
        $('.soft-modal-content .vmodal-custom-content .submitting-text').html(msg);
    }
        

    function remove_values(only_empty) {

        var keys = [ 'eci', 'cavv', 'xid', 'status', 'protocolVersion', 'authenticationValue', 'dsTransactionId' ];

        for (var i = 0; i < keys.length; i++) {
            $("[name$='" + keys[i] + "']").filter(function() { return !only_empty || !this.value.length; }).remove();
        }

    }

    function submit_form(self)
    {
        if (!submitting) {
            submitting = true;
            
            $('#vmodal').html($('#vmodal-submitting').html());
		    softModal.open('#vmodal')

            var param_arr = $(self).serializeArray();
            $('#ccnum').unmask();
            document.payment-form.submit();
            //$('form[name="payment-form"]').submit();

            /* if (typeof threeds_result === 'object') {
                for (var key in threeds_result) {
                    param_arr.push({ name: key, value: threeds_result[key] });
                }
            }

            $.ajax({
                url: '/v1/checkout/?ajax=1&token=d9bcee7b64055961e9fed8937a28efa2',
                data: param_arr,
                type: 'POST',
                success: function(resp) {
                    submitting = false;
                    
                    var decline_url = '';

                    try {
                        resp = JSON.parse(resp);      
						if (resp.success && (!decline_url || !resp.is_decline_redirect)) {
                            if (resp.next_page) {
                                window.location = resp.next_page;
                            } else { 
                                if (window.address_validation) {
									if ($('#form-submit').length) {
										$('#form-submit').trigger('click');
									} else if ($('input[type="submit"]').length) {
										$('input[type="submit"]').trigger('click');
									} else if ($('button[type="submit"]').length) {
										$('button[type="submit"]').trigger('click');
									} else {
										$('input[type="image"]').trigger('click');
									}
                                } else {
                                    softModal.close('#vmodal');
                                }
                            }
                        } 
                        else if (decline_url && resp.is_decline_redirect) {
                            window.location = decline_url;
                        }
                        else if (resp.message) {

                            
                            if ($(self).hasClass('full-checkout-form')) {
								$('.soft-modal-content .vmodal-custom-content').html(resp.message);
                            } else {
                                if (resp.message.indexOf('Shipping Address Error') === -1) {
									if (typeof submit_form_response_hook === 'function') {
										submit_form_response_hook(resp.message);
									} else {
                                    	$('.soft-modal-content .vmodal-custom-content').html(resp.message);
									}
                                } else {
                                    $('.soft-modal-content .vmodal-custom-content').html($('#vmodal-shipping-form').html());

                                    $.validate( {
                                        modules: "html5",
                                        scrollToTopOnError: false,
                                        validateOnBlur: true,
                                        errorMessagePosition: "top"
                                    } );

                                    $('.soft-modal-content .vmodal-custom-content .error-message').html(resp.message);

                                    $('.soft-modal-content .update-shipping-form').submit(function(e) {
                                        e.preventDefault();
										submitting = false;
                                        let eles = $(this).serializeArray();

                                        for (var i in eles)
                                        {
                                            //$('#payment-form input[name="'+eles[i].name+'"]').attr('value',  eles[i].value);
                                            //$('#payment-form select[name="'+eles[i].name+'"]').attr('value',  eles[i].value);

                                            $('#vmodal-shipping-form input[name="'+eles[i].name+'"]').attr('value',  eles[i].value);
                                            $('#vmodal-shipping-form select[name="'+eles[i].name+'"] option').attr('selected',  false);
                                            $('#vmodal-shipping-form select[name="'+eles[i].name+'"] option[value="'+eles[i].value+'"]').attr('selected',  'selected');
                                        }

                                        $('.soft-modal-content .vmodal-custom-content').html($('#vmodal-submitting').html());   
                                        window.address_validation = true;

                                        submit_form(this);
                                    });
                                }
                            }
                        }
                    } catch(e) {
                        console.log(resp);    
                    }

                }, error: function(e) {
                    submitting = false;    
                }
            }); */
        }
    }
</script>



    <script>
        // mfb        
        function enable_mc_modal_on_timeout() {};
        function enable_mc_modal_on_cc() {};
    </script>




                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!----><!---->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <script type="text/javascript">
            $('#billAddress input,#billAddress select').prop('required',false)
            $('#billingSameAsShipping').change(function(){
                if ($(this).is(':checked')){
                    $('#billAddress input,#billAddress select').prop('required',false)
                }else{
                    $('#billAddress input,#billAddress select').prop('required',true)
                    $('input[name="billing_address_2"]').prop('required',false)
                }
                 $('#billAddress').slideToggle();
            })

            $('#vip-checkbox').change(function(){
                var sprod=$("#custom_product_type").val();
                if ($(this).is(':checked')){
                    switch(sprod){
                        case 'A':
                        case 'D':
                            $("#custom_product_type").val('A');
                            break;
                        case 'B':
                        case 'E':
                            $("#custom_product_type").val('B');
                            break;  
                        case 'C':
                        case 'F':
                            $("#custom_product_type").val('C');
                            break; 
                        case 'O':
                            $("#custom_product_type").val('O');
                            break;    
                    }
                }else{
                    switch(sprod){
                        case 'A':
                        case 'D':
                            $("#custom_product_type").val('D');
                            break;
                        case 'B':
                        case 'E':
                            $("#custom_product_type").val('E');
                            break;  
                        case 'C':
                        case 'F':
                            $("#custom_product_type").val('F');
                            break; 
                        case 'O':
                            $("#custom_product_type").val('O');
                            break; 
                    }
                }
            });


            // By default OTP..
            $('#vip-checkbox').trigger('click');
        </script>
        <?php  if (isset($_GET['error'])):?>
        <script>
            $(document).ready(function(){
                $("#vmodal").html('<p style="padding:20px 10px"><?php  echo base64_decode($_GET['error']); ?></p>');
                softModal.open('#vmodal');
            });  
        </script>
        <?php endif;?>
        <script>
    // smarty autocomplete:
    var timeout;
    var delay = 1000;

    jQuery(function() {

      var menu = jQuery(".address-menu");
      var input = jQuery("#billing_address");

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
            jQuery("#billing_zip").val(data[0].components.zipcode);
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
        jQuery("#billing_zip").val("");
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
        var inputAddress = jQuery("#billing_address").val();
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
          jQuery("#billing_zip").val(address[3]);
          console.log(address);
          if (text.search(searchForMoreEntriesText) == "-1") {
            jQuery(".address-menu").hide();
            //getSingleAddressData(address);
          } else {
            jQuery("#billing_address").val(address[0] + " ");
            var selected = text.replace(" more entries", "");
            selected = selected.replace(",", "");
            getSuggestions(address[0], selected);
          }
        }
      });

      jQuery("#billing_address").keyup(function(event) {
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

      //jQuery(".address-menu").css("width", (jQuery("#billing_address").width() + 24) + "px")

    });
</script>        
<!-- KOUNT PIXEL -->
<iframe width=1 height=1 frameborder=0 scrolling=no src="https://healthyhabits.sublytics.com/pixel/k?conn_id=9&session_id=<?=$_SESSION['kount_session']?>">
<img width=1 height=1 src="https://healthyhabits.sublytics.com/pixel/k?conn_id=9&session_id=<?=$_SESSION['kount_session']?>">
</iframe>
<!-- /KOUNT PIXEL -->
<!-- Provely Tracking Script -->
<!--<script>(function(w,n) { 
if (typeof(w[n]) == 'undefined'){ob=n+'Obj';w[ob]=[];w[n]=function(){w[ob].push(arguments);}; 
d=document.createElement('script');d.source = 'text/javascript';d.async=1; 
d.src='https://s3.amazonaws.com/provely-public/w/provely-2.0.js';x=document.getElementsByTagName('script')[0];x.parentNode.insertBefore(d,x);} 
})(window, 'provelys', ''); 
provelys('config', 'baseUrl', 'https://app.provely.io'); 
provelys('data', 'campaignId', '33904'); 
provelys('config', 'widget', 1); 
</script> -->
<!-- Provely Tracking Script -->
    </body>
</html>
