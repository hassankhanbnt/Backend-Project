<?php
$connect=mysqli_connect("localhost", "root", "", "musheer");
if(!$connect){
    die("ERROR: " . mysqli_connect_error());
}
// else{
//     echo "dataase connected susseccfully!";
// }
?>