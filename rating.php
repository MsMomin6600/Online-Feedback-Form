<?php
$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

$result = mysqli_query($conn,"SELECT * FROM feedback");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

// Store teacher data
$teachers = [
    1 => [], 2 => [], 3 => [], 4 => [], 5 => []
];

// Collect ratings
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

// Calculate avg & %
$avg = [];
$percent = [];

foreach($teachers as $t => $arr){

    if(count($arr) > 0){
        $avg[$t] = round(array_sum($arr)/count($arr),2);
        $percent[$t] = round(($avg[$t]/5)*100,2);
    } else {
        $avg[$t] = 0;
        $percent[$t] = 0;
    }
}

// Teacher names
$names = [
    1 => "Maths-Saroj Sahoo",
    2 => "DAA-Sheetal Borhade",
    3 => "OS-Priya Wagmare",
    4 => "JS&PHP-Juhi Agarwal",
    5 => "JP-Priyanka Kumbhar"
];

// For graph
$labels = array_values($names);
$data = array_values($avg);
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Feedback Analysis</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#667eea,#764ba2);
}

/* Container */
.container {
    width: 800px;
    margin: 40px auto;
    text-align: center;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border: 1px solid #ccc;
}

th {
    background: #333;
    color: white;
}

/* Highlight */
.high { background: #c8f7c5; }
.low { background: #f7c5c5; }

h2 {
    color: white;
}
</style>

</head>
<body>

<div class="container">

<h2>Teacher Wise Feedback Analysis</h2>

<!-- GRAPH -->
<canvas id="chart"></canvas>

<!-- TABLE -->
<table>
<tr>
<th>Teacher</th>
<th>Average (Out of 5)</th>
<th>Percentage (%)</th>
</tr>

<?php
$max = max($avg);
$min = min($avg);

foreach($avg as $t=>$val){

    $class = "";
    if($val == $max) $class = "high";
    if($val == $min) $class = "low";
?>

<tr class="<?= $class ?>">
<td><?= $names[$t] ?></td>
<td><?= $avg[$t] ?></td>
<td><?= $percent[$t] ?>%</td>
</tr>

<?php } ?>
</table>

</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Average Rating',
            data: <?= json_encode($data) ?>,
            backgroundColor: [
                '#ff4d4d','#ff944d','#ffd11a','#66cc66','#3399ff'
            ]
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                max: 5
            }
        }
    }
});
</script>

</body>
</html>