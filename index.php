<!DOCTYPE html>
<html>
<head>
    <title>Teacher Feedback</title>
</head>
<body>

<h2>Student Feedback Form</h2>

<form method="POST" action="submit.php">

Email:
<input type="email" name="email" required><br><br>

<?php for($t=1; $t<=5; $t++) { ?>
    <h3>Teacher <?php echo $t; ?></h3>
    <?php for($q=1; $q<=5; $q++) { ?>
        Q<?php echo $q; ?>:
        <input type="number" name="t<?php echo $t; ?>_q<?php echo $q; ?>" min="1" max="5" required>
    <?php } ?>
    <br><br>
<?php } ?>

<button type="submit">Submit</button>

</form>

</body>
</html>