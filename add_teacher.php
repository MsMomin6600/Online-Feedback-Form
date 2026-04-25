<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO teachers (name) VALUES ('$_POST[name]')");
    $msg = "Teacher Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Teacher</title>

<style>

/* Background */
body {
    font-family: Arial;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

/* Form Box */
.form-box {
    background: white;
    width: 350px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Heading */
.form-box h2 {
    margin-bottom: 20px;
}

/* Input */
.form-box input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* Button */
.form-box button {
    width: 100%;
    padding: 12px;
    background: #4facfe;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

/* Hover */
.form-box button:hover {
    background: #007bff;
}

/* Success message */
.success {
    color: green;
    margin-bottom: 10px;
}

</style>

</head>
<body>

<div class="form-box">

<h2>Add Teacher</h2>

<?php if(isset($msg)){ ?>
<p class="success"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Teacher Name" required>

<button name="add">Add Teacher</button>

</form>

</div>

</body>
</html>