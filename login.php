<?php
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Admin Login
    if($role == "admin"){
        if($username == "admin" && $password == "admin123"){
            $_SESSION['admin'] = true;
            header("Location: admin.php");
            exit();
        } else {
            $error = "Invalid Admin Login!";
        }
    }

    // Student Login
    if($role == "student"){
        $_SESSION['student'] = $username;
        header("Location: feedback1.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

/* Body */
body {
    font-family: Arial;
    background: linear-gradient(to right, #4facfe, #00f2fe);
}

/* Form */
form {
    background: white;
    width: 350px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Heading */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Labels */
label {
    font-weight: 600;
    display: block;
    margin-top: 10px;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 6px;
    background: #4facfe;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

/* Hover */
button:hover {
    background: #007bff;
}

/* Error */
.error {
    color: red;
    text-align: center;
}

</style>

</head>
<body>

<form method="POST">

<h2>Login</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>

<label>Login As</label>
<select name="role">
    <option value="student">Student</option>
    <option value="admin">Admin</option>
</select>

<button type="submit">Login</button>

</form>

</body>
</html>