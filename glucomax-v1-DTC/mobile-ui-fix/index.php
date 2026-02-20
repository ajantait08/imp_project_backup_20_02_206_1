<?php include("inc/top.php"); ?>

<link rel="stylesheet" type="text/css" href="css/style.css?var=1.9" >
<link rel="stylesheet" type="text/css" href="css/slick.css" >
<link rel="stylesheet" type="text/css" href="fonts/fonts.css" >
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
//session variables for tracking only

$_SESSION['PAGE_STEP_NO']=1;
$_SESSION['PAGE_STAGE_NO']=0;
$_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
$_SESSION['PREVIOUS_PAGE_STEP']="";

if(STEP1_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
    $_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
}
else{
    $_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
    $_SESSION['PAGE_STAGE_NO'] = 1;
    $_SESSION['PAGE_PRODUCT_NAME']=STEP1_PRODUCT_NAME;
}
echo " <script>dataLayer=[{
       'parentProduct' : '".STEP1_PRODUCT_NAME."',
       'funnel': '".FUNNEL."/m',
       'currentFunnelStep': 'STEP ".($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP1_PRODUCT_NAME)."'
     }]</script>";
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>

<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<div class="container">
    <div class="sec1-bg">
        <img src="images/logo.png?v=321" alt="" class="logo">
         <img src="images/20-years-logo.webp" alt="celebrating" class='clbrt-logo'>   
        <img src="images/sec1-hdg.png?version=20200421" alt="" class="sec1-hdg">
        <p class="s1-strip">Melt Away Excess Pounds, Fast</p>
        <p class="s1-txt">#1 Formula on the marketplace for managing healthy blood levels.</p>
        <img src="images/sec1-prd.png" alt="" class="sec1-prd">
        <ul class="sec1-list">
            <li>
                <span>Balances</span><br>
                Blood Sugar Levels
            </li>
            <li>
                <span>Lowers</span><br>
                Bad Cholesterol (LDL)
            </li>
            <li>
                <span>Increases</span><br>
                Good Cholesterol (HDL)
            </li>
            <li>
                <span>Reverses</span><br>
                Insulin Resistance
            </li>
            <li>
                <span>Regulates</span><br>
                Blood Pressure
            </li>
        </ul>
        <p class="excl-offr">Mobile Exclusive Offer<br>Available to U.S. Residents Only</p>
        
        
    </div>
    <div class="sec2-bg">
        <p class="s2-hdg">Do You Suffer From Any of The Following Symptoms</p>
        <img src="images/comn-hdg-bar.png" alt="" class="comn-hdg-bar">
        <ul class="s2-list">
            <li>
                <img src="images/sec2-list-img1.png" alt="">
                Have you been diagnosed with a heart problem?
            </li>
            <li>
                <img src="images/sec2-list-img2.png" alt="">
                Have you been diagnosed with Type 2 Diabetes?
            </li>
            <li>
                <img src="images/sec2-list-img3.png" alt="">
                Do you suffer from high blood sugar & blood pressure? 
            </li>
            <li>
                <img src="images/sec2-list-img4.png" alt="">
                Have you been diagnosed with a heart problem?
            </li>
        </ul>
    </div>
    <div class="sec3-bg">
        <img src="images/sec3-bar.png" alt="" class="sec3-bar">
        <p class="sec3-txt1">If you answered <span>"Yes"</span> to any of these questions! </p>
        <p class="sec3-txt2"><strong>StrictionD</strong> Can Reduce Your <strong><span>Blood Sugar</span> & Help You <span>Lose Excess Weight</span> Fast & Effectively!</strong> </p>
        <p class="comn-hdg"><span>Introducing Healthy Habits</span> StrictionD</p>
        <img src="images/comn-hdg-bar.png" alt="">
        <div class="sec3-img">
            <img src="images/sec3-img.png" alt="">
        </div>
        <p class="comn-txt"><strong>Healthy Habits StrictionD</strong> is a never before seen revolutionary formula to manage blood sugar and blood pressure levels better than any other product in the marketplace. Simply put, you will never see another product like this out there.<br><br>

We’ve sourced the most rare 100% natural ingredients that have been scientifically PROVEN to manage high blood pressure and promote overall healthy blood levels, and combined them into a breakthrough formula that is now going viral.</p>
    <p class="sec3-txt3"><span>Triple Action Formula</span><br>For Rapid Action & Results</p>
    <ul class="sec3-list">
        <li>Regulates Blood Pressure</li>
        <li>Manages Blood Sugar Levels</li>
        <li>Reduces Excess Weight & Obesity</li>
    </ul>
    </div>
    <div class="strip">
        <p class="strip-txt1"><span>Are You Ready</span><br>To Restore Your Health?</p>
        <p class="strip-txt2">Feel the difference StrictionD makes!</p>
    </div>
    <div class="sec4-bg">
        <p class="comn-hdg"><span>Benefits of Healthy Habits</span> StrictionD</p>
        <img src="images/comn-hdg-bar.png" alt="">
        <img src="images/sec4-prd-img.png" alt="" class="sec4-prd-img">
        <ul class="sec4-list">
            <li>
                <img src="images/s4-list-img1.png" alt="">
                <span><span style="color:#ef343b;">Reduces</span><br>Blood Pressure</span>
                <p><strong>StrictionD</strong> uses an
exclusive blend of the world’s most exclusive ingredients that are clinically proven to lower high blood pressure and reduce the risk of
heart disease.</p>
            </li>
            <li>
                <img src="images/s4-list-img2.png" alt="">
                <span><span style="color:#ef343b;">Regulate</span><br>Blood Sugar</span>
                <p><strong>StrictionD</strong> is by far theabsolute best formula for controlling blood sugar and reducing the risk of Type 2 Diabetes better than anything else in the market
utilizing the specific combination of ingredients and herbs inside this cutting edge formula.</p>
            </li>
            <li>
                <img src="images/s4-list-img3.png" alt="">
                <span><span style="color:#ef343b;">Lowers</span><br>Bad Cholesterol</span>
                <p>The clinically proven natural ingredients inside StrictionD have been shown to lower bad cholesterol (LDL cholesterol) without the nasty side effects you see with statins.
</p>
            </li>
            <li>
                <img src="images/s4-list-img4.png" alt="">
                <span><span style="color:#ef343b;">Increase</span><br>Good Cholesterol</span>
                <p>In order keep your blood levels healthy and sustain, we made sure to include important ingredients that promote good cholesterol (HDL Cholesterol) so you can constantly keep your blood pressure levels in a healthy state.</p>
            </li>
            <li>
                <img src="images/s4-list-img5.png" alt="">
                <span><span style="color:#ef343b;">Reverses</span><br>Insulin Resistance</span>
                <p>The main cause of Type 2 Diabetes is becoming insulin resistance. <strong>StrictionD</strong> combats insulinresistance in a way no other product has done in the industry.</p>
            </li>
            <li>
                <img src="images/s4-list-img6.png" alt="">
                <span><span style="color:#ef343b;">Supports</span><br>Weight Loss</span>
                <p>On top of the blood health benefits of StrictionD, it also promotes healthy weight loss by boosting your natural fat burning metabolism so you can be confident that you’ll live a longer healthier life without weight issues.</p>
            </li>
        </ul>
    </div>
    <div class="strip">
        <p class="strip-txt1"><span>Are You Ready</span><br>To Restore Your Health?</p>
        <p class="strip-txt2">Feel the difference StrictionD makes!</p>
    </div>
    <div class="sec5-bg">
        <p class="comn-hdg"><span>Ingredients of Healthy Habits</span> StrictionD</p>
        <img src="images/comn-hdg-bar.png" alt="">
        <p class="comn-txt">Here are some of the cutting edge ingredients inside <strong>StrictionD</strong>
that are clinically proven to provide results!</p>
        <ul class="sec5-list">
            <li>
                <img src="images/sec5-list-img1.png" alt="">
                <span><span style="color:#ef343b;">Ceylon</span><br>Cinnamon</span>
                <p>Shown to have numerous health benefits including the ability to dramatically reduce blood sugar.</p>
            </li>
            <li>
                <img src="images/sec5-list-img2.png" alt="">
                <span><span style="color:#ef343b;">Chromium</span></span>
                <p>Shown to increase insulin sensitivity by up to 17%, promoting healthy blood glucose levels.</p>
            </li>
            <li>
                <img src="images/sec5-list-img3.png" alt="">
                <span><span style="color:#ef343b;">Banaba</span><br>Leaf</span>
                <p>Clinically proven to reduce blood glucose levels by up to 30%.</p>
            </li>
            <li>
                <img src="images/sec5-list-img4.png" alt="">
                <span><span style="color:#ef343b;">Zinc</span></span>
                <p>Shown to promote a balanced insulin response.</p>
            </li>
            <li>
                <img src="images/sec5-list-img5.png" alt="">
                <span><span style="color:#ef343b;">Thiamine</span></span>
                <p>Promotes a healthy metabolism of fats, proteins, and most importantly – carbohydrates.</p>
            </li>

        </ul>
    </div>
    <div class="strip">
        <p class="strip-txt1"><span>Are You Ready</span><br>To Restore Your Health?</p>
        <p class="strip-txt2">Feel the difference StrictionD makes!</p>
    </div>
    <div class="sec6-bg">
        <p class="comn-hdg"><span>Real People. Real Results.</span><br>StrictionD</p>
        <img src="images/comn-hdg-bar.png" alt="">
        <p class="comn-txt">Here’s what everyone else is saying about the incredible results of <br><strong>StrictionD</strong></p>
        <div class="clearall"></div>
        <div class="s6-testi-in">
            <div>
                <div class="s6-testi">
                    <img src="images/testi-img1.png" alt="" class="testi-img">
                    <p class="testi-txt1">This is amazing!</p>
                    <div class="testi-cont">
                        <img src="images/testi-arw.jpg" alt="">
                        <p class="testi-txt2">“While I've only been using it for 2 weeks my fasting blood sugars have dropped from 130-145 down to 108 - 80!!! This is amazing. Can't wait to see the results after taking it for a few months.”</p>
                        <div class="clearall"></div>
                        <p class="testi-txt3"><span>Sharon Thoele</span></p>
                        <img src="images/star-img.png" alt="" class="star-img">
                    </div>
                </div>
            </div>
            <div>
                <div class="s6-testi">
                    <img src="images/testi-img2.png" alt="" class="testi-img">
                    <p class="testi-txt1">My fiancé and I are so happy.</p>
                    <div class="testi-cont">
                        <img src="images/testi-arw.jpg" alt="">
                        <p class="testi-txt2">“I bought this for my fiancé who is diabetic and has very high sugar readings and since taking <strong>StrictionD</strong> her numbers have come way down.”</p>
                        <div class="clearall"></div>
                        <p class="testi-txt3"><span>Jack Cretney</span></p>
                        <img src="images/star-img.png" alt="" class="star-img">
                    </div>
                </div>
            </div>
            <div>
                <div class="s6-testi">
                    <img src="images/testi-img3.png" alt="" class="testi-img">
                    <p class="testi-txt1">All natural solution for high blood sugar.</p>
                    <div class="testi-cont">
                        <img src="images/testi-arw.jpg" alt="">
                        <p class="testi-txt2">“Amazing! Doing for blood sugar just as advertised. Have cut down on insulin and have better control of
diabetes. Will continue using. Only taken for 1 month. Have reordered additional bottles.”</p>
                        <div class="clearall"></div>
                        <p class="testi-txt3"><span>Janice Malizia</span></p>
                        
                        <img src="images/star-img.png" alt="" class="star-img">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="strip">
        <p class="strip-txt1"><span>Are You Ready</span><br>To Restore Your Health?</p>
        <p class="strip-txt2">Feel the difference StrictionD makes!</p>
    </div>
    <div class="sec1-bg sec9-bg">
        <img src="images/logo.png" alt="" class="logo">
         <img src="images/20-years-logo.webp" alt="celebrating" class='clbrt-logo'>   
        <img src="images/sec1-hdg.png?version=20200421" alt="" class="sec1-hdg">
        <p class="s1-strip">Melt Away Excess Pounds, Fast</p>
        <p class="s1-txt">#1 Formula on the marketplace for managing healthy blood levels.</p>
        <img src="images/molecule.png" alt="" class="molecule">
        <img src="images/sec1-prd.png" alt="" class="sec1-prd">
        <ul class="sec1-list">
            <li>
                <span>Balances</span><br>
                Blood Sugar Levels
            </li>
            <li>
                <span>Lowers</span><br>
                Bad Cholesterol (LDL)
            </li>
            <li>
                <span>Increases</span><br>
                Good Cholesterol (HDL)
            </li>
            <li>
                <span>Reverses</span><br>
                Insulin Resistance
            </li>
            <li>
                <span>Regulates</span><br>
                Blood Pressure
            </li>
        </ul>
    </div>
    <div class="clearall"></div> 

    <footer>
        <div id="cta">
                <input type="image" src="images/button.png" class="btn pulse" onclick="location.href='info-ship.php?<?=($_SERVER['QUERY_STRING'])?$_SERVER['QUERY_STRING']:""?>'">
        </div>
    	<p class="clearall"></p>
        <div class="legal">
             <p class="ftr-txt">
                This product has not been evaluated by the FDA. This product is not intended to diagnose, treat, cure or prevent any disease. Results in description and testimonials may not be typical results and individual results may vary. This product is intended to be used in conjunction with a healthy diet and regular exercise. Consult your physician before starting any diet, exercise program, and taking any diet pill to avoid any health issues.
    <br><br>
             <a href="/shared/terms-conditions.php" class="fancybox">Terms and Conditions</a>&nbsp;|&nbsp;
             <a href="/shared/privacy-policy.php" class="fancybox">Privacy Policy</a>&nbsp;|&nbsp;
             <a href="/shared/customer-service.php" class="fancybox">Contact Us</a><br>
                 <span><script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> &copy; StrictionD</span>
                 <br>&nbsp;
             </p>
        </div>
    </footer>

</div>

<?php include("inc/bottom.php"); ?>

<script type="text/javascript">

jQuery(document).ready(function(){
    jQuery(document).scroll(function() {
    var $elem = jQuery('footer');
    var $window = jQuery(window);

    var docViewTop = $window.scrollTop();
    var docViewBottom = docViewTop + $window.height();

    var elemTop = $elem.offset().top;
    var elemBottom = elemTop + $elem.height();

    if (elemTop >= (docViewBottom + 20) || (elemTop + jQuery('#cta').height()) >= (docViewBottom + 134) ) {
        jQuery('#cta').css('position', 'fixed');
    } else {
        jQuery('#cta').css({'position' : 'relative'});
    }
});
	jQuery('.s6-testi-in').slick({
		dots:false,
		slidesToShow: 1,
		slidesToScroll: 1,
		autoplay: false,
		autoplaySpeed:8000,
		adaptiveHeight: true,
		fade: false,
		focusOnSelect: false,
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
