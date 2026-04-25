<?php
session_start();
$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($result)>0){
    $_SESSION['email']=$email;
    header("Location: feedback1.php");
}else{
    echo "Invalid Login";
}
?>