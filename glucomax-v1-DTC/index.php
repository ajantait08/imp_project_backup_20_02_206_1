<?php
include  './config/config.php';
include $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';
if(isset($_GET['pro'])){
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
include $_SERVER['DOCUMENT_ROOT']."/shared/Mobile_Detect.php";
$mobile_detect = new Mobile_Detect;	
if ($mobile_detect->isMobile() && !$mobile_detect->isTablet()) {
  $url = "./m?".$_SERVER['QUERY_STRING'];
  header("Location: $url");
}
// print_r($indexArray);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
<title>Gluco Maxum</title>
<meta name="description" content="" />
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<meta http-equiv="content-language" content="en-us" />
<meta name="apple-mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-status-bar-style" content="black" />
<meta name="HandheldFriendly" content="true" />
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" />
<link rel="shortcut icon" href="images/favicon.ico?" type="image/png" />
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css" />
<?php include $_SERVER['DOCUMENT_ROOT'] . '/inc/google_optimize.php'; ?>
<meta name="robots" content="noindex,nofollow,noarchive" />
<link rel="stylesheet" href="./assets/vanilla-modal/modal.css">
<link rel="stylesheet" type="text/css" href="css/smarty.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.min.css">
<!--Mobile Redirect Script
<script type="text/javascript" src="js/mobileRedirect.js"></script>
<script>RedirectSmartphone("./m/index.php");</script>-->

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
        background-image: url('./assets/images/icon-validation-bad.png') !important;
        background-position: right center !important;
        background-repeat: no-repeat !important;
        background-size: 30px !important;
    }

    .has-success input[type=email], .has-success input[type=text],.has-success input[type=tel], .has-success select{
        background-image: url('./assets/images/icon-validation-good.png') !important;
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

    .bg-zinc-800 .h-23{
        padding: 5px;
        margin: 0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
    }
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
        <meta name="HandheldFriendly" content="true" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="css/smarty.css">
        <link rel="stylesheet" href="./assets/css/app.css" data-navigate-track="reload" />
        <link rel="stylesheet" href="./assets/css/CcPageDesktop.css" data-navigate-track="reload" />

 
        <style>.vue-notification-group {
                display: block;
                position: fixed;
                z-index: 5000;
            }
            .vue-notification-wrapper {
                display: block;
                overflow: hidden;
                width: 100%;
                margin: 0;
                padding: 0;
            }
            .notification-title {
                font-weight: 600;
            }
            .vue-notification-template {
                display: block;
                box-sizing: border-box;
                background: white;
                text-align: left;
            }
            .vue-notification {
                display: block;
                box-sizing: border-box;
                text-align: left;
                font-size: 12px;
                padding: 10px;
                margin: 0 5px 5px;
                color: #fff;
                background: #44a4fc;
                border-left: 5px solid #187fe7;
            }
            .vue-notification.warn {
                background: #ffb648;
                border-left-color: #f48a06;
            }
            .vue-notification.error {
                background: #e54d42;
                border-left-color: #b82e24;
            }
            .vue-notification.success {
                background: #68cd86;
                border-left-color: #42a85f;
            }
            .vn-fade-enter-active,
            .vn-fade-leave-active,
            .vn-fade-move {
                transition: all 0.5s;
            }
            .vn-fade-enter-from,
            .vn-fade-leave-to {
                opacity: 0;
            }

            .customerservice a:hover{
                text-decoration:none;
            }
        </style>
        
         <script type="text/javascript">
            function getDate(days) {
                var now = new Date();
                now.setDate(now.getDate() + days);
                var nowString = now.getMonth()+1 + "/" + now.getDate() + "/" + now.getFullYear();
                document.write(nowString);
            }
        </script>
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
        <!-- CLICKSLOGISTICS: Pixel -->
        <script>
            (function (p, i, x, e, l) {
                if (typeof window !== undefined) {
                window._dojoPixel = {};
                window._dojoPixel.events_queue =  window._dojoPixel.events_queue || [];
                window._ddq = function () {
                    window._dojoPixel.events_queue.push(arguments);
                };
                var f = p.getElementsByTagName(i)[0],
                    k = p.createElement(i);
                k.async = 1;
                k.src = "https://pixel.clickslogistics.com/load.js?id=6751e6fcfbd01c91d81af08d";
                f.parentNode.insertBefore(k, f);
                }
            })(document, "script");
            _ddq("PIXEL_INIT", {
                // you can add your own custom data here...
            });
            _ddq("PAGE_VIEW");
        </script>
    </head>
    <body class="font-sans antialiased">
     <!--================-->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>   
            <div class="relative">
                <!----><!---->
                <body data-v-57c3f5a7="">
                    <!---->
                    <div data-v-57c3f5a7="" class="wrapper">
                        <!---->
                        <div data-v-57c3f5a7="" id="app">
                            <div data-v-57c3f5a7="" id="ccpagepixel"></div>
                            <header data-v-57c3f5a7="" class="header">
                                <div data-v-57c3f5a7="" class="header__warning">
                                    <div data-v-57c3f5a7="" class="container"><span data-v-57c3f5a7="" class="alert-color">12 others are viewing this offer right now</span></div>
                                </div>
                                <div data-v-57c3f5a7="" class="container row">
                                    <img data-v-57c3f5a7="" src="./flow_assets/3dcaefc96f40/custom_image_1.png" width="140" alt="" class="header__logo" style="position: relative; top: -30px; left: 5px;" />
                                    <div data-v-57c3f5a7="" class="header__info row">
                                        <div data-v-57c3f5a7="" class="delivery-block">
                                            <img data-v-57c3f5a7="" class="unveil geo-flag" src="./assets/images/usa.svg" width="64" alt="" />
                                            <p data-v-57c3f5a7="">Internet Exclusive Offers Available to <span data-v-57c3f5a7="" class="geo-country">US</span> Residents Only</p>
                                        </div>
                                    </div>
                                </div>
                            </header>
                            <div data-v-57c3f5a7="" class="order">
                                <div data-v-57c3f5a7="" class="container">
                                    <div data-v-57c3f5a7="" class="row">
                                        <div data-v-57c3f5a7="" class="order__left">
                                            <div data-v-57c3f5a7="" class="steps">
                                                <ul data-v-57c3f5a7="" class="steps__list row">
                                                    <li data-v-57c3f5a7="" class="steps__item">1. Shipping Info</li>
                                                    <li data-v-57c3f5a7="" class="steps__item active">2. Finish Order</li>
                                                    <li data-v-57c3f5a7="" class="steps__item">3. Summary</li>
                                                </ul>
                                                <div data-v-57c3f5a7="" class="approved-text">
                                                    <strong data-v-57c3f5a7=""><span data-v-57c3f5a7="" class="emphasis">APPROVED!</span> Free Bottle Packages Confirmed</strong>
                                                </div>
                                                <p data-v-57c3f5a7="">
                                                    Limited supply available as of <span data-v-57c3f5a7="" class="full-date date-container2"><script type="text/javascript">
                                        getDate(0);
                                    </script></span>. We currently have product <strong data-v-57c3f5a7="">in stock</strong> and ready
                                                    to ship within 24 hours.
                                                </p>
                                                <p data-v-57c3f5a7="" class="status-pr">Sell Out Risk: <span data-v-57c3f5a7="">HIGH</span></p>
                                            </div>
                                            <div data-v-57c3f5a7="" class="product-selection">
                                                <div data-v-57c3f5a7="">
                                                    <div data-v-57c3f5a7="" class="product product1 prd1 active" data-product-id="C" data-product2-id="F">
                                                        <div data-v-57c3f5a7="" class="package-item">
                                                            <div data-v-57c3f5a7="" class="package-item__header">
                                                                <div data-v-57c3f5a7="" class="title-block"><span data-v-57c3f5a7="" class="title-block__main">BUY 3 GET 3 FREE</span></div>
                                                                <div data-v-57c3f5a7="" class="shipping-row"><span data-v-57c3f5a7="">FREE SHIPPING</span></div>
                                                            </div>
                                                            <div data-v-57c3f5a7="" class="package-item__content">
                                                                <div data-v-57c3f5a7="" class="package-item__status"><span data-v-57c3f5a7=""></span></div>
                                                                <div data-v-57c3f5a7="" class="package-images" style="margin-bottom: 15px;">
                                                                    <div data-v-57c3f5a7="" class="package-images__item" style="align-items: center;">
                                                                        <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_2.png" style="max-height: 156px; display: block;" />
                                                                    </div>
                                                                    <div data-v-57c3f5a7="" class="package-images__item">
                                                                        <div data-v-57c3f5a7="" class="bonus"><p data-v-57c3f5a7="">BONUS</p></div>
                                                                        <div data-v-57c3f5a7="" class="bonus-border">
                                                                            <div data-v-57c3f5a7="" class="bonus-free flex">
                                                                                <div data-v-57c3f5a7="" class="half">
                                                                                    <div data-v-57c3f5a7="" class="save-block"><div data-v-57c3f5a7="" class="save-price">$210</div></div>
                                                                                    <div data-v-57c3f5a7="" class="free" style="font-size: 16px;">FREE</div>
                                                                                </div>
                                                                                <div data-v-57c3f5a7="" class="half" style="padding: 5px;">
                                                                                    <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_2.png" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div data-v-57c3f5a7="" class="package-info flex flex-col align-items-center" style="width: 30%;">
                                                                    <span data-v-57c3f5a7="" class="package-info__title">6 Months Supply</span><span data-v-57c3f5a7="" class="package-info__price"></span>
                                                                    <span data-v-57c3f5a7="" class="package-info__retail" style="margin: auto; font-weight: 500;">
                                                                        <span data-v-57c3f5a7="" style="font-size: 38px;" class="unit-price">$39.99</span><span data-v-57c3f5a7="" style="font-size: 12px;">/per bottle*</span>
                                                                    </span>
                                                                    <span data-v-57c3f5a7="" class="package-info__total"></span><span data-v-57c3f5a7="" class="package-info__btn">Selected!</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div data-v-57c3f5a7="">
                                                    <div data-v-57c3f5a7="" class="product product1 prd2"  data-product-id="B" data-product2-id="E">
                                                        <div data-v-57c3f5a7="" class="package-item">
                                                            <div data-v-57c3f5a7="" class="package-item__header">
                                                                <div data-v-57c3f5a7="" class="title-block"><span data-v-57c3f5a7="" class="title-block__main">BUY 2 GET 2 FREE</span></div>
                                                                <div data-v-57c3f5a7="" class="shipping-row"><span data-v-57c3f5a7="">FREE SHIPPING</span></div>
                                                            </div>
                                                            <div data-v-57c3f5a7="" class="package-item__content">
                                                                <div data-v-57c3f5a7="" class="package-item__status"><span data-v-57c3f5a7=""></span></div>
                                                                <div data-v-57c3f5a7="" class="package-images" style="margin-bottom: 15px;">
                                                                    <div data-v-57c3f5a7="" class="package-images__item" style="align-items: center;">
                                                                        <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_4.png" style="max-height: 156px; display: block;" />
                                                                    </div>
                                                                    <div data-v-57c3f5a7="" class="package-images__item">
                                                                        <div data-v-57c3f5a7="" class="bonus"><p data-v-57c3f5a7="">BONUS</p></div>
                                                                        <div data-v-57c3f5a7="" class="bonus-border">
                                                                            <div data-v-57c3f5a7="" class="bonus-free flex">
                                                                                <div data-v-57c3f5a7="" class="half">
                                                                                    <div data-v-57c3f5a7="" class="save-block"><div data-v-57c3f5a7="" class="save-price">$115</div></div>
                                                                                    <div data-v-57c3f5a7="" class="free" style="font-size: 16px;">FREE</div>
                                                                                </div>
                                                                                <div data-v-57c3f5a7="" class="half" style="padding: 5px;">
                                                                                    <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_4.png" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div data-v-57c3f5a7="" class="package-info flex flex-col align-items-center" style="width: 30%;">
                                                                    <span data-v-57c3f5a7="" class="package-info__title">4 Months Supply</span><span data-v-57c3f5a7="" class="package-info__price"></span>
                                                                    <span data-v-57c3f5a7="" class="package-info__retail" style="margin: auto; font-weight: 500;">
                                                                        <span data-v-57c3f5a7="" style="font-size: 38px;" class="unit-price">$47.49</span><span data-v-57c3f5a7="" style="font-size: 12px;">/per bottle*</span>
                                                                    </span>
                                                                    <span data-v-57c3f5a7="" class="package-info__total"></span><span data-v-57c3f5a7="" class="package-info__btn">Select Package</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div data-v-57c3f5a7="">
                                                    <div data-v-57c3f5a7="" class="product product1 prd3"  data-product-id="A" data-product2-id="D">
                                                        <div data-v-57c3f5a7="" class="package-item">
                                                            <div data-v-57c3f5a7="" class="package-item__header">
                                                                <div data-v-57c3f5a7="" class="title-block"><span data-v-57c3f5a7="" class="title-block__main">BUY 1 GET 1 FREE</span></div>
                                                                <div data-v-57c3f5a7="" class="shipping-row"><span data-v-57c3f5a7="">FREE SHIPPING</span></div>
                                                            </div>
                                                            <div data-v-57c3f5a7="" class="package-item__content">
                                                                <div data-v-57c3f5a7="" class="package-item__status"><span data-v-57c3f5a7=""></span></div>
                                                                <div data-v-57c3f5a7="" class="package-images" style="margin-bottom: 15px;">
                                                                    <div data-v-57c3f5a7="" class="package-images__item" style="align-items: center;">
                                                                        <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_6.png" style="max-height: 156px; display: block;" />
                                                                    </div>
                                                                    <div data-v-57c3f5a7="" class="package-images__item">
                                                                        <div data-v-57c3f5a7="" class="bonus"><p data-v-57c3f5a7="">BONUS</p></div>
                                                                        <div data-v-57c3f5a7="" class="bonus-border">
                                                                            <div data-v-57c3f5a7="" class="bonus-free flex">
                                                                                <div data-v-57c3f5a7="" class="half">
                                                                                    <div data-v-57c3f5a7="" class="save-block"><div data-v-57c3f5a7="" class="save-price">$59</div></div>
                                                                                    <div data-v-57c3f5a7="" class="free" style="font-size: 16px;">FREE</div>
                                                                                </div>
                                                                                <div data-v-57c3f5a7="" class="half" style="padding: 5px;">
                                                                                    <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_7.png" />
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div data-v-57c3f5a7="" class="package-info flex flex-col align-items-center" style="width: 30%;">
                                                                    <span data-v-57c3f5a7="" class="package-info__title">2 Months Supply</span><span data-v-57c3f5a7="" class="package-info__price"></span>
                                                                    <span data-v-57c3f5a7="" class="package-info__retail" style="margin: auto; font-weight: 500;">
                                                                        <span data-v-57c3f5a7="" style="font-size: 38px;" class="unit-price">$64.99</span><span data-v-57c3f5a7="" style="font-size: 12px;">/per bottle*</span>
                                                                    </span>
                                                                    <span data-v-57c3f5a7="" class="package-info__total"></span><span data-v-57c3f5a7="" class="package-info__btn">Select Package</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                <?php if(isset($_GET['special']) && $_GET['special']=="251b"):?>
        
                                                <div data-v-57c3f5a7="">
                                                    <div data-v-57c3f5a7="" class="product product1 prd4"  data-product-id="O" data-product2-id="O">
                                                        <div data-v-57c3f5a7="" class="package-item">
                                                            <div data-v-57c3f5a7="" class="package-item__header">
                                                                <div data-v-57c3f5a7="" class="title-block"><span data-v-57c3f5a7="" class="title-block__main">BUY 1 BOTTLE - SAVE 68%</span></div>
                                                                <div data-v-57c3f5a7="" class="shipping-row"><span data-v-57c3f5a7="">FREE SHIPPING</span></div>
                                                            </div>
                                                            <div data-v-57c3f5a7="" class="package-item__content">
                                                                <div data-v-57c3f5a7="" class="package-item__status"><span data-v-57c3f5a7=""></span></div>
                                                                <div data-v-57c3f5a7="" class="package-images" style="margin-bottom: 15px;">
                                                                    <div data-v-57c3f5a7="" class="package-images__item" style="align-items: center;">
                                                                        <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_6.png" style="max-height: 156px; display: block;" />
                                                                    </div>
                                                                    <div data-v-57c3f5a7="" class="package-images__item">
                                                                        <div data-v-57c3f5a7="" class="bonus"><p data-v-57c3f5a7="">BONUS</p></div>
                                                                        <div data-v-57c3f5a7="" class="bonus-border">
                                                                            <div data-v-57c3f5a7="" class="bonus-free flex">
                                                                                <div data-v-57c3f5a7="" class="full" style="padding: 5px;">
                                                                                <span data-v-57c3f5a7="" class="package-info__title">1 month Protection Plus</span><span data-v-57c3f5a7="" class="package-info__price"></span>
                                                                                </div>
                                                                                <!-- <div data-v-57c3f5a7="" class="half">
                                                                                    <div data-v-57c3f5a7="" class="save-block"><div data-v-57c3f5a7="" class="save-price">$54.99</div></div>
                                                                                    <div data-v-57c3f5a7="" class="free" style="font-size: 16px;">FREE</div>
                                                                                </div>
                                                                                <div data-v-57c3f5a7="" class="half" style="padding: 5px;">
                                                                                    <img data-v-57c3f5a7="" alt="" src="./flow_assets/3dcaefc96f40/custom_image_7.png" />
                                                                                </div> -->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div data-v-57c3f5a7="" class="package-info flex flex-col align-items-center" style="width: 30%;">
                                                                    <span data-v-57c3f5a7="" class="package-info__title">1 Month Supply</span><span data-v-57c3f5a7="" class="package-info__price"></span>
                                                                    <span data-v-57c3f5a7="" class="package-info__retail" style="margin: auto; font-weight: 500;">
                                                                        <span data-v-57c3f5a7="" style="font-size: 38px;" class="unit-price">$25.00</span><span data-v-57c3f5a7="" style="font-size: 12px;">/per bottle*</span>
                                                                    </span>
                                                                    <span data-v-57c3f5a7="" class="package-info__total"></span><span data-v-57c3f5a7="" class="package-info__btn">Select Package</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endif;?>


                                                <img data-v-57c3f5a7="" class="img-responsive secure-icons" src="./assets/images/c73f1eb23ea817ac5c4cbacf0530f9e4.svg" />
                                                <div data-v-57c3f5a7="" class="guarantee-block">
                                                    <div data-v-57c3f5a7="" class="guarantee-top">YOU'RE PROTECTED BY OUR 365-DAY SATISFACTION GUARANTEE!</div>
                                                    <div data-v-57c3f5a7="" class="guarantee-content">
                                                        <!-- <img data-v-57c3f5a7="" src="./assets/images/1f17281a3f7ed66369487b982f16a67f.svg" alt="" class="guarantee-icon" /> -->
                                                        <img data-v-57c3f5a7="" src="./images/risk-free1.png" alt="" class="guarantee-icon" style="width: 15%;"/>

                                                        <div data-v-57c3f5a7="" class="guarantee-text">
                                                            <!-- <p data-v-57c3f5a7="">
                                                                We are so confident in our products and services, that we back it with a 60-day money-back guarantee. If for any reason you are not fully satisfied with our products, simply
                                                                return the purchased products in the original container within 60 days of when you received your order. We will refund you 100% of the purchase price - with absolutely no
                                                                hassle.
                                                            </p> -->
                                                            <p>Simply put, if you don’t see the results you wish for, send us an email
                                                                or give us a call within the next 365 days and we will return everything
                                                                you paid.  That's how confident we are in the quality of our
                                                                products. <a href="#vmodal" data-modal-url="/shared/guarantee1.php" style="text-decoration: underline;cursor:grab;">Click here for full details.</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div data-v-57c3f5a7="" class="line-block">
                                                    <div data-v-57c3f5a7="" class="line"><div data-v-57c3f5a7="" class="text-center">HURRY! CONFIRM YOUR ORDER NOW!</div></div>
                                                    <div data-v-57c3f5a7="" class="arrow"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div data-v-57c3f5a7="" class="order__right" style="width: 33%;">
                                            <div id="payment-info" class="">
                                                <div class="max-w-sm mx-auto bg-slate-100">
                                                    <div class="place-items-center justify-center bg-zinc-800">
                                                        <div>
                                                            <div class="md:h-16 h-23 text-2xl font-bold ml-3 pt-1.5 leading-6 font-helvetica text-white" style="height: 78px !important;">
                                                                <h1>FINAL STEP</h1>
                                                                <h1>PAYMENT INFORMATION</h1>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                     <form class='checkout-form' method="post" name='opt_in_form' id='opt_in_form' onsubmit="return form_validator();">
                                                        <input type="hidden" name="pro" id="pro" value="<?php  if(isset($_GET['pro']))echo $_GET['pro']; ?>" />
                                                        <?php  if(isset($_GET['d'])&&$_GET['d']==true){ ?>
                                                            <input type="hidden" name="isDecline" id="isDecline" value="<?php  echo $_GET['d']; ?>" />
                                                        <?php  } ?>
                                                        <input type="hidden" name="sis" id="sis" value="off" />
                                                        <input type="hidden" id="cc_expires" name="cc_expires" />
                                                        <input type="hidden" id="custom_product_type" name="custom_product_type" value="<?=isset($indexArray["product"])?$indexArray["product"]:"C"?>" />
                                                        <input type="hidden" id="custom_action" name="custom_action" value="" />
                                                        <input type="hidden" name="order_offer_shipping_custom_price" id="shipping_custom_price" value="">
                                                        <input type='hidden' id='hasFormSubmitted' value='' />
                                                        <input type="hidden" id="mystep" name="mystep" value="dtc" />
                                                        <input type="hidden" id="discount_active" name="discount_active" value="<?=($_SESSION['FREE_SHIPPING_ACTIVATED']==true)?"1":"0";?>" />
                                                        <!-- kount session identifier needed in LL-->
                                                        <input type="hidden" name="sessionId" value="<?=$_SESSION['kount_session']?>" />
                                                        <input type="hidden" name="funnel_type" value="order created from: GM-V1-DTC" />
                                                        <input type='hidden' id='campaign_id' name='campaign_id'
                                                            value='<?php echo STEP1_CAMPAIGN_ID_USA; ?>' />
                                                        <?php
                                                            foreach($_GET as $key => $value) {
                                                                echo "<input type='hidden' name='".strtoupper(safeRequest($key))."' value='".safeRequest($_GET[$key])."'>";
                                                                echo "<input type='hidden' name='".safeRequest($key)."' value='".safeRequest($_GET[$key])."'>";
                                                            }
                                                        ?>

                                                        <div class="flex flex-col justify-items-center text-center font-roboto-normal">
  
                                                        <!--added-->

                                                        <div class="my-1">

                                                                <div class="flex flex-col" style="text-align: left; padding: 0px 1em;">
                                                                                                                                             <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_fname" class="text-sm">First Name:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  name="fields_fname" id="fields_fname" data-group='1'  placeholder='First Name' required data-field='first_name' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_lname" class="text-sm">Last Name:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  name="fields_lname" id="fields_lname" data-group='1'  placeholder='Last Name' required data-field='last_name' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Country:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <select
                            name='country'
                            class='form-control w-full border-1 border-gray-300  input-style rounded-md'
                            
                            id='country'
                            data-group='1'
                            data-state='state'
                            data-field='country'
                         >
                            <option selected='selected' value='US' data-states='{&quot;AL&quot;:&quot;Alabama&quot;,&quot;AK&quot;:&quot;Alaska&quot;,&quot;AZ&quot;:&quot;Arizona&quot;,&quot;AR&quot;:&quot;Arkansas&quot;,&quot;CA&quot;:&quot;California&quot;,&quot;CO&quot;:&quot;Colorado&quot;,&quot;CT&quot;:&quot;Connecticut&quot;,&quot;DE&quot;:&quot;Delaware&quot;,&quot;FL&quot;:&quot;Florida&quot;,&quot;GA&quot;:&quot;Georgia&quot;,&quot;HI&quot;:&quot;Hawaii&quot;,&quot;ID&quot;:&quot;Idaho&quot;,&quot;IL&quot;:&quot;Illinois&quot;,&quot;IN&quot;:&quot;Indiana&quot;,&quot;IA&quot;:&quot;Iowa&quot;,&quot;KS&quot;:&quot;Kansas&quot;,&quot;KY&quot;:&quot;Kentucky&quot;,&quot;LA&quot;:&quot;Lousiana&quot;,&quot;ME&quot;:&quot;Maine&quot;,&quot;MD&quot;:&quot;Maryland&quot;,&quot;MA&quot;:&quot;Massachusetts&quot;,&quot;MI&quot;:&quot;Michigan&quot;,&quot;MN&quot;:&quot;Minnesota&quot;,&quot;MS&quot;:&quot;Mississippi&quot;,&quot;MO&quot;:&quot;Missouri&quot;,&quot;MT&quot;:&quot;Montana&quot;,&quot;NE&quot;:&quot;Nebraska&quot;,&quot;NV&quot;:&quot;Nevada&quot;,&quot;NH&quot;:&quot;New Hampshire&quot;,&quot;NJ&quot;:&quot;New Jersey&quot;,&quot;NM&quot;:&quot;New Mexico&quot;,&quot;NY&quot;:&quot;New York&quot;,&quot;NC&quot;:&quot;North Carolina&quot;,&quot;ND&quot;:&quot;North Dakota&quot;,&quot;OH&quot;:&quot;Ohio&quot;,&quot;OK&quot;:&quot;Oklahoma&quot;,&quot;OR&quot;:&quot;Oregon&quot;,&quot;PA&quot;:&quot;Pennsylvania&quot;,&quot;RI&quot;:&quot;Rhode Island&quot;,&quot;SC&quot;:&quot;South Carolina&quot;,&quot;SD&quot;:&quot;South Dakota&quot;,&quot;TN&quot;:&quot;Tennessee&quot;,&quot;TX&quot;:&quot;Texas&quot;,&quot;UT&quot;:&quot;Utah&quot;,&quot;VT&quot;:&quot;Vermont&quot;,&quot;VA&quot;:&quot;Virginia&quot;,&quot;WA&quot;:&quot;Washington&quot;,&quot;WV&quot;:&quot;West Virginia&quot;,&quot;WI&quot;:&quot;Wisconsin&quot;,&quot;WY&quot;:&quot;Wyoming&quot;,&quot;DC&quot;:&quot;Washington, DC&quot;}'>United States</option>
                        </select>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_zip" class="text-sm">Zip:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='tel' pattern='^[0-9]{5}' name="fields_zip" id="fields_zip" data-group='1'  placeholder='Zip / Postal' required data-field='zip' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_address1" class="text-sm">Address:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text' pattern='^(?=.*[0-9])(?=.*[a-zA-Z])(?=.*[ ])([a-zA-Z0-9&#39;\/\-\. #@%&`´‘’]+)$' name="fields_address1" id="fields_address1" data-group='1'  placeholder='Address' required data-field='address' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <!-- <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Address 2:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text' pattern='^([a-zA-Z0-9&#39;\/\-\. #@%&`´‘’]+)$' name='address_2' data-group='1'  placeholder='Apt / Suite #'  data-field='address_2' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div> -->
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_city" class="text-sm">City:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text' pattern='^[a-zA-Z. ]{3,}$' name="fields_city" id="fields_city" data-group='1'  placeholder='City' required data-field='city' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_state" class="text-sm">State:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <select name="fields_state" id="fields_state" required class='form-control   w-full border-1 border-gray-300  input-style rounded-md' data-field='state' data-group='1'  id='state' data-default='' placeholder='State'><option value=''>Select a State</option><option value='AL' >Alabama</option><option value='AK' >Alaska</option><option value='AZ' >Arizona</option><option value='AR' >Arkansas</option><option value='CA' >California</option><option value='CO' >Colorado</option><option value='CT' >Connecticut</option><option value='DE' >Delaware</option><option value='FL' >Florida</option><option value='GA' >Georgia</option><option value='HI' >Hawaii</option><option value='ID' >Idaho</option><option value='IL' >Illinois</option><option value='IN' >Indiana</option><option value='IA' >Iowa</option><option value='KS' >Kansas</option><option value='KY' >Kentucky</option><option value='LA' >Lousiana</option><option value='ME' >Maine</option><option value='MD' >Maryland</option><option value='MA' >Massachusetts</option><option value='MI' >Michigan</option><option value='MN' >Minnesota</option><option value='MS' >Mississippi</option><option value='MO' >Missouri</option><option value='MT' >Montana</option><option value='NE' >Nebraska</option><option value='NV' >Nevada</option><option value='NH' >New Hampshire</option><option value='NJ' >New Jersey</option><option value='NM' >New Mexico</option><option value='NY' >New York</option><option value='NC' >North Carolina</option><option value='ND' >North Dakota</option><option value='OH' >Ohio</option><option value='OK' >Oklahoma</option><option value='OR' >Oregon</option><option value='PA' >Pennsylvania</option><option value='RI' >Rhode Island</option><option value='SC' >South Carolina</option><option value='SD' >South Dakota</option><option value='TN' >Tennessee</option><option value='TX' >Texas</option><option value='UT' >Utah</option><option value='VT' >Vermont</option><option value='VA' >Virginia</option><option value='WA' >Washington</option><option value='WV' >West Virginia</option><option value='WI' >Wisconsin</option><option value='WY' >Wyoming</option><option value='DC' >Washington, DC</option></select>                                                                            
                                                                             
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_email" class="text-sm">Email:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='email'  name="fields_email" id="fields_email" data-group='1'  placeholder='Email Address' required data-field='email' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                            <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="fields_phone" class="text-sm">Phone:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='tel'  name="fields_phone" id="fields_phone" data-group='1'  placeholder='Phone Number' required data-field='phone' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             
                                                                        </div>
                                                                    </div>
                                                                        
                                                                                                                                    </div>
                                                            </div>

                                                        <!--ended-->



                                                           <div class="h-7"><h2 class="m-2 font-bold text-[#6f6c6c] font-opensans">We Accept:</h2></div>
                                                            <div class="flex flex-row justify-center flex-nowrap h-12 gap-1 columns-6 place-items-center">
                                                                <div class="basis-1/6"></div>
                                                                <!-- <div>
                                                                    <div class="basis-1/6 place-items-center"><img src="./assets/images/visa.svg" class="object-scale-down max-h-9 h-16" alt="href" /></div>
                                                                </div>
                                                                <div>
                                                                    <div class="basis-1/6 place-items-center"><img src="./assets/images/master2.png" class="object-scale-down max-h-9 h-16" alt="href" /></div>
                                                                </div> -->
                                                                <div>
                                                                    <div class="basis-1/6 place-items-center"><img src="./images/cards.png" class="object-scale-down max-h-9 h-16" alt="href" /></div>
                                                                </div>
                                                                <div class="basis-1/6"></div>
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

                                                                <div class="flex flex-col" style="text-align: left; padding: 0px 1em;">
                                                                    <!-- <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">First Name:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  name='billing_first_name' data-group='1'  placeholder='First Name' required data-field='billing_first_name' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                           
                                                                              
                                                                        </div>
                                                                    </div>
                                                                       
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="first_name" class="text-sm">Last Name:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  name='billing_last_name' data-group='1'  placeholder='Last Name' required data-field='billing_last_name' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             
                                                                        </div>
                                                                    </div> -->
                                                                       
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="billing_country" class="text-sm">Country:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <select
                                                                                name='billing_country'
                                                                                class='form-control w-full border-1 border-gray-300  input-style rounded-md'
                                                                                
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
                                                                        <label data-v-faf15e1e="" for="billing_zip" class="text-sm">Zip:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='tel' id='billing_zip' name='billing_postcode' data-group='1'  placeholder='Zip / Postal' required data-field='billing_zip' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             
                                                                        </div>
                                                                    </div>
                                                                       
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="billing_address" class="text-sm">Address:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  id='billing_address' name="billing_street_address" data-group='1'  placeholder='Address' autocomplete="smarty" required data-field='billing_address' aria-autocomplete="list" class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             <ul class="address-menu" style="display:none;"></ul>
                                                                        </div>
                                                                    </div>

                                                                       
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="billing_city" class="text-sm">City:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <input value='' type='text'  id='billing_city' name='billing_city' data-group='1'  placeholder='City' required data-field='billing_city' class='form-control  w-full border-1 border-gray-300  input-style rounded-md'>                                                                            
                                                                             
                                                                        </div>
                                                                    </div>
                                                                       
                                                                    <div data-v-faf15e1e="" class="form-group col-span-12 relative">
                                                                        <label data-v-faf15e1e="" for="billing_state" class="text-sm">State:</label>
                                                                        <div data-v-faf15e1e="" class="relative">
                                                                             <select name='billing_state' required class='form-control   w-full border-1 border-gray-300  input-style rounded-md' data-field='state' data-group='1'  id='billing_state' data-default='' placeholder='State'>
                                                                                <option value=''>Select a State</option>
                                                                                <option value="AL" onclick="">Alabama (AL)</option>
                                                                                <option value="AK" onclick="">Alaska (AK)</option>
                                                                                <option value="AS" onclick="">American Samoa (AS)</option>
                                                                                <option value="AZ" onclick="">Arizona (AZ)</option>
                                                                                <option value="AR" onclick="">Arkansas (AR)</option>
                                                                                <!-- <option value="AE-A" onclick="">Armed Forces Africa (AE)</option>
                                                                                <option value="AA" onclick="">Armed Forces Americas (AA)</option>
                                                                                <option value="AE-C" onclick="">Armed Forces Canada (AE)</option>
                                                                                <option value="AE-E" onclick="">Armed Forces Europe (AE)</option>
                                                                                <option value="AE-M" onclick="">Armed Forces Middle East (AE)</option>
                                                                                <option value="AP" onclick="">Armed Forces Pacific (AP)</option> -->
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
                                                                                <option value="WY" onclick="">Wyoming (WY)</option>
                                                                            </select>                                                                                     
                                                                        </div>
                                                                    </div>
                                                                       
                                                            </div>
                                                            </div>
                                                            <!----><!----><!---->
                                                            <h2 class="text-left pl-[0.8em] font-[600] mt-5">Payment Information</h2>

                                                            <div data-v-faf15e1e="" class="flex flex-col pl-3 pr-3 mt-3" style="padding: 0px 0.7em; margin-top: 1em;">
                                                                <label data-v-faf15e1e="" for="cc_type" class="text-left text-xs">Card Type:</label>
                                                                <div class="flex flex-row space-x-4">
                                                                <div data-v-0bda78a8="" class="form-group col-span-12 focus:outline-none basis-1/2 text-left">
                                                                <div data-v-faf15e1e="" class="relative">
                                                                        <select name="cc_type" id="cc_type" required class='bg-white focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded' data-group='1'  data-default=''>
                                                                        <option value = "visa" >Visa</option>
                                                                        <option value = "master" >Master Card</option>
                                                                        <option value = "discover" >Discover</option>
                                                                        <option value = "amex">American Express</option>
                                                                    </select>                                                                                     
                                                                </div>
                                                                </div>
                                                                </div>
                                                            </div>

                                                            <div data-v-d70e9656="" class="form-group col-span-12 relative" style="padding: 0px 0.7em; margin-top: 1em;">
                                                                <label data-v-d70e9656="" for="cc_number" class="text-sm" style="font-size: 0.75em; font-weight: 400; margin-right: 16.5em;">Card Number:</label>
                                                                <div data-v-d70e9656="" class="relative">
                                                                    <input
                                                                        data-v-d70e9656=""
                                                                        name="cc_number" id="cc_number"
                                                                        required
                                                                        type="tel"
                                                                        class="w-full border-1 border-gray-300 focus:border-[#51cbee] focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm read-only:bg-gray-200 read-only:border-gray-200 read-only:ring-gray-200 required"
                                                                        
                                                                        placeholder="Card Number"
                                                                        pattern="(\D*\d){15,}"
                                                                        style="border: 1px solid gray;"
                                                                    />
                                                                    <!----><!---->
                                                                </div>
                                                            </div>
                                                            <p class="text-red-500 font-bold my-2 text-[0.8em] leading-[1.2em] text-left px-4"></p>
                                                            <div class="flex flex-col pl-3 pr-3 mt-3">
                                                                <label for="fields_expmonth" class="text-left text-xs">Card Expiry Date:</label>
                                                                <div class="flex flex-row space-x-4 relative">
                                                                    <div class="w-1/2 relative">
                                                                        <div data-v-9605e01c="" class="form-group col-span-12">
                                                                            <!---->
                                                                            <div data-v-9605e01c="" class="relative">
                                                                                <select
                                                                                    data-v-9605e01c=""
                                                                                    class="bg-white border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded"
                                                                                    required=""
                                                                                    name="fields_expmonth" id="fields_expmonth"
                                                                                    style="padding-bottom: 1px; padding-top: 1px; border: 1px solid gray;"
                                                                                    onchange="update_expire();"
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
                                                                    <div class="w-1/2 relative">
                                                                        <div data-v-9605e01c="" class="form-group col-span-12">
                                                                            <!---->
                                                                            <div data-v-9605e01c="" class="relative">
                                                                                <select
                                                                                    data-v-9605e01c=""
                                                                                    class="bg-white border-gray-300 focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm w-full shadow h-[42.6px] flex-1 w-full rounded"
                                                                                    required=""
                                                                                    name="fields_expyear" id="fields_expyear"  onchange="update_expire();"
                                                                                    style="padding-bottom: 1px; padding-top: 1px; border: 1px solid gray;"
                                                                                >
                                                                                <option value="">Year</option><?php  for($i = date('Y'); $i < date('Y') + 15; $i++) { ?><option value="<?php  echo $i - 2000; ?>"><?php  echo $i; ?></option><?php  } ?>

                                                                                </select>
                                                                                <!----><!---->
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex flex-col pl-3 pr-3 mt-3">
                                                                <label for="cvv" class="text-left text-xs">CVV:</label>
                                                                <div class="flex flex-row space-x-4">
                                                                    <div data-v-0bda78a8="" class="form-group col-span-12 focus:outline-none basis-1/2 text-left">
                                                                        <!---->
                                                                        <div data-v-0bda78a8="" class="relative">
                                                                            <input
                                                                                data-v-0bda78a8=""
                                                                                class="w-full border-2 border-gray-300 focus:border-[#51cbee] focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-md shadow-sm read-only:bg-gray-200 read-only:border-gray-200 read-only:ring-gray-200 shadow flex-1 w-full rounded required"
                                                                                required=""
                                                                                pattern="[0-9]*"
                                                                                type="tel"
                                                                                id="cc_cvv" name="cc_cvv"
                                                                                maxlength="4"
                                                                                placeholder="CVV"
                                                                                style="border: 1px solid gray;"
                                                                            />
                                                                            <!----><!---->
                                                                        </div>
                                                                    </div>
                                                                    <div class="basis-1/2 underline text-sm text-left cursor-pointer flex flex-col justify-center text-slate-400">
                                                                        <a href="#vmodal" id='what-is-cvv' data-modal-url="cvv.php"><p class="text-grey-700 font-[400]">Where can I find my Security Code?</p></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex flex-row justify-center mt-3">
                                                                <img id="secure-lock" src="./assets/images/lock-img.svg" class="w-2.5 h-2.5 mt-0.5" alt="href" /><label for="secure-lock" class="ml-2 text-xs">Secure 256-bit SSL Encryption</label>
                                                            </div>
                                                            <div>
                                                                <div class="h-20 mt-3 ml-2 mr-2 mb-2 rounded-[5px] from-amber-300 to-amber-500 bg-gradient-to-b">
                                                                    <div class="text-white text-xl relative place-items-center">
                                                                        <!---->
                                                                        <button type="submit" class="h-20 font-medium indent-[10px] leading-[1.15] text-[22px] font-roboto-normal">RUSH MY ORDER!</button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="flex flex-row justify-center" style="display: none;"><input id="vip-checkbox" type="checkbox" class="enable w-3.5 h-3.5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" value="" checked="checked"><label for="vip-checkbox" class="ml-2 text-xs font-[600]">Become A VIP &amp; Save 20%!</label></div>
                                                           
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!---->
                                        </div>
                                    </div>
                                </div>
                            </div>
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
            Customer Service: <a href="tel:18442483710">1-844-248-3710</a>  </p>
        <p class="footerlinks">
            <a href="#vmodal" data-modal-url="/shared/terms-conditions2.php">Terms &amp; Conditions</a> |
            <a href="#vmodal" data-modal-url="/shared/privacy-policy.php">Privacy Policy</a> |
            <a href="#vmodal" data-modal-url="/shared/customer-service.php">Contact Us</a> |
            <a href="#vmodal" data-modal-url="/shared/guarantee1.php">365 Day Satisfaction Guarantee</a>
			
			        </p>
    </div>
</footer>


<script src="./assets/js/jquery.min.js"></script>
<script type="text/javascript" src="./js/lib/jquery-ui-1.13.2.min.js"></script>
<script src="./assets/js/app.min.js"></script>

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
            
            <div><img src='./assets/images/secure.png' width='400'></div>
        </div>
    </div>
</div>

<div id="vmodal-shipping-form" style="visibility: hidden; position: absolute; top: 0;">
    <div class='error-message'></div>
    
    <!-- <form method='post' class='update-shipping-form' action='https://tryGluco Maxum.com/'>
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
    </form> -->
</div>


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
    
	var submitting = false;
	
    /* $('.show-after-load').hide();
    
    setTimeout(function() {
        $('.show-after-load').fadeIn('fast');    
    }, 500);
    
    var submitting = false; */
    
    $(function() {
		vmodal();
		
        /* if ($('[data-state]').length) {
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
        }    */         
        
        $.validate( {
            modules: "html5",
            scrollToTopOnError: false,
            validateOnBlur: true,
            errorMessagePosition: "top"
        } );
        
        $('#zip,#fields_zip,[name*=zip],[name*=Zip]').mask( '00000' );
        $('#phone,#fields_phone,[name*=phone],[name*=Phone]').mask( '(000) 000-0000' );
                
        $('#cc_number').mask('0000 0000 0000 0009');
        //$('#ccexp').mask('00 / 00');
        $('#cc_cvv').mask('000');  
        
        /* $('#ccnum').on('blur', function() {
            $('#3ds_ccnum').val( $(this).val().replace(/[^0-9]/g, ''));    
        }); */
        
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
        
                $('input[name*="zip"]').blur(function(e) {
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
    
    /*$('.prospect-form,.checkout-form,.upsell-form,.full-checkout-form').submit(function(e) {
        e.preventDefault();
        
		var self = this;
		
        $('#vmodal').html($('#vmodal-submitting').html());
		

		softModal.open('#vmodal');
		
        if ($(self).hasClass('prospect-form')) {
            vmodal_msg('Submitting Your Information');
          
            
        } else {
           
        }
        
        submit_form(self);

    });*/
    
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

    function form_validator()
    {
        $('#vmodal').html($('#vmodal-submitting').html());
		softModal.open('#vmodal');
        if (!submitting) {
            submitting = true;
            //softModal.open('#vmodal-submitting');
            //$('#cc_number').val().replace(/\s/g, "");
            $('#cc_number').unmask();
            document.opt_in_form.submit();
            //$('form[name="opt_in_form"]').submit();
            /* var param_arr = $(self).serializeArray();

            if (typeof threeds_result === 'object') {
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
            });*/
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
                    <!---->
                </body>
                <!----><!---->
            </div>
        </div>
        <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->
        <script type="text/javascript">
            $(document).ready(function(){
                if ($('#vip-checkbox').is(':checked')){
                    $('.prd1').find('.unit-price').html('$39.76');
                    $('.prd2').find('.unit-price').html('$53.28');
                    $('.prd3').find('.unit-price').html('$59.76');
                    $('.prd1').find('.save-price').html('$210');
                    $('.prd2').find('.save-price').html('$115');
                    $('.prd3').find('.save-price').html('$59');
                    $('.prd4').find('.save-price').html('$54.99');
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product-id"));
                }else{
                    $('.prd1').find('.unit-price').html('$39.98');
                    $('.prd2').find('.unit-price').html('$53.33');
                    $('.prd3').find('.unit-price').html('$59.99');
                    $('.prd1').find('.save-price').html('$210');
                    $('.prd2').find('.save-price').html('$115');
                    $('.prd3').find('.save-price').html('$59');
                    $('.prd4').find('.save-price').html('$54.99');
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product2-id"));
                }
            });

            $('.product').click(function(){
                $('.product').removeClass('active')
                $('.product .package-info__btn').html('Select Package')
                $(this).addClass('active')
                $(this).find('.package-info__btn').html('Selected!')
                if ($('#vip-checkbox').is(':checked')){
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product-id"));
                }else{
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product2-id"));
                }
            })

            $('#vip-checkbox').change(function(){
                if ($(this).is(':checked')){
                    $('.prd1').find('.unit-price').html('$39.76');
                    $('.prd2').find('.unit-price').html('$53.28');
                    $('.prd3').find('.unit-price').html('$59.76');
                    $('.prd1').find('.save-price').html('$210');
                    $('.prd2').find('.save-price').html('$115');
                    $('.prd3').find('.save-price').html('$59');
                    $('.prd4').find('.save-price').html('$54.99');
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product-id"));
                }else{
                    $('.prd1').find('.unit-price').html('$39.98');
                    $('.prd2').find('.unit-price').html('$53.33');
                    $('.prd3').find('.unit-price').html('$59.99');
                    $('.prd1').find('.save-price').html('$210');
                    $('.prd2').find('.save-price').html('$115');
                    $('.prd3').find('.save-price').html('$59');
                    $('.prd4').find('.save-price').html('$54.99');
                    $("#custom_product_type").val($(".product-selection .active").attr("data-product2-id"));
                }
            });

            // By default OTP...
            $('#vip-checkbox').trigger('click');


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
        </script>
        <script type="text/javascript" src="js/lib/colorbox-1.6.3.js"></script>
        <!-- <script type="text/javascript" src="js/payment.js"></script> -->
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
