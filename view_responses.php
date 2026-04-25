<?php
$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$result = mysqli_query($conn,"SELECT * FROM feedback");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

// Teacher names
$names = [
    1 => "Maths-Saroj Sahoo",
    2 => "DAA-Sheetal Borhade",
    3 => "OS-Priya Wagmare",
    4 => "JS&PHP-Juhi Agarwal",
    5 => "JP-Priyanka Kumbhar"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Responses</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#667eea,#764ba2);
}

table {
    width: 95%;
    margin: 30px auto;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 8px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background: #333;
    color: white;
}

.subhead {
    background: #555;
    color: white;
}

h2 {
    text-align: center;
    color: white;
}
</style>

</head>
<body>

<h2>Student Feedback Responses</h2>

<table>

<!-- FIRST HEADER ROW -->
<tr>

<?php
for($t=1;$t<=5;$t++){
    echo "<th colspan='5'>".$names[$t]."</th>";
}
?>
</tr>

<!-- SECOND HEADER ROW -->
<tr class="subhead">
<?php
for($t=1;$t<=5;$t++){
    for($q=1;$q<=5;$q++){
        echo "<th>Q$q</th>";
    }
}
?>
</tr>

<!-- DATA -->
<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<?php
for($t=1;$t<=5;$t++){
    for($q=1;$q<=5;$q++){
        echo "<td>".$row["t{$t}_q{$q}"]."</td>";
    }
}
?>

</tr>

<?php } ?>

</table>

</body>
</html>