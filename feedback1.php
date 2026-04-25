<?php
session_start();
$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$teacher_id = 1;
$t = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM teachers WHERE id=$teacher_id"));
$q = mysqli_query($conn,"SELECT * FROM questions WHERE teacher_id=$teacher_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback 1</title>

<style>
body { font-family: Arial; background: linear-gradient(135deg,#667eea,#764ba2); }
.container { display:flex; justify-content:center; gap:30px; margin-top:50px; }
.form-box { background:white; width:420px; padding:25px; border-radius:12px; }
input,select { width:100%; padding:10px; margin:8px 0; }
button { width:100%; padding:10px; background:#667eea; color:white; border:none; }
.rating-box { background:white; padding:15px; border-radius:10px; }
</style>

</head>
<body>

<div class="container">
<div class="form-box">

<form method="POST" action="feedback2.php">

<h2><?= $t['name'] ?></h2>

<input type="email" name="email" placeholder="Enter Email" required>

<?php $i=1; while($row=mysqli_fetch_assoc($q)){ ?>

<label>Q<?= $i ?>. <?= $row['question'] ?></label>

<select name="t1[<?= $row['id'] ?>]" required>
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

<div class="rating-box">
5 Excellent<br>4 Very Good<br>3 Average<br>2 Poor<br>1 Very Poor
</div>

</div>
</body>
</html>