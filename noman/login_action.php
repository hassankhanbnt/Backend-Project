<?php
session_start();
include 'connection.php';

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // DB سے check کریں
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($connect, $query);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        // Session set کریں
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];

        header("Location: dashboard.php"); // Login successful
        exit;
    } else {
        echo "Invalid username or password!";
    }
} else {
    echo "Please enter username and password!";
}
?>
