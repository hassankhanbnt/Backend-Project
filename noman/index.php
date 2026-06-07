<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>
<?php
    include("navber.php");
    include("links.php");
    include("main.php");
    include("footer.php");


?>