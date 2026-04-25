<!DOCTYPE html>
<html>
<head>

<title>Feedback Dashboard</title>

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
width:350px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
text-align:center;
}

h2{
margin-bottom:25px;
}

button{
width:100%;
padding:12px;
margin:10px 0;
font-size:16px;
border:none;
border-radius:6px;
cursor:pointer;
color:white;
}

.btn1{
background:#007bff;
}

.btn2{
background:#28a745;
}

.btn3{
background:#ff9800;
}

.btn4{
background:#dc3545;
}

button:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="container">

<h2>Feedback Dashboard</h2>

<form action="view_responses.php">
<button class="btn1">View Feedback Question Wise</button>
</form>

<form action="view_averagee.php">
<button class="btn2">View Average Feedback</button>
</form>

<form action="teacher_chart.php">
<button class="btn3">View Rating Chart</button>
</form>

<form action="clear.php">
<button class="btn4">Clear All Responses</button>
</form>

</div>

</body>
</html>