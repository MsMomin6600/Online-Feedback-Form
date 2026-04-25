<?php

$conn = mysqli_connect("localhost","root","","teacher_feedback");

$maths = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG((q1+q2+q3+q4+q5)/5) as avg FROM feedback_table"))['avg'];

$daa = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG((q6+q7+q8+q9+q10)/5) as avg FROM feedback_table"))['avg'];

$os = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG((q11+q12+q13+q14+q15)/5) as avg FROM feedback_table"))['avg'];

$jsphp = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG((q16+q17+q18+q19+q20)/5) as avg FROM feedback_table"))['avg'];

$jp = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG((q21+q22+q23+q24+q25)/5) as avg FROM feedback_table"))['avg'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Teacher Rating Chart</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
margin:0;
font-family:Arial;
background:linear-gradient(135deg,#667eea,#764ba2);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
background:white;
padding:40px;
border-radius:15px;
width:70%;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2>Teacher Feedback Rating Chart</h2>

<canvas id="chart"></canvas>

</div>

<script>

const ctx = document.getElementById('chart');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Maths','DAA','OS','JS & PHP','JP'],

datasets: [{

label: 'Average Rating',

data: [
<?php echo round($maths,2); ?>,
<?php echo round($daa,2); ?>,
<?php echo round($os,2); ?>,
<?php echo round($jsphp,2); ?>,
<?php echo round($jp,2); ?>
],

backgroundColor: [
'red',
'blue',
'green',
'orange',
'purple'
]

}]

},

options: {

scales: {

y: {
beginAtZero:true,
max:5
}

}

}

});

</script>

</body>
</html>