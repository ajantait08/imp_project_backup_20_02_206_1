<?php
include  '../config/config.php';
include '../limelight_ext/limelight.php';
if(isset($_GET['pro'])) {
	$_SESSION['prosperid'] = $_GET['pro'];
	$indexArray = unserialize(base64_decode($_GET['pro']));
}
if(isset($_GET['s']) && $_GET['s']=='success') {
	$paymentArray = unserialize(base64_decode($_GET['pro2']));
	$indexArray = unserialize(base64_decode($paymentArray['pro']));
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Health News - Is Stem Cell Renewal Real?</title>
<meta name="viewport" content="width=640, user-scalable=0">

<link rel="shortcut icon" type="image/x-icon" href="favicon.png"/>
<link rel="stylesheet" type="text/css" href="css/colorbox/colorbox.css"/>
<link rel="stylesheet" type="text/css" href="css/scm.css"/>
<link rel="stylesheet" type="text/css" href="css/upsell.css"/>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,700;1,400;1,600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet"/>

<?php
if(!isset($_SESSION['gtm_conversion_step7_tracked'])){
	$_SESSION['gtm_conversion_step7_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step6_tracked'])){
	$_SESSION['gtm_conversion_step6_tracked'] = 0;
}
if(!isset($_SESSION['gtm_conversion_step5_tracked'])){
	$_SESSION['gtm_conversion_step5_tracked'] = 0;
}
if($_SESSION['step5_purchased']){
	$mystep=5;
}
elseif(isset($_SESSION['step6_purchased']) && $_SESSION['step6_purchased']){
	$mystep=6;
}
else{
	$mystep=7;
}
$_SESSION['step8_purchased'] = false;
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/vwo.php'; ?>
<?php
if(!isset($_SESSION['PAGE_VARIABLES_SET'])){
	$_SESSION['PAGE_VARIABLES_SET'] = $mystep+1;
}
if($_SESSION['PAGE_VARIABLES_SET'] == $mystep+1){
	if(STEP8_PRODUCT_NAME == $_SESSION['PAGE_PRODUCT_NAME']){
	$_SESSION['PAGE_STAGE_NO'] = $_SESSION['PAGE_STAGE_NO'] + 1;
	}
	else{
		$_SESSION['PAGE_STEP_NO'] = $_SESSION['PAGE_STEP_NO'] + 1;
		$_SESSION['PAGE_STAGE_NO'] = 1;
		$_SESSION['PAGE_PRODUCT_NAME']=STEP8_PRODUCT_NAME;
	}
	$_SESSION['PAGE_VARIABLES_SET'] = 5;
}
?>
<!--tracked information in gtm-->
<?php if(isset($_SESSION['gtm_conversion_step'.$mystep.'_orderid']) && isset($_SESSION['gtm_conversion_step'.$mystep.'_total']) && ($_SESSION['gtm_conversion_step'.$mystep.'_tracked'] == 0 )): ?>
	<!-- Ecommerce Tracking -->
	  <script type="text/javascript">
		  dataLayer=[{
			  'transactionId': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_orderid']; ?>',
			   'transactionTotal': '<?php if($_SESSION ["sisPurchased"] == "yes" && $_SESSION['gtm_conversion_safe_tracked']==false){echo $_SESSION['gtm_conversion_step'.$mystep.'_total']+ $_SESSION['gtm_conversion_safe_total'];}else{echo $_SESSION['gtm_conversion_step'.$mystep.'_total'];} ?>',
			   'transactionProducts': [{
							'name': '<?php echo constant('STEP'.$mystep.'_PRODUCT_NAME') ; ?>',
							'sku': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_product_id']; ?>',
							'category': '<?php echo STEP1_PRODUCT_NAME ; ?>',
							'price': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_total']; ?>',
							'quantity': '1'
				   }],
			   'transactionCampaign': '<?php echo $_SESSION['gtm_conversion_step'.$mystep.'_campaign_id']; ?>',
			   'funnel': '<?php echo FUNNEL !== null ? FUNNEL : ""; ?>',
			   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
			   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
			   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME) ; ?>',
			   'previousAction': 'Purchased',
			   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
		  }];
	  </script>
	  <?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
	<?php elseif ($_SESSION['gtm_conversion_step'.$mystep.'_tracked'] == 0 ) : ?>
	<script>
	 dataLayer=[{
	   'funnel': '<?php echo FUNNEL !== null ? FUNNEL : ""; ?>',
	   'parentProduct' : '<?php echo STEP1_PRODUCT_NAME ; ?>',
	   'previousFunnelStep': 'STEP <?php echo $_SESSION['PREVIOUS_PAGE_STEP'] ; ?>',
	   'currentFunnelStep' :'STEP <?php echo ($_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME) ; ?>',
	   'previousAction': 'Declined',
	   'userID': '<?php echo $_SESSION['gtm_conversion_customer_id']; ?>'
	 }];
	</script>
	<?php $_SESSION['gtm_conversion_step'.$mystep.'_tracked'] = 1; ?>
		<!-- END: Ecommerce Tracking -->
<?php endif; ?>
<?php
$_SESSION['PREVIOUS_PAGE_STEP']=$_SESSION['PAGE_STEP_NO']."-".$_SESSION['PAGE_STAGE_NO'].STEP8_PRODUCT_NAME;		
?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm.php'; ?>
</head>
<style type="text/css">
	.up-prd-lft {
    width: 100%;
    margin: 20px 0% 0 0%;
}
.up3-t1 {
    font-size: 32px;
  
}
.up-prd-rgt {
    float: left;
    width: 100%;
    margin: 20px 0% 0 0%;
    text-align: center;
}
.pack-row p .save{ font-size: 15px; }
.pack-row p{ font-size: 16px; }
</style>

<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/gtm_noscript.php'; ?>
<!-- Postback Link to communicate back to hasoffers -->
<?php 
if(!isset($_SESSION['postback_conversion_step'.$mystep.'_tracked'])){
	$_SESSION['postback_conversion_step'.$mystep.'_tracked'] = 0;
}
if(!empty($_SESSION['gtm_conversion_step'.$mystep.'_orderid']) && (!empty($_SESSION['gtm_conversion_step'.$mystep.'_total']))){
	if($_SESSION['postback_conversion_step'.$mystep.'_tracked'] == 0){
			if (isset($indexArray['iframe']) && ($indexArray['iframe']==1||$indexArray['iframe']=="1")){
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA_IFRAME');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN_IFRAME');
			}
			elseif (isset($indexArray['iframe']) && ($indexArray['iframe']==0||$indexArray['iframe']=="0")){
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN');
			}
			else{
				if("US"==COUNTRY)$hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_USA');
				else $hoccode=constant('STEP'.$mystep.'_POSTBACK_HASH_CAN');
			}
			
			$tv_campaign =(isset($paymentArray['campaign_id']))?$paymentArray['campaign_id']:"";
			$tv_transactionId =(isset($_SESSION['click_id']))?$_SESSION['click_id']:"";
			$tv_advSub = $_SESSION['gtm_conversion_step'.$mystep.'_orderid'];
			$tv_amount = $_SESSION['gtm_conversion_step'.$mystep.'_total'];
			
			//transaction_id was point to click_id initially
			//step1_campaignId and hoccode must be set in the $trackingVariables
			$trackingVariables=array(
					'step1_campaignId'=>$tv_campaign,
					'hoccode'=>$hoccode,
					'transaction_id'=>$tv_transactionId,
					'adv_sub'=>$tv_advSub,
					'amount'=>$tv_amount
			);
			echo hasofferPostback($trackingVariables);
		$_SESSION['postback_conversion_step'.$mystep.'_tracked'] = 1;
	}
}
?>

<div class="container">
	<div class="up-top-hdr">
		SPECIAL OFFER ACTIVATED - DO NOT EXIT OR CLOSE THIS PAGE!
	</div>
	<div class="upBox">
    	    <div class="upWdt">
                    <img src="images/up-logo.png" class="up-logo">
                    <img src="images/20-years-logo.webp" alt="celebrating" class="clbrt-logo">
                </div>
                <p class="offer-title">Save Up To 62% On Our Best Selling Anti Aging Supplement Over 50,000 Satisfied Customers and Counting!</p>
                <div class="up-hd" id="order">
                    <p>Final Special Offer for New Customers Only!</p>
                </div>
                <p class="up-txt1 up-txt3" style="text-align:center">As A VIP Customer You NOW Qualify To Save Up to <strong>62% Off</strong> our <strong>High Absorption SCM</strong> <span>(MSRP $74.95/bottle)</span></p>
                <p class="up3-t1" style="text-align:center">Get EVEN MORE Blood Sugar Control<br><span>With this Super Antioxidant</span></p>
                <p class="up3-t2" style="margin-bottom:40px; text-align: center;">Doctor Recommended SCM has been shown to improve insulin sensitivity and regulate blood sugar levels</p>
                <div class="upProdBox">
<div class="up-prd-lft">
<img src="images/up3-prd(scm).png" class="up3-prd">
<img src="images/seal3.png" class="up3-seal">
<ul class="up3-list">
<li>Balance Blood Sugar</li>
<li>Boost Heart Health</li>
<li>Maximize BP Reduction</li>
<li>Increased Energy</li>
</ul>
<div class="up-prcBox">
<div class="prcDv prcDvline">
<p class="prc-txt">Retail Price:</p>
<div class="rtl-prc">
<div class="float-prc1">$74.</div>
<div class="float-prc2">95<br><span>&nbsp;each&nbsp;</span></div>
<img src="images/red-cut.png" class="up-redcut">
</div>
</div>
</div>
<div class="prd-lftBox">
<img src="images/quto-img.png" class="quto-img">
<div class="clearall"></div>
<p class="uplft-t1">SCM is especially effective at decreasing oxidative stress and balancing insulin response</p>
<p class="uplft-t2">- Dr.Oz</p>
</div>
</div>
<div class="up-prd-rgt up3-rgt">
<div class="pack-box">
<label>
<div class="pack-row">
<p><input type="radio" id="radio1Btl" name="same" class="chkbox" checked=""><span></span> Get 1 bottle SCM (1 Month Supply) @ $46.53 <span class="save">Save 37%</span></p>
</div>
</label>
<label>
<div class="pack-row">
<p><input type="radio" id="radio3Btl" name="same" class="chkbox"><span></span> Get 3 bottles SCM (3 Month Supply) @ $93.06 <span class="save">Save 58%</span></p>
</div>
</label>
<label>
<div class="pack-row">
<p><input type="radio" id="radio6Btl" name="same" class="chkbox"><span></span> Get 6 bottles SCM (6 Month Supply) @ $167.51 <span class="save">Save 62%</span></p>
</div>
</label>
</div>
<div class="clearall"></div>
<a id="addToCart" href="javascript:void(0);"><img src="images/up-btn2.png" class="up-btn pulse"></a>
</div>
</div>
<div class="clearall"></div>
<a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> No thanks, I’m not interested</a>

        <div class="up-main-content">
        	<h1 class="up-title">DOCTORS RECOMMEND <br><span style="color:#00886e;">STEM CELL FORMULA</span></h1>
            <div class="clearall"></div>
            <p class="common-para" style="margin-top:10px;"><a href="javascript:bookmarkscroll.scrollTo('ingredientsPart')">The ingredients</a> in the <a href="javascript:bookmarkscroll.scrollTo('order')">stem Cell Formula</a> help the body repair and rebuild its own stem cells.</p>
            <div class="author">
            	<img src="images/author.jpg">By Michelle Hill | Health News
            </div>
            
            <img src="images/hero.jpg" class="hero-img" style="margin-bottom:0px;">
            <p class="common-para"><strong>What is StemCell Maxum™? This unique but extremely effective combination of potent ingredients has been formulated to safely promote increased stem cell production to combat the symptoms of aging. We find out from doctors and patients, exactly what StemCell Maxum™ can do!</strong></p>
            
            <p class="skip-offer">
            	<a href="javascript:void(0);" class="no-thank">Skip to Order Summary Page Now</a>
            </p>
            <div class="clearall"></div>
            <img src="images/dr1.jpg" class="doctor-img">
            <p class="common-para"><strong>Cliff Minter, D.P.M. (retired)</strong>, graduated from Illinois College of Podiatric Medicine. Dr. Minter completed his surgical residency at the Hugar Surgery Center in the Hines Veteran Administration Hospital in Illinois before going into private practice in Ventura, CA. Stem cells are the most powerful cells in the body. We know that stem cells, once they’re circulating in the bloodstream, will travel to any area of the body that has been compromised or damaged and turn into healthy cells.</p>
            
            
            
            <p class="common-para">There have been controversial discussions about the new stem cells found in embryos, but the truth is that everyone has adult stem cells in their own bodies. We are all created from stem cells. As a child or a young adult, your body automatically releases stem cells whenever you injure yourself. That’s why you heal so fast when you are younger. After about age 35, we don’t heal as fast anymore, because the stem cells aren’t released the same way as when we were younger. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> helps all of us heal our bodies.</p>
            
            <p class="common-para">If you look at the New England Journal of Medicine, you’ll find that the number one indicator of a healthy heart is the number of stem cells circulating in the body. The stem cell rebuilding formula is the organic and all natural way to stimulate the bone marrow to release adult stem cells into the bloodstream. By taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, you can maintain optimum health and aid your body in healing itself. It’s certainly a better way to recuperate from an illness than using prescription drugs, because even when a medication works, it can often be hard on your liver and the rest of your body. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> is a powerful approach to healing and good health in general. My research found it to be one of the greatest ways to slow down aging that we have. Aging is nothing more than the breaking down of cells. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> combats that action. As cells break down, the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> replaces them with healthy cells. This is the greatest, most natural anti-aging method I know. I was skeptical at first, but the results I’ve personally seen in people I’ve talked with have been wideranged. Lots of people have reported an increase in energy and better sleeping patterns. I’ve seen people with arthritis in various parts of their bodies reverse the disease, and people with asthma end up with their lungs totally clear.</p>
            
            <p class="common-para">One person that was on oxygen almost 24/7 is now totally off of oxygen. Two ladies who suffered badly from PMS told me they were 100 percent symptom free within weeks of starting the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>. Two people I know had “tennis elbow” resolved within two weeks instead of six to nine months. It makes sense, because stem cells go to whatever area is compromised and turn into healthy cells.I use the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> as a preventative. I’ve noticed an increase in my energy level and an improved sleeping pattern. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> has zero negative side effects, is very powerful, and we know how it works. It’s good for children as well as adults. This is the best, most natural way I know to optimum health. If you do have health challenges, it’s the best way I know of overcoming those challenges and regaining optimum health.</p>
            
            <img src="images/dr2.jpg" class="doctor-img">
            <p class="common-para"><strong>Joseph O.F. Haynes, M.D., Ph.D</strong>, Joseph O. F. Haynes, M.D., Ph.D., attended Auburn University in Montgomery, Alabama, and Ohio University in Athens, Ohio. Dr. Haynes has been trained in preventative medicine and is a certified clinical nutritionist. As a physician, I try to do whatever it takes to assist people. They come in with a condition, and I try to help them prevent themselves from becoming ill again. I always do research into products which help with recovery. </p>
            
            <p class="common-para">As a result, I stumbled across the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>. A friend used the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> because he could not use his arm. After three months, he was able to overcome his condition. After a year of being on the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> daily, he’s doing a lot better. I had back pain. I used the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> and I don’t have back pain any longer. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, when taken as a supplement, works like a police man. It seeks out problems then goes around and tries to correct them.</p>
            
            <p class="common-para">For people who are considering the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> to overcome their conditions, they may find the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> to be crucial The bottom line is that you want to feel better. If surgery is what is suggested, let us do what we can to avoid it. Surgery should be a last resort. First, give the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> a good opportunity to repair what is wrong. You may very well be able to avoid surgery altogether, like many others. I’ve seen people who have had problems with hypertension or diabetes use the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> and make dietary changes. They have controlled their conditions to the point of being off medication. Give the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> an honest try. Don’t look at it as something that won’t work. It might not be overnight, but I’m quite sure you will have results. One way or another, the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> can benefit you. It can make a difference in your life.</p>
            
            <img src="images/dr3.jpg" class="doctor-img">
            <p class="common-para"><strong>Fernando Aguila, M.D.</strong>, graduated from the University of Santa Thomas in Manila , Philippines. Dr. Aguila finished his internship at Cambridge City Hospital, Cambridge, MA and completed his residency at the New England Medical Center in Boston, MA. He obtained a fellowship in OBGYN anesthesia at the Brigham and Women’s Hospital in Boston and a fellowship in cardiothoracic anesthesia at the Cleveland Clinic Foundation in Cleveland, OH. </p>
            
            <p class="common-para">Due to a heavy patient load, I have recently found that I tire more easily, my legs are cramping, and by the time I get home, even my shoulders and rib cage hurt. I knew I had to find a way to increase my stamina, energy and vitality. A friend gave me information about the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> and how it promotes the release of stem cells in the body. One of the components apparently promotes the migration of the stem cells to tissues or organs where regeneration and repair is needed most. My attention was drawn to the fact that it can increase energy, vitality, wellness, concentration, and much more. It sounded just like what I needed. Since then, I’ve heard testimonials from others who have experienced significant improvement in their painful arthritis. They claimed the pain had became almost negligible. I heard about patients who regulated their diabetes, blood pressure, and had improvements in cardiomyopathy, congestive heart failure, and even myocardial infarctions. </p>
            
            <p class="common-para">The improvements sounded dramatic. Because of all of their testimonies, I was willing to believe it could promote wellness in the human body. I tried the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> myself. After a day of hard work, I realized I wasn’t tired at all, my legs were not aching, and I didn’t have any shoulder pain. I decided the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> must be working. I continued to take it, and was able to work so efficiently and steadily that one surgeon commented that I was moving like a ball of fire. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> gives me support physically and mentally. </p>
            
            <img src="images/hero2.jpg" class="hero-img" style="margin-bottom:0px;">
            
            <p id="ingredientsPart" class="common-para">The ingredients in the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> help the body repair and rebuild its own stem cells:</p>
            <p class="common-para"><strong>Asragalus: </strong>Promotes stem cells, helps in the anti-aging process, and aids in lowering blood sugar.</p>
            <p class="common-para"><strong>Pterocarpus Marsupium Bark (Indian Kino Tree):</strong> Lowers blood sugar, shrinks tumors, lowers triglycerides, and lowers LDL cholesterol. </p>
            <p class="common-para"><strong>Pine Bark:</strong> Provides antioxidants that overcome free radical damage and are anti-inflammatory. </p>
            <p class="common-para"><strong>L-Theanine:</strong> An anti-aging amino acid that aids in enhancing memory. </p>
            
            <p class="qt-txt">
            	As we age, the body releases fewer and fewer Adult Stem Cells, the body’s rebuilding tools.<br><br>
The Stem Cell Formula helps overcome the aging process by promoting the release of additional Adult Stem Cells in the body.
            </p>
            
            <p class="subHeading">Personal Experiences with the <span>stem cell formula</span></p>
            <div class="clearall"></div>
            <img src="images/dr4.jpg" class="doctor-img">
            <p class="common-para"><strong>Physically Reborn Gerrit Woning</strong>   
        I am sixty eight years old and have uncontrollable diabetes. Fifty units of insulin three to five times a day couldn’t keep my blood sugar level normal. It would soar over 300, and the insulin could only bring it down to the mid200 range. I developed high blood pressure and was losing my eyesight from my unstable blood sugar. After ten days on the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, I was able to bring my blood sugar level down to 150 to 160. After six weeks, I could control my sugar levels at 120 to 140 with less than 30 units of insulin. Within eight weeks, I didn’t need to take insulin anymore. </p>
           
            <p class="common-para">Since then, I can maintain normal blood sugar levels without medication. My vision has cleared and the floaters in my eyes are completely gone. My blood pressure, which was 212 over 150, is now down to 110 over 60. I also suffer from arthritis. I had been a professional soccer player in the Netherlands where I injured my knees. Later, in my handyman business, I had trouble using step ladders to install ceiling fans and the like. I would have so much swelling and pain in my knees, that I would have to literally crawl up the steps to get home. Six weeks after starting the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, I went off pain medication totally. The swelling went down, and it looks as though I have my soccer legs back. The other day I was “carded” for my Senior Citizens Discount at a restaurant! I feel like I’m 39 or younger! The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> has revolutionized my life. I feel like I am physically reborn.</p>
            
            <div class="clearall"></div>
            <img src="images/dr5.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Regaining the Feeling of Youth Ed Garza</strong> I was an athlete in high school and college during my twenties. But when I turned thirty five, I felt like I had aged overnight. I had no energy and couldn’t sleep. I had horrible cramps in my legs along with poor circulation. On top of all that, I have asthma I gave up asthma medication years ago because of the side effects, so I suffered all these years, waking up every morning nauseated, with mucus buildup so bad that I would cough until I vomited.I worried because Type II diabetes runs in my family. </p>
            
            <p class="common-para">I craved sodas and drank one or two liters a day. My vision became so blurry, I couldn’t read a phone book or numbers on a business card. I started taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> and right away I noticed a tingling in my legs. My craving for soda vanished, and I thought wow, that is strange. That night I slept seven hours straight, not having to get up once to go to the bathroom. When I woke up, I had no nausea, mucus buildup or vomiting. </p>
            
            <p class="common-para">Now four months later, my legs are mine again. I have no more cramps, and my circulation has improved. I have so much energy, I can jog now. My vision has improved so much I can read the phone book and business cards without trouble. I’m excited about life. I feel like I’m in my twenties again, the way I should feel.</p>
            
            <img src="images/hero3.jpg" class="hero-img">
            <div class="clearall"></div>
            <img src="images/dr6.jpg" class="doctor-img">
            <p class="common-para"><strong>I Can Read Without My Glasses - Marjorie Son</strong> </p>
            <p class="common-para">I am sixty and am visually impaired. I’ve worn glasses since age ten, due to being very near sighted and having an astigmatism as well. Without glasses, I have to hold reading material three inches from my nose to see it clearly. After including the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> in my diet, my vision is improving. It sounds impossible, I know, but after five weeks I can definitely recognize a difference. Without my glasses, I can now read literature ten inches from my nose! I’m so excited! </p>
            
            <p class="common-para">Before I discovered the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, I couldn’t see the veins on a leaf, nor blades of grass without my glasses due to my inability to focus on nearby objects. Now I can. In addition to my stronger eyesight, I also sleep through the night longer without interruption, have improved elimination, think more clearly, and people tell me that I look younger. I have very little gray hair and few wrinkles. I credit all this improvement to the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>.	 </p>
            
            <div class="clearall"></div>
            <img src="images/dr7.jpg" class="doctor-img">
            <p class="common-para"><strong>Running With a Bum Knee - Kenny Gaddy</strong> </p>
            <p class="common-para">I have a bum knee. Over the years it has taken a lot of punishment from playing different sports. My knee would buckle walking upstairs, feeling like the cartilage between the bones was missing. I used to run a lot, but I hadn’t been able to lately because of the pain. After three days of taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I walked upstairs without my knee buckling or feeling any pain.</p>
            
            <p class="common-para"><strong>I was pleasantly surprised at the strength in my knee, so to test it, I ran up the stairs. I was so excited! When I get up in the morning now, I hit the floor running. Nothing but the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> could have brought about that improvement.</strong></p>
            
             <div class="clearall"></div>
            <img src="images/dr8.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Saving My Life - Terri Branch</strong> </p>
            
            <p class="common-para">I suffer from Idiopathic Thrombocytopenic Purpura (ITP). It began with blood in my mouth and hemorrhaging under the skin of my lower legs. My hematologist discovered that my platelet count was down to four thousand. A normal count is around four hundred thousand. My doctors set up an emergency bone marrow test, which ruled out several deadly diseases and indicated that my spleen was destroying my platelets, thinking they were foreign intruders.</p>
            
            <p class="common-para">Autoimmune disorders can cause the immune system to attack in strange ways. Removing my spleen bought me twelve years of remission. Eventually, I came out of remission when my platelet count fell to a hundred and eight thousand. I struggled to maintain a safe level, taking high doses of steroids and other treatments, but eventually the count fell to a critical low. I started taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> and my platelet count rose. When it got back up to nearly one hundred thousand, I quit taking the steroids. <strong>I expect the count to continue rising, and I believe that the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> is saving my life.</strong></p>
            
          
            <div class="clearall"></div>
            <img src="images/dr9.jpg" class="doctor-img">
            
            <p class="common-para"><strong>I Amazed My Doctors  - Barry Jones</strong></p>
            
            <p class="common-para"> "While working as a contractor and builder, I accidentally fell five and half stories. I broke my back in two places, cracked four ribs, and shattered my pelvis. My major organs were displaced, including my heart. At first, people thought I was dead, but the Lord spared my life. Doctors said it was a miracle. </p>
            
   
            <p class="common-para">I was told my left leg would be paralyzed, and I would need pain medication for a year. Surgeries and therapies were scheduled, to pre vent total paralysis. After my mother brought me of the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>, I reduced my pain medication until I needed none at all. I followed through with physical therapy, and the doctors were amazed at my recovery, especially when I began to walk on both feet unassisted. </p>
            
            <p class="common-para">I’m really blessed for having the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a>. I am now looking forward to an almost complete recovery which was not anticipated in the beginning!"</p>
            
            
            <div class="clearall"></div>
            <img src="images/dr10.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Lung Function Greatly Improved - Lawrence Ashdown</strong></p>
            
            <p class="common-para">"I am seventy five, and for many years I’ve suffered from a serious lung disease related to emphysema. A section of my lungs capture air, but doesn’t release it, so the air expands and compresses the rest of the lung so it can’t function well. This caused me to breathe very heavily, especially when sleeping, and restricted my daily activities.</p>
            
   
            <p class="common-para">A breath analyzer test and chest x-ray showed that I had lost 45 percent of my lung capacity. The doctor said there was no activity in one section of my lungs. I was told there is no cure and no medication for my condition. Due to medical restrictions and the advise of my doctor, we decided against removing that part of my lung.</p>
            
            <p class="common-para">Within three weeks of starting on the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I noticed a definite improvement. I could walk much farther without stopping to rest. My doctor tested the oxygen level in my blood and found it had increased. He discovered some activity in the part of my lungs that showed none before. I am now breathing better and don’t hear that rattling sound in my lungs. All the congestion is cleared up. Since then, I started an exercise program, and even though I push the limit, I have no soreness or stiffness in my arms, shoulders, or legs. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> has given me a much brighter outlook for the future."
            </p>
            
            
            <div class="clearall"></div>
            <img src="images/dr11.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Chest Tightness Gone - Jim Parker</strong></p>
            
            <p class="common-para"> "My interest in alternative health care started thirty years ago after a severe bout with psoria sis and Bell’s Palsy, which left me with an eye twitch. The vision in my left eye was blurry. In addition, an old football injury had left me with chronic knee pain that made it difficult to use the stairs. I also had recurring pain in my neck, back, and joints.</p>
            
   
            <p class="common-para">Last summer, I became concerned when mowing the lawn or taking out the trash, because it caused a tightness in my chest and shortness of breath. After taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> for a couple of weeks, my knee stopped hurting. The pain is completely gone from my knee, neck, back, and joints.</p>
            
            <p class="common-para">After three months, my eyesight improved immensely, and I no longer have a twitch in my eye. I haven’t had the tightness in my chest or shortness of breath since starting the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a> The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> has improved my overall health, and I plan to take it for the rest of my life."</p>
            
            
            <div class="clearall"></div>
            <img src="images/dr12.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Muscle Damage Healed - Jay Stahler</strong> </p>
            
            <p class="common-para">"I am sixty six years old. I injured my head, neck muscles, and upper torso while working. After months of physical therapy for muscle and nerve damage , two orthopedic surgeons told me I would not have a full recovery. I needed rotor cuff surgery, as well, but decided to delay that as long as I could. I suffered with muscle spasms in my upper back and shoulder muscles until I started taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a></p>
            
   
            <p class="common-para">After six weeks, I can now sleep on either side all night long without pain. I’ve regained so much arm movement, I’ve rejected the idea of surgery. I also have much more energy. My muscles have relaxed and don’t hurt anymore. I believe I have healed, thanks to the <br><a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a>"</p>
            
            
            <div class="clearall"></div>
            <img src="images/dr13.jpg" class="doctor-img">
            
            <p class="common-para"><strong>Help for Diabetes and Tinnitus - DeWayne Flint</strong></p>
            
            <p class="common-para"> " I am sixty six years old and have serious health problems. Fifteen years ago, I was diagnosed with Type II diabetes. My average blood sugar level has been 179. My feet, legs and hands are always cold and painful. In addition, I need surgery for an enlarged prostate. I also suffer from tinnitus-a roaring and squealing in the ears for which specialists did nothing except suggest a hearing aid. Within hours of starting the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> my extremities warmed up considerably and did not hurt so much. By bedtime, my glucose levels plummeted to one hundred twenty nine. Overnight, my blood sugar levels fell another twelve points. After two weeks, my blood sugar stabilized in the normal range and all discomfort in my legs and feet disappeared.</p>
            
   
            <p class="common-para">I no longer have an enlarged prostate that problem ceased to exist. A sinus condition I have suffered from and doctored since childhood is completely gone. I now enjoy a sense of well being that I never had before. My tinnitus has improved so much that I can even hear the whispers of my grandchildren as they tell me their secrets."</p>
            
            <div class="clearall"></div>
            
            <p class="qt-txt">
            	Our Website Has Been Flooded With Stem Cell Maxum Stories In the Past Year Here's Just A Few More Of Our Readers Who Allowed Us To Share Their Stories:
            </p>
           <div class="clearall"></div>
           <p class="cmn-head">New Hope for Diabetes</p>
           <img src="images/hero4.jpg" class="hero4img">
           <p class="common-para">"I had been taking medication for diabetes and high blood pressure, which had registered at 200 over 100. Even with medication, my blood sugar levels are rarely below 200. I also felt tired and listless from colitis and Irritable Bowel Syndrome (IBS). Poor circulation kept my fingers cold all the time. I was feeling miserable, especially since I lost my husband a year ago. I miss him terribly.</p>

<p class="common-para">The first thing I noticed after starting the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> was that warmth returned to my fingers. I couldn’t believe it. It also alleviated my IBS symptoms, and I’m really excited not to be suffering from colitis. Now I’m down to once a day on my medication for diabetes, instead of twice.</p>

<p class="common-para">My blood sugar tests are averaging 140 and sometimes as low as the 80s. I’m no longer taking blood pressure medicine since my reading has dropped to 130 over 80 and my resting pulse is 60.</p>

 <p class="common-para"><strong>I feel calm and serene, with improved mental clarity. I sleep better, and I have a more positive attitude as a result of taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a> I am so grateful!"</strong><br><span>Leona Stork</span></p>
           <div class="clearall"></div>
           
           <p class="cmn-head">I Can Breathe Again</p>
           <img src="images/hero5.jpg" class="hero5img">
           <p class="common-para">"For over fifteen years I have had a chronic cough due to year round allergies. During allergy season, I couldn’t go to church or other functions, because people would think I was contagious. My coughing was so disruptive, I couldn’t sit through a meeting. Often, without treatment, I would end up with bronchitis or bronchial pneumonia within 24 to 48 hours.</p>

<p class="common-para">My immune system completely broke down, and I had fever blisters in my nose and around my mouth all of the time. I kept getting worse and had no energy at all. The doctor put me on cortisone and allergy shots, worrying that my respiratory system was going to collapse. After three years, my health did not improve.</p>

<p class="common-para"><strong>I heard about the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> and decided to try it and after three days, I realized that I was not coughing anymore. I cannot tell you how much better I can breathe. It no longer feels like somebody has a cloth over my mouth. I can feel the air going all of the way down into my lungs. I sleep soundly now because I don’t wake up gasping for breath. The added energy has allowed me to reshape my body, because I can move around so much more. I feel great!"</strong><br><span> Saundra Cleveland</span></p>
           
           <div class="clearall"></div>
           
           <p class="cmn-head">92 Years Young</p>
           <img src="images/hero6.jpg" class="hero4img">
           <p class="common-para">"I am ninety two years young and I have been dealing with many chronic health issues. I had been sick so long that sometimes I just wished to die. I was completely blind in one eye, and the other eye had only 40 percent vision at best. The doctors said there was no chance I would recover my sight. I also had problems with my hands, which were curved like I was trying to catch a baseball, and were constantly cold for the past three years. I could not move them and there was no way I could get them warm.</p>

<p class="common-para">I also had an ulcer on my ankle since I was 18 that would break into a running sore every year. My other foot had great big bunions on it. I knew that something would come up that would help me. Then, two months ago a friend brought me some of the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a></p>

<p class="common-para">I began to take two capsules every six hours, three times a day. On the second day, I began to feel heat in the palm of my hands, and on the third morning when I woke up, my hands were as straight as a 35-year-old’s. They were very warm and have not been cold since. The ulcer on my ankle has healed. There is no tightness or redness. My legs have straightened out and feel like my old legs again.</p>

<p class="common-para">But the biggest thing for me is my eyesight: I can now see out of my eye that was totally blind! I can see everything in the room and I can walk around the house without touching a piece of furniture.</p>

<p class="common-para"> <strong>I feel that it is a miracle, and I am so happy that I wish I could tell this to millions of people—especially the older people. I have so much energy, and I feel better than I did when I was fifty years old."</strong><br><span>Thelma Martin</span></p>
			<div class="clearall"></div>
            <a href="javascript:bookmarkscroll.scrollTo('order')"><img src="images/hero7.jpg" class="hero7img"></a>
            <div class="clearall"></div>
            
            <p class="qt-txt qt-txt2">
            	<span><a href="javascript:bookmarkscroll.scrollTo('order')">Stem Cell Maxum:</a></span> Can It Change your Life?
            </p>
            <div class="clearall"></div>
            <p class="cmn-head">Parkinson’s Symptoms Gone</p>
           <img src="images/hero8.jpg" class="hero5img">
           <p class="common-para">"I was diagnosed a few years ago with Parkinson’s disease. My symptoms included loss of memory, difficulty walking, and tremors. Three doctors in town, plus one at the VA, agreed I had Parkinson’s. Recently, after starting on the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I noticed a big difference.</p>

<p class="common-para">Right away, my memory got better, and my walking improved 100 percent. I found it was much easier to get in and out of cars. I went to the neurologist for my regular check up, and she put me through all kinds of tests, but they all came back clear. I showed no signs of Parkinson’s. When she rotated my joints, she said she could barely detect a problem and couldn’t believe what she was seeing.</p>

<p class="common-para">She asked what I was doing differently, and I told her about the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a> </p>

<p class="common-para"><strong>She said she would like to know more about it and told me that I would not have to come back anymore unless I wanted to. I’ll never be without the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula."</a></strong><br><span> George Guyatt</span></p>


			<div class="clearall"></div>
           <p class="cmn-head">Liver Spots Fading Away</p>
           <img src="images/hero9.jpg" class="hero4img">
           <p class="common-para">"Shortly after beginning the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I happened to burn myself on a hot coffeepot. Within minutes, a huge blister appeareda bubble filled with fluid. Later that afternoon, I looked down at my finger, and the one inch bubble was completely gone. In fact, I couldn’t remember which finger had been burned! I was amazed that an injury could heal up so quickly.</p>

<p class="common-para">Six months after I added the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> to my regime, I noticed the liver spots on my hands and wrists slowly fading I’ve never heard of this happening. It appears my body is healing itself slowly and consistently from the inside out. My husband, age fifty four, noticed after three weeks using the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> that the dark spots on his face gently washed off when cleaning his skin. The skin underneath was brand new.</p>

<p class="common-para"><strong> We had no expectations when we started the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> but we are happy with the results."</strong><br><span> Maryanne Maldonad</span></p>		


			<div class="clearall"></div>
            <p class="cmn-head">Aid for Sinus Problems</p>
           <img src="images/hero10.jpg" class="hero5img">
           <p class="common-para">"I am a cranial sacral therapist who works on spines. I became interested in cranial sacral therapy after a serious spinal injury. My neck actually collapsed, and I had to have a metal plate put in it. I ended up with numbness down my legs and on the bottoms of my feet. My legs and feet felt cold all of the time. When I took the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I began to feel the warmth coming back into my legs, clear down to my toes something I hadn’t felt since my accident twelve years ago.</p>

<p class="common-para">My nerves and circulation seemed to finally heal. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> gave me more energy, too. In addition to the spinal injury, I have suffered from chronic sinusitis. When I went to bed at night, I always had to choose between taking medications that have side effects or not being able to breathe. I hated waking up with a terrible headache. After I tried the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I noticed that the sinus pressure lessened and my head seemed clearer. My sinuses began to drain, and I could blow my nose.</p>

<p class="common-para"><strong> What a blessing! I’m looking forward to greater and better things from the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a> I thank the Lord for it. I don’t ever want to have to go without the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula again.</a></strong>"<br><span>Glenda Gray</span></p>
			<div class="clearall"></div>
            <a href="javascript:bookmarkscroll.scrollTo('order')"><img src="images/hero11.jpg" class="hero7img hero11-marg"></a>
            
            <a href="javascript:bookmarkscroll.scrollTo('order')"><img src="images/btn.png" class="btn pulse"></a>
            
            <div class="clearall"></div>
           <p class="cmn-head">I Had Two Months to Live</p>
          <img src="images/hero12.jpg" class="hero4img">
           <p class="common-para">"Seven years ago, I was told that I only had two months to live. I had two brain tumors and was treated with chemotherapy and radiation, which left my head numb and deteriorated my eyesight. I lost hearing in my right ear. The treatments burned my sinuses and nasal passages, and my breathing was shallow. Some foods would cause seizures. The side effects were worse than the disease. I sat at home under a blanket like a depressed vegetable.</p>

<p class="common-para">I had no balance and, when I did get up, I had to walk with a cane. The best I could do was ride a three wheel bike for one block before returning for a nap.</p>

<p class="common-para"> <strong>Within 12 hours of trying the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> my vision got sharper, and in a week or so, 80 percent of my eyesight returned. My cataract disappeared. I could breathe again. I regained 50 percent of my hearing and my strength increased dramatically. Soon, I was riding my bike every day for three miles. My doctor said that I had the best MRI that I had had in five years. The <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula</a> is a miracle."</strong><br><span> Ian Seitman</span></p>		



			<div class="clearall"></div>
            <p class="cmn-head">My Doctor and I Were Both in Shock</p>
           <img src="images/hero13.jpg" class="hero5img">
           <p class="common-para">"I had a lot of complications following open heart surgery, which led to a lot of ongoing health issues. I am on a daily regimen of checking my blood pressure, being aware of rapid heart rate, and weighing myself to watch for weight gain caused by fluid increases, among other things. I have blood work done on a regular basis. I have tried many nutritional products that I thought would help me, but they didn’t. However, when I was introduced to the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula,</a> I knew I had to try it.</p>

<p class="common-para">I had blood work done before I started taking the <a href="javascript:bookmarkscroll.scrollTo('order')">stem cell formula.</a> Three months later, I had blood work done again.</p>

<p class="common-para"><strong> All my numbers had decreased significantly and were in the normal ranges. My doctor and I were both in shock. My depression is now in check and I’m working on losing weight. I have reduced the number of medications I have to take and I feel better over all."</strong><br><span> Herb Farrell</span></p>

            <a href="javascript:bookmarkscroll.scrollTo('order')"><img src="images/hero15.jpg" class="hero7img hero11-marg"></a>
            <a href="javascript:bookmarkscroll.scrollTo('order')"><img src="images/btn.png" class="btn pulse"></a>
			<div class="clearall"></div>
            <p class="qt-txt">
            	StemCell Maxum Has A No-Questions-Asked 365 Day Satisfaction Guarantee! You Can Purchase With The Safety Of Knowing Your Purchase Is 100% Guaranteed.
            </p>
            <div class="green-sec">
            	<img src="images/365-seal.png" class="seal365">
                <p class="grn-tx1">Optimal Health & Wellness Satisfaction Guarantee</p>
                <p class="grn-tx2">All of our products come with a 365 day satisfaction guarantee! If, for any reason, you are not completely satisfied, call 1-844-248-3710 for your no-hassle return authorization.</p>
            </div>
            
            <div class="clearall"></div>
            <p class="qt-txt qt-mrg">
            	Feel Better. Improve Your Health.
            </p>
            <div class="clearall"></div>
            <p class="common-para">You don't have to take our word for it <a href="javascript:bookmarkscroll.scrollTo('order')" style="text-decoration:underline; font-weight:bold;">StemCell Maxum</a> is available risk free for a limited time discount. You can try it for yourself and see what it can do for you. Thousands of studies and reviews from around the globe have proven to us that this amazing supplement has been used for thousands of years in Asia for a reason. See the power <a href="javascript:bookmarkscroll.scrollTo('order')" style="text-decoration:underline;font-weight:bold;">StemCell Maxum</a> has!</p>
            
            <p class="ord-tx">If you’re ready to try <a href="javascript:bookmarkscroll.scrollTo('order')"><span>StemCell Maxum,</span></a> don’t hesitate. Click on the offer below to get started!</p>

            <div class="order-box" id="order">
            	<p class="ord-txt1">ORDER NOW!</p>
            	<p class="ord-txt2">RIGHT NOW, YOU CAN ORDER A SPECIAL DISCOUNTED PACKAGE</p>
            	<div class="order-sec">
	            	<div class="ord-box">
	                	<p class="ordr-txt1">BEST VALUE</p>
	                    <p class="ordr-txt2">6 Months Supply</p>
	                    <div class="botl-sec">
	                    	<img src="images/5botl.png">
	                        <img src="images/seal1.png" class="seal1">
	                    </div>
	                    <ul class="up1-prc-list">
	                        <li><p class="up1-prc-list-p1">Retail Price:</p>
	                            <p class="up1-prc-list-p2">$449.70</p>
	                             <img src="images/red-cut.png" class="red-cut">
	                         </li> 
	                         <li><p class="up1-prc-list-p1">Offer Price:</p>
	                            <p class="up1-prc-list-p3">$167.51</p>
	                         </li>   
	                     </ul>
	                     <div class="clearall"></div>
	                     <p class="you-sv">You Save $315.69</p>
	                     <div class="clearall"></div>
	                     <a href="javascript:void(0);" id="sixMnth"><img src="images/ord-btn.png" class="ord-btn pulse"></a>
	                </div>
	                <div class="ord-box">
	                	<p class="ordr-txt1">MOST POPULAR</p>
	                    <p class="ordr-txt2">3 Months Supply</p>
	                    <div class="botl-sec">
	                    	<img src="images/3botl.png">
	                        <img src="images/seal4.png" class="seal1">
	                    </div>
	                    <ul class="up1-prc-list">
	                        <li><p class="up1-prc-list-p1">Retail Price:</p>
	                            <p class="up1-prc-list-p2">$224.85</p>
	                             <img src="images/red-cut.png" class="red-cut">
	                         </li> 
	                         <li><p class="up1-prc-list-p1">Offer Price:</p>
	                            <p class="up1-prc-list-p3">$93.06</p>
	                         </li>   
	                     </ul>
	                     <div class="clearall"></div>
	                     <p class="you-sv">You Save $150.40</p>
	                     <div class="clearall"></div>
	                     <a href="javascript:void(0);" id="threeMnth"><img src="images/ord-btn.png" class="ord-btn pulse"></a>
	                </div>
	                <div class="ord-box">
	                	<p class="ordr-txt1">STARTER</p>
	                    <p class="ordr-txt2">1 Month Supply</p>
	                    <div class="botl-sec">
	                    	<img src="images/1botl.png">
	                        <img src="images/seal3.png" class="seal1">
	                    </div>
	                    <ul class="up1-prc-list">
	                        <li><p class="up1-prc-list-p1">Retail Price:</p>
	                            <p class="up1-prc-list-p2">$74.95</p>
	                             <img src="images/red-cut.png" class="red-cut">
	                         </li> 
	                         <li><p class="up1-prc-list-p1">Offer Price:</p>
	                            <p class="up1-prc-list-p3">$46.53</p>
	                         </li>   
	                     </ul>
	                     <div class="clearall"></div>
	                     <p class="you-sv">You Save $37.73</p>
	                     <div class="clearall"></div>
	                     <a href="javascript:void(0);" id="oneMnth"><img src="images/ord-btn.png" class="ord-btn pulse"></a>
	                </div>
            	</div>
          
  	  <!-- <p class="up-txt1 up-txt3" style="text-align:center">As A VIP Customer You NOW Qualify To Save Up to <strong>60% Off</strong> our <strong>High Absorption CoQ10</strong> <span>(MSRP $28.60/bottle)</span></p>
           	<p class="up3-t1" style="text-align:center">Get EVEN MORE Blood Sugar Control<br><span>With this Super Antioxidant</span></p>
            <p class="up3-t2" style="margin-bottom:40px; text-align: center;">Doctor Recommended CoQ10 has been shown to improve insulin sensitivity and regulate blood sugar levels</p>
            <div class="upProdBox">
                <div class="up-prd-lft">
                    <img src="images/up3-prd.png" class="up3-prd">
                    <img src="images/seal2.png" class="up3-seal">
                 	<ul class="up3-list">
					 	<li>Balance Blood Sugar</li>
                        <li>Boost Heart Health</li>
						<li>Maximize BP Reduction</li>
                        <li>Increased Energy</li>
                    </ul>
                    <div class="up-prcBox">
                        <div class="prcDv prcDvline">
                            <p class="prc-txt">Retail Price:</p>
                            <div class="rtl-prc">
                                <div class="float-prc1">$28.</div>
                                <div class="float-prc2">60<br><span>&nbsp;each&nbsp;</span></div>
                                <img src="images/red-cut.png" class="up-redcut">
                            </div>
                        </div>
                	</div>
                    <div class="prd-lftBox">
                        <img src="images/quto-img.png" class="quto-img">
                        <div class="clearall"></div>
                    	<p class="uplft-t1">CoQ10 is especially effective at decreasing oxidative stress and balancing insulin response</p>
                        <p class="uplft-t2">- Dr.Oz</p>
                    </div>   
                </div>
                <div class="up-prd-rgt up3-rgt">
                     <div class="pack-box">
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio1Btl" name="same" class="chkbox" checked><span></span> Get 1 bottle CoQ10 (1 Month Supply) @ $17.16 <span class="save">Save 40%</span></p>  
                             </div>
                        </label>
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio3Btl" name="same" class="chkbox"><span></span> Get 3 bottles CoQ10 (3 Month Supply) @ $14.30 ea <span class="save">Save 50%</span></p>  
                            </div>
                        </label>
                        <label>
                            <div class="pack-row">
                            <p><input type="radio" id="radio6Btl" name="same" class="chkbox"><span></span> Get 6 bottles CoQ10 (6 Month Supply) @ $11.44 ea <span class="save">Save 60%</span></p>  
                            </div>
                        </label>
                     </div>
                     <div class="clearall"></div>
                     <a id="addToCart" href="javascript:void(0);"><img src="images/up-btn2.png" class="up-btn pulse"></a>
                 </div>
            </div>
           	<div class="clearall"></div>	
            <a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> No thanks, I’m not interested</a>
			<a href="thankyou.php?<?= $_SERVER['QUERY_STRING'] ?>" class="no-thank-k">Skip to Order Summary Page Now</a> -->
            </div>
            <div class="clearall"></div>
            <div class="coment-sec">
            	<p class="coment-txt">Recent # Comments<span>Add a comment</span></p>
                <div class="coment-box">
                	<img src="images/grl1.jpg" class="grl1">
                	<p class="cmnt-txt1">Ellen Lewis</p>
                    <p class="cmnt-txt2">My husband and I have been using this for two months now, and yes, I can report, it really works! I'm so glad I found this!</p>
                    <p class="cmnt-txt3">Reply. 13 . Like . <span>12 minutes ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl2.jpg" class="grl1">
                	<p class="cmnt-txt1">Tanya Porquez</p>
                    <p class="cmnt-txt2">Totally changed our whole lives!!:):)!.</p>
                    <p class="cmnt-txt3">Reply. 6 . Like . <span>13 minutes ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl3.jpg" class="grl1">
                	<p class="cmnt-txt1">Jennifer Jackson Mercer</p>
                    <p class="cmnt-txt2">My best friend recommened this to me 3 months ago. I got it for myself and my boyfriend and and the results have been incredible!!!</p>
                    <p class="cmnt-txt3">Reply. 19 . Like . <span>25 minutes ago</span></p>
                </div>
                <div class="coment-box coment-box2">
                	<img src="images/grl4.jpg" class="grl1">
                	<p class="cmnt-txt1">Arla Cash</p>
                    <p class="cmnt-txt2">I wish I knew about this product before I spent all that money on doctors!</p>
                    <p class="cmnt-txt3">Reply.  Like . <span>46 minutes ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl5.jpg" class="grl1">
                	<p class="cmnt-txt1">Carrie Barrott</p>
                    <p class="cmnt-txt2">I can't believe this is really so cheap! I'm going to try it today!</p>
                    <p class="cmnt-txt3">Reply. 43 . Like . <span>about an hour ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl6.jpg" class="grl1">
                	<p class="cmnt-txt1">Jane Gibson</p>
                    <p class="cmnt-txt2">I saw this on the news. I think I'm going to get some for my husband... he could use a kick in the pants.</p>
                    <p class="cmnt-txt3">Reply. 3 . Like . <span>1 hour ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl7.jpg" class="grl1">
                	<p class="cmnt-txt1">Andy Keyse</p>
                    <p class="cmnt-txt2"><span>StemCell Maxum</span> worked for me too! LOL! I can't say anything more exciting. Thanks for the help!</p>
                    <p class="cmnt-txt3">Reply.  Like . <span>2 hour ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl8.jpg" class="grl1">
                	<p class="cmnt-txt1">George Williams</p>
                    <p class="cmnt-txt2">I started using this a few months ago. My wife is a much happier woman. and I am a much happier man.</p>
                    <p class="cmnt-txt3">Reply. 12 . Like . <span>3 hour ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl9.jpg" class="grl1">
                	<p class="cmnt-txt1">Kirsten Bauman Riley</p>
                    <p class="cmnt-txt2">I just ordered... I'm really hoping it works. I'm at my wits end!</p>
                    <p class="cmnt-txt3">Reply. 30 . Like . <span>2 hour ago</span></p>
                </div>
                <div class="coment-box">
                	<img src="images/grl10.jpg" class="grl1">
                	<p class="cmnt-txt1">Norma Kilgard</p>
                    <p class="cmnt-txt2">worked for us! just thought I'd let everyone know ;)</p>
                    <p class="cmnt-txt3">Reply. 53 . Like . <span>2 hour ago</span></p>
                </div>
                <div class="coment-box" style="border-bottom:none;">
                	<img src="images/grl11.jpg" class="grl1">
                	<p class="cmnt-txt1">Alanna 'martin' Payne</p>
                    <p class="cmnt-txt2">I take this stuff - I count myself so lucky - my blood pressure is down, my skin looks amazing, and i have so much energy!</p>
                    <p class="cmnt-txt3">Reply. 16 . Like . <span>2 hour ago</span></p>
                </div>
            </div>
        </div>  
    </div>
    <!-- <a href="javascript:void(0);" class="no-thank"><img src="images/no-thnx.png"> I’m not interested, go to Thank You page</a> -->
    <a href="javascript:void(0);" class="no-thank">Skip to Order Summary Page Now</a>
</div>

<footer>
    <div class="ftr-height">
        <div class="ftr-txt">
            <a href="/shared/terms-conditions2.php" class="fancybox">Terms & Conditions</a> | <a href="/shared/privacy-policy.php" class="fancybox">Privacy Policy</a> | <a href="/shared/customer-service.php" class="fancybox">Contact Us</a><br /><span>Copyright &copy; <script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> - Healthy Habits</span>
        </div>
    </div>
</footer>

<form name='opt_in_form' id='opt_in_form' action='<?php echo  @$_SERVER['PHP_SELF'];  ?>' method='post'>
	<input type="hidden" name="pro2" id="pro2" value="<?php if(isset($_GET['pro2']))echo $_GET['pro2'];?>" />
	<input type="hidden" id="nothanks" name="nothanks" value="0" />
	<input type="hidden" id="mystep" name="mystep" value="10" />
</form>

<!-- Loading Gif-->
<div id="loading" class="loading-bg" style="display:none;">
  <div class="loading-bar">
      <h2>Processing, one moment please…</h2>
  </div>
</div>

<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="js/bookmarkscroll.js"></script>
<script type="text/javascript" src="js/lib/colorbox-1.6.3.js"></script>

<script type="text/javascript">
	var $j = jQuery.noConflict();
	$j(document).ready(function() {

		function showLoadingPopup() {
	        $j('body').css('overflow', 'hidden');
	        document.getElementById('loading').style.display = 'block';
	    }

		function loading() {
	      // add the overlay with loading image to the page
	      showLoadingPopup();
	      document.opt_in_form.submit();
	  	}

	    function subparam() {
			document.getElementById('nothanks').value = '1';
			$j(".no-thank").on("click", function(){});

			setTimeout(function() {
				$j(".no-thank").on("click", function(e) {
					e.preventDefault();
					subparam();
				});
			}, 3000);

			document.opt_in_form.submit();
		}

        $j(".no-thank").on("click",function(e) {
            e.preventDefault();
            subparam();
        });

        $j("#addToCart").on("click",function(e) {
            e.preventDefault();
            loading();
				});

		$j("#radio1Btl").on("click", function(){
			$j(".up-prd-lft .up3-seal").attr("src","images/seal3.png");
			$j("#mystep").val("10");
        });

        $j("#radio3Btl").on("click", function(){
			$j(".up-prd-lft .up3-seal").attr("src","images/seal4.png");
        	$j("#mystep").val("9");
        })

        $j("#radio6Btl").on("click", function(){
			$j(".up-prd-lft .up3-seal").attr("src","images/seal1.png");
        	$j("#mystep").val("8");
        })

        $j("#oneMnth").on("click",function(e) {
            e.preventDefault();
            $j("#mystep").val("10");
            loading();
        });
        
        $j("#threeMnth").on("click",function(e) {
            e.preventDefault();
            $j("#mystep").val("9");
            loading();
        });
        
        $j("#sixMnth").on("click",function(e) {
            e.preventDefault();
            $j("#mystep").val("8");
            loading();
		});
		
		var cboxOptions = {
			width: '95%',
			height: '95%',
			maxWidth: '960px',
			maxHeight: '960px',
		}
		
		$j('a.fancybox').click(function(e){
			e.preventDefault();
			var url=$j(this).attr('href');
			$j.colorbox({
				width: cboxOptions.width,
				height: cboxOptions.height,
				maxWidth: cboxOptions.maxWidth,
				maxHeight: cboxOptions.maxHeight,
				href:url
				});
			return false;
		});
	});
</script>
</body>
</html>
