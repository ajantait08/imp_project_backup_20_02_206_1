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
function form_validator() {
var required_fields=new Array();
var required_fields_label=new Array();
//required fields
required_fields[0]='fields_email';
required_fields_label[0]='Email';
required_fields[1]='fields_fname';
required_fields_label[1]='First Name';
required_fields[2]='fields_lname';
required_fields_label[2]='Last Name';
required_fields[3]='fields_address1';
required_fields_label[3]='Street Address';
required_fields[4]='fields_zip';
required_fields_label[4]='Zip Code';
required_fields[5]='fields_phone';
required_fields_label[5]='Phone';
required_fields[6]='fields_state';
required_fields_label[6]='State';
required_fields[7]='fields_city';
required_fields_label[7]='City';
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
      console.log('Required fields' + required_fields.length);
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
         console.log(tempStr);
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
      console.log('Empty Fields' + empty_fields.length);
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
      var tm_check = document.getElementById('terms');
      if(tm_check && tm_check.checked==false)
      {
         AlertHandler(GetTranslation('invalid_terms'));
         return false;
      }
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
                  var label = ll('#billing_state_region').text().replace(':', '');
                  AlertHandler("Please enter your " + label);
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

                     document.opt_in_form.submit();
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

                  document.opt_in_form.submit();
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
        //ll('#loading').show();
        softModal.open('#vmodal-submitting');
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
		ll("#discountBannerPrice").html("$23.47");
	}
	else if(localStorage.getItem("popStep") == "1") {
		ll("#pop-up2").css("opacity",0);
		ll("#pop-up2").hide();

		localStorage.setItem("popStep", "2");
		ll("#discount_active").val("1");
		ll("#discountBannerPrice").html("$4.95");

		ll.ajax({
			url:'includes/discount.php',
			type:'POST',
			data: 'mystep=' + 'activate_discount'
		}).done(function(data){});
   }

	window.scrollTo(0,0);
}

function createLLProspect(){
	ll.ajax({
			url:'includes/newprospect.php',
			type:'POST',
			data: 'fields_fname=' + ll('#fields_fname').val() +
				  '&fields_lname=' + ll('#fields_lname').val() +
				  '&fields_address1=' + ll('#fields_address1').val() +
				  '&fields_city=' + ll('#fields_city').val() +
				  '&fields_state=' + ll('#fields_state').val() +
				  '&fields_zip=' + ll('#fields_zip').val() +
				  '&fields_email=' + ll('#fields_email').val() +
				  '&fields_phone=' + ll('#fields_phone').val() +
				  '&campaign_id=' + ll('#campaign_id').val() +
				  '&AFID=' + ll('#AFID').val() +
				  '&SID=' + ll('#SID').val() +
				  '&AFFID=' + ll('#AFFID').val() +
				  '&C1=' + ll('#C1').val() +
				  '&C2=' + ll('#C2').val() +
				  '&C3=' + ll('#C3').val()
		});
}

function message(dom,content){
	dom.html("<span>"+content+"</span>");
}

function maropostProspect(name, email) {
   ll.ajax({
      url: "includes/prospect_list.php?name=" + name + "&email=" + email,
      dataType: "json"
   }).done(function(data){
      if(data.status == "ok"){
      }else{
      }
   }).error(function(){
   });
}

// function createMaropostProspect() {
// 	var name = ll("#name").val();
// 	var email = ll("#email").val();

// 	var parent = ll(this).parent();

// 	message(parent,"Sending...");

// 	ll.ajax({
// 		url: "includes/email-subscription.php?name=" + name + "&email=" + email,
// 		dataType: "json"
// 	}).done(function(data){
// 		if(data.status == "ok"){
// 			message(parent,"Email successfully sent, please check your inbox.");
// 			setTimeout(function(){
// 				window.Prevent_POP=true;
// 				window.internalLink = true;
// 				window.location.href = "includes/download.php";
// 			}, 2500);
// 		}else{
// 			message(parent,"Something went wrong, please contact us at Support@Optimal-Health.com");
// 		}
// 	}).error(function(){
// 		message(parent,"Something went wrong, please contact us at Support@Optimal-Health.com");
// 	});
// }

function getUrlVars()
{
    var result = [], hash;
    var y = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
    for(var i = 0; i < y.length; i++)
    {
        hash = y[i].split('=');
        result.push(hash[0]);
        result[hash[0]] = hash[1];
    }
    return result;
}
function urlParam(e,t){t=t||window;var n=new RegExp("[&|?]"+e+"=([^&#]+)","i"),r=t.document.URL.match(n);return r?r[1]:""}
/* **************************************************functions *****************************************************************/


/*ll(document).scroll(function () {
	ll.colorbox.resize({
		width: window.innerWidth > parseInt(cboxOptions.maxWidth) ? cboxOptions.maxWidth : cboxOptions.width,
		height: window.innerHeight > parseInt(cboxOptions.maxHeight) ? cboxOptions.maxHeight : cboxOptions.height
	  });
});*/
ll(document).ready(function(){
	ll("#pop-up").hide();
	ll("#pop-up2").hide();
	ll("#pop-up3").hide();
	var obj=getUrlVars();
	if(
	(("special" in obj) && (obj["special"].substring(0,8)=="discount"||obj["special"].substring(0,8)=="DISCOUNT"))||
	(("SPECIAL" in obj) && (obj["SPECIAL"].substring(0,8)=="DISCOUNT"))
	){
		freeShipping("0.91");
	}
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
	ll('#fields_phone').mask('(999)999-9999');
	ll('#fields_zip').mask('99999')
	ll('#fields_phone').blur(function() {
		createLLProspect();
      maropostProspect(ll('#fields_fname') + ' ' + ll('#fields_fname'), ll('#fields_email'));
	});

	//disabling pop-ups on certain page exit events
	ll('a').click(function(){
		if(ll(this).attr('id') =="exitLink" || ll(this).attr('id') =="exitLink2"|| ll(this).attr('id') =="showReview"){
			window.internalLink = false;
		}
		else{
			window.internalLink = true;
		}
   });

   if ("hide" == urlParam("exit") || "no" == urlParam("exit") || "0" == urlParam("exit") || "false" == urlParam("exit") || "n" == urlParam("exit")) {
      window.internalLink = true;
      localStorage.setItem("popStep", "0");
		ll("#discount_active").val("0");
   }

	ll('form[name="opt_in_form"]').submit(function(){
		   window.internalLink = true;
	});
    ll('#lp_button_1').click(function(){
    	window.internalLink = true;
	});


	//end disabling pop-ups on certain page exit events

	window.setTimeout(function() {
			// pop up function being tied to the windows unload event
			var exitMessage = "****************************************************************************************\n\WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT! WAIT!  \n\nFor a Limited Time - Check Out our SPECIAL OFFER!! \n\nIf you are wondering why we are doing this, the simple answer is because we know once you see results, you will refer friends and family. \n\nDon't Miss Out on this LIMITED TIME SPECIAL OFFER!\n\nClick *Cancel* or *Stay* below to activate offer.\n\n****************************************************************************************";
			if(exitMessage){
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
    
    ll('#fields_zip').blur(function(){
/*      var postalCode = ll(this).val();
      var city = '';
      var province = '';

      //make a request to the google geocode api
      ll.getJSON('https://maps.googleapis.com/maps/api/geocode/json?address='+postalCode).done(function(response){
        //find the city and province
        var address_components = response.results[0].address_components;
        ll.each(address_components, function(index, component){
          var types = component.types;
          ll.each(types, function(index, type){
            if(type == 'locality') {
              city = component.long_name;
            }
            if(type == 'administrative_area_level_1') {
              province = component.short_name;
            }
          });
        });

        //pre-fill the city and province
        ll('#fields_city').val(city);
        ll('#fields_state').val(province);
      });*/
    });

   var clock = ll('.clock').FlipClock(600, {
      countdown: true
   });

   ll("#scarcityFade p").hide();
   function fades($div, cb) {
      $div.fadeIn(2000, function () {
         $div.fadeOut(2000, function () {
            var $next = $div.next();
            if ($next.length > 0) {
               fades($next, cb);
            }
            else {
               cb();
            }
         });
      });
   }
      
   function startFading($firstDiv) {
      fades($firstDiv, function () {
         startFading($firstDiv);
      });
   }

   startFading(ll("#scarcityFade p:first-child"));

});
