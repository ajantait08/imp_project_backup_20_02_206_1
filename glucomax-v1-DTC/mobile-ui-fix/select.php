<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
<meta name="viewport" content="width=640, user-scalable=0">
<title>StrictionD</title>

<link href="css/inner.css" rel="stylesheet" type="text/css">
<link href="fonts/fonts.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
</head>


<body>
<div class="container">
    <img src="images/cp-logo.png" alt="" class="innr-logo">
    <p class="timer-txt">Your Special 40% OFF Savings with FREE Shipping discount expires in: <img src="images/clock-img.png" alt=""> <span id="timer">10:00</span></p>
    <p class="sel-hdg">Select Your Package</p>
    <div class="pack-box" onclick="location.href='payment.php?pid=1'">
        <p class="pack-box-hdg">Buy 3 Bottles + <span>Get 2 Free</span></p>
        <img src="images/btl-5.png" alt="" class="sel-prd">
        <div class="prc-info">
            <p>5 Months Supply</p>
            <p>RETAIL <del>$400.00</del></p>
            <p>TODAYS PRICE $189.95</p>
            <p>$37.99/<sub>each</sub></p>
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div>
    <div class="pack-box"  onclick="location.href='payment.php?pid=2'">
        <p class="pack-box-hdg">Buy 2 Bottles + <span>Get 1 Free</span></p>
        <img src="images/btl-3.png" alt="" class="sel-prd">
        <div class="prc-info">
            <p>3 Months Supply</p>
            <p>RETAIL <del>$240.00</del></p>
            <p>TODAYS PRICE $129.99</p>
            <p>$43.33/<sub>each</sub></p>
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div>
    <div class="pack-box" onclick="location.href='payment.php?pid=3'">
        <p class="pack-box-hdg">Buy 1 Bottle</p>
        <img src="images/btl-1.png" alt="" class="sel-prd">
        <div class="prc-info">
            <p>1 Month Supply</p>
            <p>RETAIL <del>$80.00</del></p>
            <p>TODAYS PRICE $49.95</p>
            <p>$49.95/<sub>each</sub></p>
            <p>Free Shipping</p>
            <img src="images/sel-btn.png" alt="" class="sel-btn">
        </div>
    </div>
    <div class="clearall"></div> 
    <div class="legal">
         <p class="ftr-txt">
             <a href="#">Terms and Conditions</a>&nbsp;|&nbsp; 
             <a href="#">Privacy Policy</a>&nbsp;|&nbsp;
             <a href="#">Contact Us</a><br>
             <span><script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> &copy; StrictionD</span>
         </p>
    </div>
</div> 
        
<script src="js/jquery-1.12.4.min.js"></script>
<script type="text/javascript">
	var $worked = $("#timer");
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
</body>
</html>
