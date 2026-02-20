var ll = jQuery.noConflict();
var currencySymbol = 'll';

/*
* Below limelight_message array is meant to allow you to translate javascript based messages to whatever language your webform is intended for.  webForms.js is out of your control
*/
var limelight_messages=new Array();
//Error messages
limelight_messages["invalid_military"]            = 'All military states must have a city of either "APO", "FPO", or "DPO".  Please adjust your city.';    //caller inline - form_validator()
limelight_messages["invalid_email"]               = "Invalid E-mail Address";              //caller webForms.js - isValidEmail()
limelight_messages["invalid_promo"]               = "Please enter a valid promo code.";    //caller webForms.js - CheckProductCode()
limelight_messages["invalid_routing_number"]      = "Please Enter Your Routing Number";    //caller inline - form_validator()
limelight_messages["invalid_account_number"]      = "Please Enter Your Account Number";    //caller inline - form_validator()
limelight_messages["invalid_no_fields_entered"]   = "Please Fill in all fields";           //caller inline - form_validator()
limelight_messages["invalid_credit_card"]         = "Invalid credit card number";          //caller inline - form_validator()
limelight_messages["invalid_boleto"]              = "Invalid CNPJ or CPF ID";              //caller inline - form_validator()
limelight_messages["invalid_terms"]               = "Please Agree with the Terms";         //caller inline - form_validator()
limelight_messages["invalid_billing_fname"]       = "Please enter your Billing First Name";//caller inline - form_validator()
limelight_messages["invalid_billing_lname"]       = "Please enter your Billing Last Name"; //caller inline - form_validator()
limelight_messages["invalid_billing_city"]        = "Please enter your Billing City";      //caller inline - form_validator()
limelight_messages["invalid_billing_address"]     = "Please enter your Billing Address";   //caller inline - form_validator()
limelight_messages["invalid_billing_zip"]         = "Please enter your Billing Zip";       //caller inline - form_validator()
limelight_messages["invalid_billing_country"]     = "Please chooose your Billing Country"; //caller inline - form_validator()
limelight_messages["invalid_state"]               = "Please specify the state";            //caller inline - form_validator()
//Text messages
limelight_messages["txt_issue_id"]    = "Issue Id:";                           //caller webForms.js - payment_change() for solo/switch/maestro
limelight_messages["txt_cvv"]         = "Security Code:";                      //caller webForms.js - payment_change() for other card types when solo/switch/maestro are used
limelight_messages["txt_credit_card"] = "Credit Card Number:";                 //caller webForms.js - payment_change() when toggling between boleto and credit card numbers the same data element is used and label changed
limelight_messages["txt_boleto"]      = "CNPJ or CPF ID:";                     //caller webForms.js - payment_change() when toggling between boleto and credit card numbers the same data element is used and label changed
//State Labels
limelight_messages["txt_state_label_province"]      = "Province";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_county"]      = "County";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_state"]      = "State";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_island"]      = "Island";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_parish"]      = "Parish";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_region"]      = "Region";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_district"]      = "District";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_governorate"]      = "Governorate";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_division"]      = "Division";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_department"]      = "Department";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_municipality"]      = "Municipality";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_prefecture"]      = "Prefecture";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_commune"]      = "Commune";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_quarter"]      = "Quarter";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_canton"]      = "Canton";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_label_emirate"]      = "Emirate";                     //caller webForms.js - ChangeStateLabel()
limelight_messages["txt_state_select_province"]      = "Select Province";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_county"]      = "Select County";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_state"]      = "Select State";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_island"]      = "Select Island";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_parish"]      = "Select Parish";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_region"]      = "Select Region";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_district"]      = "Select District";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_governorate"]      = "Select Governorate";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_division"]      = "Select Division";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_department"]      = "Select Department";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_municipality"]      = "Select Municipality";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_prefecture"]      = "Select Prefecture";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_commune"]      = "Select Commune";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_quarter"]      = "Select Quarter";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_canton"]      = "Select Canton";                     //caller webForms.js - ChangeCountry() first selection in select box label
limelight_messages["txt_state_select_emirate"]      = "Select Emirate";                     //caller webForms.js - ChangeCountry() first selection in select box label

var required_fields=new Array();
var required_fields_label=new Array();
//required fields
required_fields[0]='cc_type';
required_fields_label[0]='Payment Type';
required_fields[1]='cc_number';
required_fields_label[1]='Credit Card Number';
required_fields[2]='cc_expires';
required_fields_label[2]='Exp. Date';
required_fields[3]='cc_cvv';
required_fields_label[3]='Security Code';

//variable used to enable or disbale popup
var internalLink = false;
var cboxOptions = {
					  width: '95%',
					  height: '95%',
					  maxWidth: '960px',
					  maxHeight: '960px',
					}
/* **************************************************functions *****************************************************************/

/*
    * AlertHandler allows you to either use a standard alert to show errors or customize to some kind of HTML version of your own
    */
   function AlertHandler(message)
   {
      alert(message);
   }
function form_validator(){
	//do not submit form if short terms agreement chackbox is unchecked
	  /*if(!(ll("#trm_agr").is(":checked"))){
		  alert("This box must be checked to complete the transaction.");
		  ll("#trm_agr").focus();
		  return false;
	  }*/
      if (document.getElementById('hasFormSubmitted').value != '')
      {
         var prevPost = new Date(document.getElementById('hasFormSubmitted').value);
         prevPost.setSeconds(prevPost.getSeconds() + 3);
         var currentTime = new Date();
         if (prevPost < currentTime)
         {
            // -- blank out the formsubmitted because user went back and forth and hidden values still cached
            document.getElementById('hasFormSubmitted').value = '';
         }
      }

      var ccReq = false;
      var empty_fields=new Array();
      var empty_field_num=new Array();
      var empty_count=0;
      var str='field indicated Cant be empty:';
      for (i=0;i<required_fields.length;i++)
      {
         var field_ref=document.getElementById(required_fields[i]);

         if (required_fields[i] == 'cc_number')
         {
            ccReq = true;
         }

         if ((required_fields[i] == 'cc_number' || required_fields[i] == 'cc_expires' || required_fields[i] == 'cc_cvv') &&
             (document.getElementById('cc_type').value == 'checking' ||
             document.getElementById('cc_type').value == 'offline' ||
             document.getElementById('cc_type').value == 'boleto'
             ))
         {
            ccReq = false;
            continue;
         }


         if (required_fields[i] == 'fields_state2')
         {
            var funcName = 'SetCountryValue2';
            if (typeof funcName == 'string' && eval('typeof ' + funcName) == 'function')
            {
               eval(funcName+'()');
            }
         }

         if (required_fields[i] == 'fields_state2' || required_fields[i] == 'fields_state') {
            if (validateMilitary(required_fields[i],'fields_city') == false)
            {
               AlertHandler(GetTranslation('invalid_military'));
               return false;
            }
         }
         if((required_fields[i] == 'fields_phone')){
            field_ref = document.getElementById('fields_phone');
            var phone_str=field_ref.value.replace('(', '');
            phone_str=phone_str.replace(')', '');
            phone_str=phone_str.replace('-', '');

            if((phone_str.length < 10 )&& (phone_str.length > 0 )){
               alert("Phone field needs to be 10 digits");
                  return false;
                  }
         }

         //catch all spaces, this is invalid
         var tempStr = field_ref.value.ltrim();

         if ((tempStr =='') || (tempStr == ' '))
         {
            var label = required_fields_label[i];
            empty_fields[empty_count] = label;
            empty_field_num[empty_count]=i;
            empty_count++;
         }
         if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value==''))
         {
            empty_fields[empty_count]=required_fields_label[i];
            empty_field_num[empty_count]=i;
            empty_count++;
         }
      }

      if (document.getElementById('cc_type'))
      {
         if (document.getElementById('cc_type').value == 'checking')
         {
            // -- checking account validation
            field_ref = document.getElementById('routing_number');
            if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value==''))
            {
               AlertHandler(GetTranslation('invalid_routing_number'));
               field_ref.focus();
               return false;
            }
            field_ref = document.getElementById('account_number');
            if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value==''))
            {
               AlertHandler(GetTranslation('invalid_account_number'));
               field_ref.focus();
               return false;
            }
         }
      }

      for (var x = 0; x < empty_fields.length; x++){
         str=str+'<br/>'+empty_fields[x];
         if(empty_fields[x] != undefined )
         {
            AlertHandler('Please Enter Your ' + empty_fields[x] + '');
            document.getElementById(required_fields[empty_field_num[x]]).focus();
         }
         else
         {
            AlertHandler(GetTranslation('invalid_no_fields_entered'));
         }
         return false;
      }

      if ( document.getElementById('cc_number')!=undefined && (ccReq || document.getElementById('cc_type').value == 'boleto'))
      {
         if (document.getElementById('cc_number').value.length<13)
         {
            if (document.getElementById('cc_type').value == 'boleto')
            {
               AlertHandler(GetTranslation('invalid_boleto'));
            }
            else
            {
               AlertHandler(GetTranslation('invalid_credit_card'));
            }
            return false;
         }
      }
      //var tm_check = document.getElementById('terms');
      //if(tm_check && tm_check.checked==false)
      //{
         //AlertHandler(GetTranslation('invalid_terms'));
         //return false;
      //}
      if (document.getElementById('radioTwo')!=undefined)
      {
         var radio2Obj = document.getElementById('radioTwo');
         if (radio2Obj.checked)
         {
            field_ref = document.getElementById('billing_street_address');
            if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == '') )
            {
               AlertHandler(GetTranslation('invalid_billing_address'));
               return false;
            }
            field_ref = document.getElementById('billing_city');
            if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == ''))
            {
               AlertHandler(GetTranslation('invalid_billing_city'));
               return false;
            }
            var state_select_is_visible = (ll('#billing_state').is(':visible') == true);
            field_ref = document.getElementById('billing_state');
            if (state_select_is_visible)
            {
               if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == ''))
               {
                  AlertHandler(GetTranslation('invalid_state'));
                  return false;
               }

               if (validateMilitary('billing_state','billing_city') == false)
               {
                  AlertHandler(GetTranslation('invalid_military'));
                  return false;
               }
            }
            var region_is_visible = (ll('#billing_state2').is(':visible') == true);
            field_ref = document.getElementById('billing_state2');
            if (region_is_visible)
            {
               if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == ''))
               {
                  var label = ll('#billing_state_region').text().replace(':', '');
                  AlertHandler("Please enter your " + label);
                  return false;
               }
               else
               {
                  //store the international region value
                  ll(new Option(ll('#billing_state2').val(), ll('#billing_state2').val())).appendTo('#billing_state').attr('selected', 'selected');
               }
            }

            field_ref = document.getElementById('billing_postcode');
            if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == ''))
            {
               AlertHandler(GetTranslation('invalid_billing_zip'));
               return false;
            }
            if (document.getElementById('billing_country')!=undefined)
            {
               field_ref = document.getElementById('billing_country');
               if((field_ref.length==0)||(field_ref.value==null) || (field_ref.value=='') || (field_ref.value.ltrim() == ''))
               {
                  AlertHandler(GetTranslation('invalid_billing_country'));
                  return false;
               }
            }

         }
      }
      if(empty_count!=0)
      {
         var diverr=document.getElementById('err');
         diverr.innerHTML='';
         diverr.innerHTML=str;
      }
      else
      {
         if (ll('#fields_email').is(':visible') == true)
         {
            var emailCheck = isValidEmail(document.forms['opt_in_form'].fields_email.value);
			if(emailCheck==false){
			 return false;
		 }
         }
         else
         {
            var emailCheck = true;
         }
         if(emailCheck)
         {
            if (document.getElementById['state_cus2']!=undefined)
            {
               if ((document.getElementById['state_cus2'].style.display == 'inline') && (document.forms['opt_in_form'].fields_state2.value.length<2))
               {
                  AlertHandler(GetTranslation('invalid_state'));
                  return false;
               }
               else
               {
                  if (document.getElementById('hasFormSubmitted').value == '')
                  {
		               //loadingTextGif();
                     var d=new Date();
                     document.getElementById('hasFormSubmitted').value = d.toUTCString();
                     document.charset = 'ISO-8859-1';

		               showLoadingPopup();
                     ll('.chk-btn').hide();
                     ll('form[name="opt_in_form"]').submit();
                  }
               }
            }
            else
            {
               if (document.getElementById('hasFormSubmitted').value == '')
               {
	              //loadingTextGif();
                  var d=new Date();
                  document.getElementById('hasFormSubmitted').value = d.toUTCString();
                  document.charset = 'ISO-8859-1';

						showLoadingPopup();
                  ll('.chk-btn').hide();
                  ll('form[name="opt_in_form"]').submit();
               }
            }
         }
      }
   }

 function loading() {
   // add the overlay with loading image to the page
   showLoadingPopup();
   document.opt_in_form.submit();
 }

 showLoadingPopup = function() {
   ll('body').css('overflow', 'hidden');
   ll('#loading').show();
}


 function loadingTextGif(){
	var counter=-1;
	ll("#exitOverlay").css('height', ll( document ).height());
	var loadingGif=document.getElementById('delivery');
	var timer = setInterval(function(){
		counter++;
		loadingTextTimer(counter);
	}, 5000);
	loadingGif.style.display = "block";
}
function loadingTextTimer(i){
	var loadingGif=document.getElementById('delivery');
	var messages = ["This may take up to 30 seconds.", "Please stand by…", "Checking product availability… ", "Validating order details…","Authorizing payment…","Completing order processing…"];
	var deliveryM = loadingGif.getElementsByTagName('p')[0];
	if(i>4){
		i=5;
	}
	deliveryM.innerHTML=messages[i];
}
function popup(url){
	cuteLittleWindow = window.open(url, "littleWindow", "location=no,width=620,height=800");
}

function freeShipping() {
   ll('#discountholder').css('display','block');

   if(localStorage.getItem("popStep") == null) {
		ll("#pop-up").css("opacity",0);
		ll("#pop-up").hide();

   	localStorage.setItem("popStep", "1");
	}
	else if(localStorage.getItem("popStep") == "1") {
		ll("#pop-up2").css("opacity",0);
		ll("#pop-up2").hide();

      localStorage.setItem("popStep", "2");
   	ll("#discount_active").val("1");

      ll.ajax({
			url:'includes/discount.php',
			type:'POST',
			data: 'mystep=' + 'activate_discount'
		}).done(function(data){});
   }

   apply_discount();
}

// function insureShiping(ele,discount_amount,amount){
	// var total=0.00;
   // if(ll(ele).is(":checked")){
		 // ll("#sis").val('on');
		 // if(ll('#discount_active').val()=="1"){
			 // total=parseFloat(Math.round((discount_amount*2) * 100) / 100).toFixed(2);
			 // ll('#total-price').html('<strong>$'+total+'</strong>');
		 // }
		 // else{
			// total=parseFloat(Math.round((amount+discount_amount) * 100) / 100).toFixed(2);
			// ll('#total-price').html('<strong>$'+total+'</strong>');
		 // }
	  // }else {
		// ll("#sis").val('off');
		// if(ll('#discount_active').val()=="1"){
			// total=parseFloat(Math.round((discount_amount) * 100) / 100).toFixed(2);
			 // ll('#total-price').html('<strong>$'+total+'</strong>');
		 // }
		 // else{
			 // total=parseFloat(Math.round((amount) * 100) / 100).toFixed(2);
			// ll('#total-price').html('<strong>$'+total+'</strong>');
		 // }
	// }
// }

function createMaropostProspect(){
	var name = ll("#name").val();
	var email = ll("#email").val();

	var parent = ll(this).parent();

	message(parent,"Sending...");

	ll.ajax({
		url: "includes/email-subscription.php?name=" + name + "&email=" + email,
		dataType: "json"
	}).done(function(data){
		if(data.status == "ok"){
			message(parent,"Email successfully sent, please check your inbox.");
			setTimeout(function(){
				window.Prevent_POP=true;
				window.internalLink = true;
				window.location.href = "includes/download.php";
			}, 2500);
		}else{
			message(parent,"Something went wrong, please contact us at Support@Optimal-Health.com");
		}
	}).error(function(){
		message(parent,"Something went wrong, please contact us at Support@Optimal-Health.com");
	});
}
function calcArriveTime(){
	   var mydate=new Date()
	mydate.setDate(mydate.getDate() + 5)
	var year=mydate.getYear()
	if (year < 1000)
	year+=1900
	var day=mydate.getDay()
	var month=mydate.getMonth()
	var daym=mydate.getDate()
	if (daym<10)
	daym="0"+daym
	var dayarray=new Array("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday")
	var montharray=new Array("January","February","March","April","May","June","July","August","September","October","November","December")
	ll(".arriveTime").html(""+montharray[month]+" "+daym+", "+year+"");
}
function urlParam(e,t){t=t||window;var n=new RegExp("[&|?]"+e+"=([^&#]+)","i"),r=t.document.URL.match(n);return r?r[1]:""}
/* **************************************************functions *****************************************************************/

ll(document).scroll(function () {
	ll.colorbox.resize({
		width: window.innerWidth > parseInt(cboxOptions.maxWidth) ? cboxOptions.maxWidth : cboxOptions.width,
		height: window.innerHeight > parseInt(cboxOptions.maxHeight) ? cboxOptions.maxHeight : cboxOptions.height
	  });
});

ll(document).ready(function(){
	calcArriveTime();
	ll("#pop-up").hide();
	ll("#pop-up2").hide();
	ll("#pop-up3").hide();
	ll('a.fancybox').click(function(e){
		e.preventDefault();
		var url=ll(this).attr('href');
		ll.colorbox({
			width: cboxOptions.width,
			  height: cboxOptions.height,
			  maxWidth: cboxOptions.maxWidth,
			  maxHeight: cboxOptions.maxHeight,
			href:url
			});
		return false;
	});
	ll(window).resize(function(){
	  ll.colorbox.resize({
		width: window.innerWidth > parseInt(cboxOptions.maxWidth) ? cboxOptions.maxWidth : cboxOptions.width,
		height: window.innerHeight > parseInt(cboxOptions.maxHeight) ? cboxOptions.maxHeight : cboxOptions.height
	  });
	});
	ll('#billing_postcode').mask('99999');

	ll('#cc_type').change(function() {
		if(ll(this).val() == "amex") {
			ll('#cc_cvv').mask('9999');
			ll('#cc_number').mask('9999-999999-99999');
		}
      else {
         ll('#cc_cvv').mask('999');
      	ll('#cc_number').mask('9999-9999-9999-9999');
      }
	});

   ll('#cc_type').trigger("change");

	// ll('#cc_cvv').mask('999');
	// ll('#cc_number').mask('9999-9999-9999-9999');

	// //timer
	// var elTimer = document.getElementById("timer");
    // var minutes = 4;
    // var seconds = 59;
    // elTimer.innerHTML = minutes + ":" + seconds;
    // var counter = setInterval(function() {
        // seconds--;
        // if(seconds == 0) {
            // minutes--;
            // seconds = 59;
        // }

        // if(minutes < 0) {
            // elTimer.innerHTML = "0:00";
            // clearInterval(counter);
        // }
        // else {
            // if(seconds < 10)
                // elTimer.innerHTML = minutes + ":0" + seconds;
            // else
                // elTimer.innerHTML = minutes + ":" + seconds;
        // }
    // }, 1000);
	// //end timer

	//disabling pop-ups on certain page exit events
	ll('a').click(function(){
		if(ll(this).attr('id') == "exitLink" || ll(this).attr('id') == "exitLink2" || ll(this).hasClass("package-select")) {
			window.internalLink = false;
		}
		else {
			window.internalLink = true;
		}
   });

   if ("hide" == urlParam("exit") || "no" == urlParam("exit") || "0" == urlParam("exit") || "false" == urlParam("exit") || "n" == urlParam("exit")) {
      window.internalLink = true;
      localStorage.setItem("popStep", "0");
		ll("#discount_active").val("0");
   }

	ll('form[name="opt_in_form"]').submit(function() {
		   window.internalLink = true;
	});
    ll('#submit').click(function(){
    	window.internalLink = true;
	});


	//end disabling pop-ups on certain page exit events

	ll("#radioOne").click(function(){
		ll("#billing-addr").css("display","none");
		});

		ll("#radioTwo").click(function(){
			ll("#billing-addr").css("display","block");

		});

		window.setTimeout(function() {
			// pop up function being tied to the windows unload event
			var exitMessage = "****************************************************************************************\n\WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT!  \n\nFor a Limited Time - Check Out our SPECIAL OFFER!! \n\nIf you are wondering why we are doing this, the simple answer is because we know once you see results, you will refer friends and family. \n\nDon't Miss Out on this LIMITED TIME SPECIAL OFFER!\n\nClick *Cancel* or *Stay* below to activate offer.\n\n****************************************************************************************";
			if(exitMessage) {
				function pageUnload() {
					if (!window.internalLink) {
						if(localStorage.getItem("popStep") == null) {
							ll("#pop-up").show();
							ll("#pop-up").animate({ opacity: 1 });
						}
                  else if(localStorage.getItem("popStep") == "1") {
							ll("#pop-up2").show();
							ll("#pop-up2").animate({ opacity: 1 });
						}
                  if(localStorage.getItem("popStep") == "2") {
							ll("#pop-up3").show();
							ll("#pop-up3").animate({ opacity: 1 });
                     window.onbeforeunload = null;
                     window.removeEventListener("mouseout", mouseoutHandler, false);
						}
						return exitMessage;
					}
				}

            if (localStorage.getItem("popStep") != "2") {
               //window.onbeforeunload = pageUnload;

   				var mouseY = 0;
   				var topValue = 0;
               var mouseoutHandler = function(e) {
                  mouseY = e.clientY;
   					if(mouseY < topValue) {
   						return pageUnload();
   					}
               };
   				//window.addEventListener("mouseout", mouseoutHandler, false);
            }
			}
		}, 5000);

		//end pop up function being tied to the windows unload event
		ll('.popclose').click(function(e) {
			ll('#pop-up3').hide();
		});

		//--- Exit Popup ------------------------
		ll('#exitPopupBtn').click(function(e){
			e.preventDefault();
         createMaropostProspect();
			return false;
      });
      
      var spd = 100;
      var spdVal = 10;
      var cntDown = 10 * 60 * spdVal;
      setInterval(function () {
         var mn, sc, ms;
         cntDown--;
         if(cntDown < 0) {
            return false;
         }
         mn = Math.floor((cntDown / spdVal) / 60 );
         mn = (mn < 10 ? '0' + mn : mn);
         sc = Math.floor((cntDown / spdVal) % 60);
         sc = (sc < 10 ? '0' + sc : sc);
         ms = Math.floor(cntDown % spdVal);
         ms = (ms < 10 ? '0' + ms : ms);
         var result = mn + ':' + sc;
         document.getElementById('time').innerHTML = result;
      }, spd);

});
