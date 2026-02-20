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
?>
<!DOCTYPE html>
<html lang="en" style="">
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
<link rel="shortcut icon" href="../flow_assets/3dcaefc96f40/logo.png" type="image/x-icon"> 
<meta name="robots" content="noindex,nofollow">


<link rel="stylesheet" href="../assets/vanilla-modal/modal.css">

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
         <link rel="stylesheet" href="./assets/css/CcPageMobile.css" data-navigate-track="reload" />
        <style type="text/css">#nprogress {
                pointer-events: none;
            }

            #nprogress .bar {
                background: #4b5563;

                position: fixed;
                z-index: 1031;
                top: 0;
                left: 0;

                width: 100%;
                height: 2px;
            }

            #nprogress .peg {
                display: block;
                position: absolute;
                right: 0px;
                width: 100px;
                height: 100%;
                box-shadow: 0 0 10px #4b5563, 0 0 5px #4b5563;
                opacity: 1;

                -webkit-transform: rotate(3deg) translate(0px, -4px);
                -ms-transform: rotate(3deg) translate(0px, -4px);
                transform: rotate(3deg) translate(0px, -4px);
            }

            #nprogress .spinner {
                display: block;
                position: fixed;
                z-index: 1031;
                top: 15px;
                right: 15px;
            }

            #nprogress .spinner-icon {
                width: 18px;
                height: 18px;
                box-sizing: border-box;

                border: solid 2px transparent;
                border-top-color: #4b5563;
                border-left-color: #4b5563;
                border-radius: 50%;

                -webkit-animation: nprogress-spinner 400ms linear infinite;
                animation: nprogress-spinner 400ms linear infinite;
            }

            .nprogress-custom-parent {
                overflow: hidden;
                position: relative;
            }

            .nprogress-custom-parent #nprogress .spinner,
            .nprogress-custom-parent #nprogress .bar {
                position: absolute;
            }

            @-webkit-keyframes nprogress-spinner {
                0% {
                    -webkit-transform: rotate(0deg);
                }
                100% {
                    -webkit-transform: rotate(360deg);
                }
            }
            @keyframes nprogress-spinner {
                0% {
                    transform: rotate(0deg);
                }
                100% {
                    transform: rotate(360deg);
                }
            }
        </style>
    <?php
    //session variables for tracking only
    $_SESSION['PAGE_STEP_NO']=1;
    $_SESSION['PAGE_STAGE_NO']=0;
    $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
    $_SESSION['PREVIOUS_PAGE_STEP']="";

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
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
            <body data-v-896156a5="">
                <!---->
                <div data-v-896156a5="" id="pagecontainer" class="choose-p">
                    <div data-v-896156a5="" id="ccpagepixel"></div>
                    <div data-v-896156a5="" id="top-1">
                        <header data-v-896156a5="" class="header">
                            <div data-v-896156a5="" class="header__warning" style="border-top: 40px solid rgb(241, 241, 241);"></div>
                            <div data-v-896156a5="" class="container row">
                                <img data-v-896156a5="" src="../flow_assets/3dcaefc96f40/custom_image_1.png" alt="" class="header__logo" style="position: relative; top: -12px;" />
                            </div>
                        </header>
                        <div data-v-896156a5="" class="breadcrumbs">
                            <ul data-v-896156a5="" class="breadcrumbs__list">
                                <li data-v-896156a5="" class="breadcrumbs__item breadcrumbs__item_active"><span data-v-896156a5="">Select Package</span></li>
                                <li data-v-896156a5="" class="breadcrumbs__item breadcrumbs__item_2"><span data-v-896156a5="">Qualify Now</span></li>
                                <li data-v-896156a5="" class="breadcrumbs__item breadcrumbs__item_3"><span data-v-896156a5="">Confirm Order</span></li>
                            </ul>
                        </div>
                        <p data-v-896156a5="" class="text-1">Approved</p>
                    </div>
                    <div data-v-896156a5="" class="linebreak" style="margin: 11px 0px 5px;"></div>

                    <div data-v-896156a5="" class="package package1 prd1" data-order-type="1" style="background-color: rgb(248, 241, 135); padding-top: 8px;" onclick="location.href='info-ship.php?product=C<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
                        <div data-v-896156a5="" class="package__left">
                            <span data-v-896156a5="" class="package__name">Package 1</span><span data-v-896156a5="" class="package__coll">3 BOTTLES</span><span data-v-896156a5="" class="package__free">+ Get 3 Free!</span>
                            <span data-v-896156a5="" class="package__subtitle"></span>
                            <span data-v-896156a5="" class="package__price"><i data-v-896156a5="" class="price unit-price" style="font-style: normal;">$39.99</i><span data-v-896156a5="">/per bottle*</span></span>
                            <span data-v-896156a5="" class="package__stock">In Stock - Sell Out Risk: High</span>
                        </div>
                        <div data-v-896156a5="" class="package__right">
                            <div data-v-896156a5="" class="bottle-block clearfix">
                                <div data-v-896156a5="">
                                    <div
                                        data-v-896156a5=""
                                        class="package__bottle bottles3"
                                        style="background-image: url('../flow_assets/3dcaefc96f40/custom_image_2.png');"
                                    ></div>
                                    <!---->
                                </div>
                                <div data-v-896156a5="" class="package__bottle">
                                    <div data-v-896156a5="" class="bonus">BONUS</div>
                                    <div data-v-896156a5="" class="bonus-border">
                                        <div data-v-896156a5="" class="bonus-free">
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="save-blockk">
                                                    <div data-v-896156a5="" class="save-price">$210</div>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="bottles2-bonus">
                                                    <div
                                                        data-v-896156a5=""
                                                        class="customBottle bottles2"
                                                        style="
                                                            height: 72px;
                                                            width: 100%;
                                                            background-image: url('../flow_assets/3dcaefc96f40/custom_image_2.png');
                                                        "
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-896156a5="" class="retail-block">
                                <span data-v-896156a5="" class="shipping-block"><span data-v-896156a5="">Free shipping</span></span>
                            </div>
                        </div>
                        <span data-v-896156a5="" class="package-btn btn_pulse" style="padding-top: 2px;">YES - CHOOSE THIS PACKAGE &gt;&gt;</span>
                    </div>

                    <div data-v-896156a5="" class="package package1 prd2" data-order-type="1" style="background-color: rgb(255, 255, 255); padding-top: 8px;" onclick="location.href='info-ship.php?product=B<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
                        <div data-v-896156a5="" class="package__left">
                            <span data-v-896156a5="" class="package__name">Package 2</span><span data-v-896156a5="" class="package__coll">2 BOTTLES</span><span data-v-896156a5="" class="package__free">+ Get 2 Free!</span>
                            <span data-v-896156a5="" class="package__subtitle"></span>
                            <span data-v-896156a5="" class="package__price"><i data-v-896156a5="" class="price unit-price" style="font-style: normal;">$47.49</i><span data-v-896156a5="">/per bottle*</span></span>
                            <span data-v-896156a5="" class="package__stock">In Stock - Sell Out Risk: High</span>
                        </div>
                        <div data-v-896156a5="" class="package__right">
                            <div data-v-896156a5="" class="bottle-block clearfix">
                                <div data-v-896156a5="">
                                    <div
                                        data-v-896156a5=""
                                        class="package__bottle bottles3"
                                        style="background-image: url('../flow_assets/3dcaefc96f40/custom_image_4.png');"
                                    ></div>
                                    <!---->
                                </div>
                                <div data-v-896156a5="" class="package__bottle">
                                    <div data-v-896156a5="" class="bonus">BONUS</div>
                                    <div data-v-896156a5="" class="bonus-border">
                                        <div data-v-896156a5="" class="bonus-free">
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="save-blockk">
                                                    <div data-v-896156a5="" class="save-price">$115</div>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="bottles2-bonus">
                                                    <div
                                                        data-v-896156a5=""
                                                        class="customBottle bottles2"
                                                        style="
                                                            height: 72px;
                                                            width: 100%;
                                                            background-image: url('../flow_assets/3dcaefc96f40/custom_image_4.png');
                                                        "
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-896156a5="" class="retail-block">
                                <span data-v-896156a5="" class="shipping-block"><span data-v-896156a5="">Free shipping</span></span>
                            </div>
                        </div>
                        <span data-v-896156a5="" class="package-btn1" style="padding-top: 2px;">YES - CHOOSE THIS PACKAGE &gt;&gt;</span>
                    </div>

                    <div data-v-896156a5="" class="package package1 prd3" data-order-type="1" style="background-color: rgb(255, 255, 255); padding-top: 8px;" onclick="location.href='info-ship.php?product=A<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
                        <div data-v-896156a5="" class="package__left">
                            <span data-v-896156a5="" class="package__name">Package 3</span><span data-v-896156a5="" class="package__coll">1 BOTTLE</span><span data-v-896156a5="" class="package__free">+ Get 1 Free!</span>
                            <span data-v-896156a5="" class="package__subtitle"></span>
                            <span data-v-896156a5="" class="package__price"><i data-v-896156a5="" class="price unit-price" style="font-style: normal;">$64.99</i><span data-v-896156a5="">/per bottle*</span></span>
                            <span data-v-896156a5="" class="package__stock">In Stock - Sell Out Risk: High</span>
                        </div>
                        <div data-v-896156a5="" class="package__right">
                            <div data-v-896156a5="" class="bottle-block clearfix">
                                <div data-v-896156a5="">
                                    <div
                                        data-v-896156a5=""
                                        class="package__bottle bottles3"
                                        style="background-image: url('../flow_assets/3dcaefc96f40/custom_image_6.png');"
                                    ></div>
                                    <!---->
                                </div>
                                <div data-v-896156a5="" class="package__bottle">
                                    <div data-v-896156a5="" class="bonus">BONUS</div>
                                    <div data-v-896156a5="" class="bonus-border">
                                        <div data-v-896156a5="" class="bonus-free">
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="save-blockk">
                                                    <div data-v-896156a5="" class="save-price">$59</div>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="bottles2-bonus">
                                                    <div
                                                        data-v-896156a5=""
                                                        class="customBottle bottles2"
                                                        style="
                                                            height: 72px;
                                                            width: 100%;
                                                            background-image: url('../flow_assets/3dcaefc96f40/custom_image_7.png');
                                                        "
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-896156a5="" class="retail-block">
                                <span data-v-896156a5="" class="shipping-block"><span data-v-896156a5="">Free shipping</span></span>
                            </div>
                        </div>
                        <span data-v-896156a5="" class="package-btn1" style="padding-top: 2px;">YES - CHOOSE THIS PACKAGE &gt;&gt;</span>
                    </div>

                    <?php if(isset($_GET['special']) && $_GET['special']=="251b")  :?>
                    <div data-v-896156a5="" class="package package1 prd4" data-order-type="1" style="background-color: rgb(255, 255, 255); padding-top: 8px;" onclick="location.href='info-ship.php?product=O<?php if($_SERVER['QUERY_STRING']) { echo "&".$_SERVER['QUERY_STRING']; } ?>'">
                        <div data-v-896156a5="" class="package__left">
                            <span data-v-896156a5="" class="package__name">Package 4</span><span data-v-896156a5="" class="package__coll">1 BOTTLE</span><span data-v-896156a5="" class="package__free">- SAVE 68%</span>
                            <span data-v-896156a5="" class="package__subtitle"></span>
                            <span data-v-896156a5="" class="package__price"><i data-v-896156a5="" class="price unit-price" style="font-style: normal;">$25.00</i><span data-v-896156a5="">/per bottle*</span></span>
                            <span data-v-896156a5="" class="package__stock">In Stock - Sell Out Risk: High</span>
                        </div>
                        <div data-v-896156a5="" class="package__right">
                            <div data-v-896156a5="" class="bottle-block clearfix">
                                <div data-v-896156a5="">
                                    <div
                                        data-v-896156a5=""
                                        class="package__bottle bottles3"
                                        style="background-image: url('../flow_assets/3dcaefc96f40/custom_image_6.png');"
                                    ></div>
                                    <!---->
                                </div>
                                <div data-v-896156a5="" class="package__bottle">
                                    <div data-v-896156a5="" class="bonus">BONUS</div>
                                    <div data-v-896156a5="" class="bonus-border">
                                        <div data-v-896156a5="" class="bonus-free">
                                            <div data-v-896156a5="" class="full">
                                                <span data-v-896156a5="" class="package__subtitle" style="padding: 15px;color:#f704b6;font-weight:700">1 month Protection Plus</span>
                                            </div>
                                            <!-- <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="save-blockk">
                                                    <div data-v-896156a5="" class="save-price">$59</div>
                                                    
                                                </div>
                                            </div>
                                            <div data-v-896156a5="" class="half">
                                                <div data-v-896156a5="" class="bottles2-bonus">
                                                    <div
                                                        data-v-896156a5=""
                                                        class="customBottle bottles2"
                                                        style="
                                                            height: 72px;
                                                            width: 100%;
                                                            background-image: url('../flow_assets/3dcaefc96f40/custom_image_7.png');
                                                        "
                                                    ></div>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div data-v-896156a5="" class="retail-block">
                                <span data-v-896156a5="" class="shipping-block"><span data-v-896156a5="">Free shipping</span></span>
                            </div>
                        </div>
                        <span data-v-896156a5="" class="package-btn1" style="padding-top: 2px;">YES - CHOOSE THIS PACKAGE &gt;&gt;</span>
                    </div>
                    <?php endif;?>


                    <div data-v-896156a5="" class="linebreak" style="margin: 5px 0px;"></div>
                </div>
                <div data-v-896156a5="" class="footer-in">
                    <div data-v-896156a5="" class="shipping-container">
                        <span data-v-896156a5="" class="text-xs"><strong data-v-896156a5="">Fast, Free Shipping</strong> For A Limited Time</span>
                    </div>
                    <ul data-v-896156a5="">
                        <li data-v-896156a5=""><img data-v-896156a5="" src="./assets/images/dbdd725d7b31220664b5062e9d7e5d97.svg" alt="" /></li>
                        <li data-v-896156a5=""><img data-v-896156a5="" src="./assets/images/bd25f78fcbc4ad609e6dc1ea2e66f768.svg" alt="" /></li>
                        <li data-v-896156a5=""><img data-v-896156a5="" src="./assets/images/8febc8d455a56c34a74f836b8649f8f0.svg" alt="" /></li>
                    </ul>
                </div>
                <div data-v-896156a5="" class="linebreak" style="margin: 15px 0px;"></div>
                <div data-v-896156a5="" class="secure-in">
                    <span data-v-896156a5="">
                        Secure Server <br data-v-896156a5="" />
                        Protected by <br data-v-896156a5="" />
                        SSL
                    </span>
                </div>
                <div data-v-896156a5="" class="linebreak" style="margin: 12px 0px 7px;"></div>
                <div data-v-896156a5="" id="footer">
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
        
                    $('#zip,#fields_zip,[name*=zip],[name*=Zip]').mask( '00000' );
            $('#phone,#fields_phone,[name*=phone],[name*=Phone]').mask( '(000) 000-0000' );
                
        $('#ccnum').mask('0000 0000 0000 0009');
        $('#ccexp').mask('00 / 00');
        $('#cvv').mask('000');  
        
        $('#ccnum').on('blur', function() {
            $('#3ds_ccnum').val( $(this).val().replace(/[^0-9]/g, ''));    
        });
        
        $('.prd1').find('.unit-price').html('$39.98');
        $('.prd2').find('.unit-price').html('$53.33');
        $('.prd3').find('.unit-price').html('$59.99');
        $('.prd1').find('.save-price').html('$210');
        $('.prd2').find('.save-price').html('$115');
        $('.prd3').find('.save-price').html('$59');
        $('.prd4').find('.save-price').html('$54.99');
        $('#vip-checkbox').change(function(){
            if ($(this).is(':checked')){
                $('.prd1').find('.unit-price').html('$39.98');
                $('.prd2').find('.unit-price').html('$53.33');
                $('.prd3').find('.unit-price').html('$59.99');
                $('.prd1').find('.save-price').html('$210');
                $('.prd2').find('.save-price').html('$115');
                $('.prd3').find('.save-price').html('$59');
                $('.prd4').find('.save-price').html('$54.99');
            }else{
                $('.prd1').find('.unit-price').html('$47.42');
                $('.prd2').find('.unit-price').html('$63.95');
                $('.prd3').find('.unit-price').html('$71.71');
                $('.prd1').find('.save-price').html('$110');
                $('.prd2').find('.save-price').html('$68');
                $('.prd3').find('.save-price').html('$29');
                $('.prd4').find('.save-price').html('$54.99');
            }
        })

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
    
    $('.prospect-form,.checkout-form,.upsell-form,.full-checkout-form').submit(function(e) {
        e.preventDefault();
        
		var self = this;
		
        $('#vmodal').html($('#vmodal-submitting').html());
		

		softModal.open('#vmodal');
		
        if ($(self).hasClass('prospect-form')) {
            vmodal_msg('Submitting Your Information');
/*            
            setTimeout(function() { vmodal_msg('Reserving Inventory'); }, 1500);
            setTimeout(function() { vmodal_msg('Submitting Your Information'); }, 3000);*/
        } else {
           // setTimeout(function() { vmodal_msg('Almost Done... Please Be Patient'); }, 3000);
        }
        
        submit_form(self);

    });
    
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
            
            var param_arr = $(self).serializeArray();

            /* if (typeof threeds_result === 'object') {
                for (var key in threeds_result) {
                    param_arr.push({ name: key, value: threeds_result[key] });
                }
            }

            $.ajax({
                url: '/v1/product/?ajax=1&token=d9bcee7b64055961e9fed8937a28efa2',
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
            </body>
            <!---->
        </div>
    </body>
</html>
