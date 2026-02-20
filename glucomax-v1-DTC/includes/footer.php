<!-- <script type="text/javascript" src="js/lib/jquery-1.8.2.min.js"></script> -->
 <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.min.js"></script>
 <script type="text/javascript" src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- <script type="text/javascript" src="js/lib/jquery-ui-1.13.2.min.js"></script> -->
<script type="text/javascript" src="js/lib/jquery.maskedinput-1.4.1.min.js"></script>
<script type="text/javascript" src="js/lib/colorbox-1.6.3.js"></script>
<script type="text/javascript" src="js/lib/nocache.php"></script>
<script type="text/javascript" src="js/shared.js"></script>


<script type="text/javascript">
var elements = document.getElementsByClassName("fancybox");
var closepopbtn = document.getElementById("cboxOverlay");

var myFunction = function() {
    var body = document.getElementsByTagName("body")[0];
    body.classList.add('nwcls');
};

for (var i = 0; i < elements.length; i++) {
    elements[i].addEventListener('click', myFunction, false);
}

    var revertFunction = function() {
    var body = document.getElementsByTagName("body")[0];
    body.classList.remove('nwcls');
};

setTimeout(function(){document.getElementById("colorbox").addEventListener('click', revertFunction, false);},3000);

</script>