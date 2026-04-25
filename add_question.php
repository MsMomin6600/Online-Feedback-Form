<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

// Save Questions
if(isset($_POST['add'])){

    $teacher_id = $_POST['teacher_id'];

    for($i=1; $i<=5; $i++){
        $q = $_POST['q'.$i];

        mysqli_query($conn,"INSERT INTO questions (teacher_id, question) 
        VALUES ('$teacher_id','$q')");
    }

    $msg = "Questions Added Successfully!";
}

// Fetch teachers
$teachers = mysqli_query($conn,"SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Questions</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

.form-box {
    background: white;
    width: 400px;
    margin: 80px auto;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: #4facfe;
    color: white;
    border: none;
}

.success {
    color: green;
}
</style>

</head>
<body>

<div class="form-box">

<h2>Add Questions</h2>

<?php if(isset($msg)) echo "<p class='success'>$msg</p>"; ?>

<form method="POST">

<!-- Teacher select -->
<select name="teacher_id" required>
<option value="">Select Teacher</option>

<?php while($t=mysqli_fetch_assoc($teachers)){ ?>
<option value="<?= $t['id'] ?>">
<?= $t['name'] ?>
</option>
<?php } ?>

</select>

<!-- Questions -->
<h3>Questions?</h3>

<input type="text" name="q1" placeholder="Question 1" required>
<input type="text" name="q2" placeholder="Question 2" required>
<input type="text" name="q3" placeholder="Question 3" required>
<input type="text" name="q4" placeholder="Question 4" required>
<input type="text" name="q5" placeholder="Question 5" required>

<button name="add">Add Questions</button>

</form>

</div>

</body>
</html>