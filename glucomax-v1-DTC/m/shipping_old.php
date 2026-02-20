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
    <p class="innr-hdg">VERIFY YOUR SHIPPING INFO</p>
    <form action="select.php" method="post">
    <div class="trialfrmmid">
        <div class="frmelmnts1">																					
            <label>First Name&#58;</label>
            <input type="text" id="first-name" name="first name" >
        </div>        
        <div class="frmelmnts3">
            <label>Last Name&#58;</label>
            <input type="text" id="last-name" name="last name" >
        </div>       	        						
        <div class="frmelmnts2">
            <label>Address&#58;</label>
            <input type="text" id="address" name="address">
        </div>
        <div class="frmelmnts2">
            <label>Zip&#58;</label>
            <input type="text" id="address" name="zip">
        </div>
        <div class="frmelmnts2">
            <label>City&#58;</label>
            <input type="text" id="address" name="City">
        </div>          
        <div class="frmelmnts1">             
            <label>Country &#58;</label>
            <select style="width: 99%;">
                <option value="" onClick="">United States</option>
            </select>
        </div>
        <div class="frmelmnts3"  >																					
            <label>State&#58;</label>
            <select style="width: 99%;">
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
            <input type="tel" id="phone" name="phone" >
        </div>	
        <div class="frmelmnts2">
            <label>E-mail&#58;</label>						
            <input type="text" id="email" name="email"  >
        </div>
    </div>	
    <div class="clearall"></div> 
    <div class="shpbtm"> 
        <img src="images/scr-img.png" alt="">           	
        <input type="image" src="images/ship-btn.png" alt="" class="ship-btn pulse">
        <img src="images/loogs.png" alt="" class="loogs"> 
    </div>
    </form>
    <div class="legal">
         <p class="ftr-txt">
             <a href="#">Terms and Conditions</a>&nbsp;|&nbsp; 
             <a href="#">Privacy Policy</a>&nbsp;|&nbsp;
             <a href="#">Contact Us</a><br>
             <span><script type="text/javascript">var year = new Date();document.write(year.getFullYear());</script> &copy; StrictionD</span>
         </p>
    </div>
</div>  
</body>
</html>
