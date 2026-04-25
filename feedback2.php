<?php
session_start();
$_SESSION['t1'] = $_POST['t1'];
$_SESSION['email'] = $_POST['email'];

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$teacher_id = 2;
$t = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM teachers WHERE id=$teacher_id"));
$q = mysqli_query($conn,"SELECT * FROM questions WHERE teacher_id=$teacher_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback 2</title>

<style>
body { font-family: Arial; background: linear-gradient(135deg,#667eea,#764ba2); }
.form-box { background:white; width:420px; margin:50px auto; padding:25px; border-radius:12px; }
input,select { width:100%; padding:10px; margin:8px 0; }
button { width:100%; padding:10px; background:#667eea; color:white; border:none; }
</style>

</head>
<body>

<div class="form-box">

<form method="POST" action="feedback3.php">

<h2><?= $t['name'] ?></h2>

<?php $i=1; while($row=mysqli_fetch_assoc($q)){ ?>

<label>Q<?= $i ?>. <?= $row['question'] ?></label>

<select name="t2[<?= $row['id'] ?>]" required>
<option value="">Select</option>
<option value="5">5</option>
<option value="4">4</option>
<option value="3">3</option>
<option value="2">2</option>
<option value="1">1</option>
</select>

<?php $i++; } ?>

<button>Next</button>

</form>

</div>
</body>
</html>