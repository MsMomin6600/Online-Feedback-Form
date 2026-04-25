<?php
session_start();
$_SESSION['t4'] = $_POST['t4'];

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$teacher_id = 5;
$t = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM teachers WHERE id=$teacher_id"));
$q = mysqli_query($conn,"SELECT * FROM questions WHERE teacher_id=$teacher_id");
?>

<link rel="stylesheet" href="style.css">

<form method="POST" action="submit.php">

<h2><?= $t['name'] ?></h2>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<label><?= $row['question'] ?></label>

<select name="t5[<?= $row['id'] ?>]" required>
<option value="">Select</option>
<option value="5">5</option>
<option value="4">4</option>
<option value="3">3</option>
<option value="2">2</option>
<option value="1">1</option>
</select>

<?php } ?>

<button>Submit</button>
</form>