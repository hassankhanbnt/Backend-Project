

<?php
include 'connection.php';

$id =$_POST['id'];
$fullname =$_POST['fullname'];
$username =$_POST['username'];
$password =$_POST['password'];

if(!empty($id)){
    $query ="UPDATE users SET fullname='$fullname', username='$username', password='$password' WHERE id='$id'";
    if(mysqli_query($connect, $query)){
        // echo "USER UPDATE SUSSECCFULLY!";
    } else{
        // echo "ERROR: " . mysqli_error($connect);
    }
} else{

    if(!empty($fullname) && !empty($username) && !empty($password)){

    $query ="INSERT INTO users (fullname, username, password) VALUES ('$fullname', '$username', '$password')";
    if(mysqli_query($connect, $query)){
        // echo "NEW USERS ADD SUSSECCFULLY!";
      } else{
        // echo "ERROR: " . mysqli_error($connect);
      }
    }
}

header("location: index1.php");

exit;

?>