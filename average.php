<?php
$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$result = mysqli_query($conn,"SELECT * FROM feedback");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

$teachers = [
    1 => [], 2 => [], 3 => [], 4 => [], 5 => []
];

// Collect all ratings
while($row = mysqli_fetch_assoc($result)){

    for($t=1;$t<=5;$t++){
        for($q=1;$q<=5;$q++){
            $val = $row["t{$t}_q{$q}"];
            if($val){
                $teachers[$t][] = $val;
            }
        }
    }
}

// Calculate averages
$avg = [];

foreach($teachers as $t => $arr){
    if(count($arr) > 0){
        $avg[$t] = round(array_sum($arr)/count($arr),2);
    } else {
        $avg[$t] = 0;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Average Ratings</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#667eea,#764ba2);
}

.container {
    width: 400px;
    margin: 80px auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background: #333;
    color: white;
}

h2 {
    text-align: center;
    color: white;
}
</style>

</head>
<body>

<div class="container">

<h2>Teacher Average Ratings</h2>

<table>

<tr>
<th>Teacher</th>
<th>Average</th>
</tr>

<tr><td>Teacher 1</td><td><?= $avg[1] ?></td></tr>
<tr><td>Teacher 2</td><td><?= $avg[2] ?></td></tr>
<tr><td>Teacher 3</td><td><?= $avg[3] ?></td></tr>
<tr><td>Teacher 4</td><td><?= $avg[4] ?></td></tr>
<tr><td>Teacher 5</td><td><?= $avg[5] ?></td></tr>

</table>

</div>

</body>
</html>