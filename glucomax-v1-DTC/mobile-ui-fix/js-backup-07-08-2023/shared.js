var $j = jQuery.noConflict();

$j(function() {
  window.addEventListener('popstate', function(event) {
	   history.pushState(null, null, window.location);
   }
 );

  window.history.forward(-1);
});

showLoadingPopup = function() {
  $j('body').css('overflow', 'hidden');
  $j('#loading').show();
}
