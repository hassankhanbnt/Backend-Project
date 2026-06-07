


 <?php
include 'connection.php';


$id = "";
$fullname = "";
$username = "";
$password = "";

if(isset($_GET['id'])){
$id =($_GET['id']);


$data = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM users WHERE id=$id"));
$fullname=$data['fullname'];
$username=$data['username'];
$password=$data['password'];

}
?>
<form method="POST" action="danymic_action.php">
ID: <input type="hidden" name="id" value="<?php echo $id;?>"><br>


FULLNAME:  <input type="text" name="fullname" value="<?php echo $fullname;?>"><br>
USERNAME: <input type="text" name="username" value="<?php echo $username;?>"><br>
PASSWORD: <input type="password" name="password" value="<?php echo $password;?>"><br>
    <button type="submit">SAVE</button>
</form>