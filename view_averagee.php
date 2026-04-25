<?php

$conn = mysqli_connect("localhost","root","","teacher_feedback");

?>

<!DOCTYPE html>
<html>
<head>

<title>Average Feedback</title>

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
box-shadow:0 10px 30px rgba(0,0,0,0.3);
width:70%;
text-align:center;
}

h2{
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
border:2px solid #444;
padding:12px;
text-align:center;
}

th{
background:#667eea;
color:white;
}

tr:nth-child(even){
background:#f2f2f2;
}

tr:hover{
background:#ddd;
}

</style>

</head>

<body>

<div class="container">

<h2>Average Teacher Feedback</h2>

<table>

<tr>
<th>Teacher</th>
<th>Average Rating</th>
</tr>

<?php

$queries = [

"Maths - Saroj Sahoo" =>
"SELECT AVG((q1+q2+q3+q4+q5)/5) AS avg FROM feedback_table",

"DAA - Sheetal Borhade" =>
"SELECT AVG((q6+q7+q8+q9+q10)/5) AS avg FROM feedback_table",

"OS - Priya Wagmare" =>
"SELECT AVG((q11+q12+q13+q14+q15)/5) AS avg FROM feedback_table",

"JS & PHP - Juhi Agarwal" =>
"SELECT AVG((q16+q17+q18+q19+q20)/5) AS avg FROM feedback_table",

"JP - Priyanka Kumbhar" =>
"SELECT AVG((q21+q22+q23+q24+q25)/5) AS avg FROM feedback_table"

];

foreach($queries as $teacher=>$q){

$result=mysqli_query($conn,$q);

$row=mysqli_fetch_assoc($result);

$avg=round($row['avg'],2);

if($avg==""){
$avg="No Feedback";
}

echo "<tr>";
echo "<td>$teacher</td>";
echo "<td>$avg / 5</td>";
echo "</tr>";

}

?>

</table>

</div>

</body>
</html>