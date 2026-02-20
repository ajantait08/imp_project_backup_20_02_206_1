<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include $_SERVER['DOCUMENT_ROOT'] . '/shared/m1.php';

?>

<?php 
echo "test";
echo "<br />";
echo getFunnel();

echo 'server: ' . $_SERVER['SERVER_NAME'];
?>