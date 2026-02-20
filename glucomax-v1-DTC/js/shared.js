var $j = jQuery.noConflict();

(function() {

  // document.getElementById('pop-up').style.display = 'none';
  // document.getElementById('pop-up2').style.display = 'none';
  // document.getElementById('pop-up3').style.display = 'none';
	//$j("#pop-up").hide();
	//$j("#pop-up2").hide();

  window.addEventListener('popstate', function(event) {
	   history.pushState(null, null, window.location);
   }
 );

  window.history.forward(-1);
})();

function showLoadingPopup() {
  $j('body').css('overflow', 'hidden');
  document.getElementById('loading').style.display = 'block';
  //$j('#loading').show();
}
