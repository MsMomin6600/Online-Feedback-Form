<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

if(!$conn){
    die("Connection Error: " . mysqli_connect_error());
}

// Delete all responses
mysqli_query($conn,"DELETE FROM feedback");

?>

<!DOCTYPE html>
<html>
<head>
<title>Clear Responses</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #ff4e50, #f9d423);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Box */
.box {
    background: white;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    width: 350px;
}

/* Heading */
h2 {
    color: red;
}

/* Button */
a {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    background: #667eea;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

a:hover {
    background: #007bff;
}
</style>

</head>
<body>

<div class="box">

<h2>All Responses Cleared!</h2>
<p>All student feedback has been deleted.</p>

<a href="admin.php">Back to Admin</a>

</div>

</body>
</html>