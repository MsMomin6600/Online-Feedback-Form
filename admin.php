<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.dashboard {
    background: white;
    width: 350px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
}

button {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    background: #667eea;
    color: white;
    border: none;
}

.danger {
    background: red;
}
</style>

</head>
<body>

<div class="dashboard">

<h2>Admin Dashboard</h2>

<a href="add_question.php"><button>Add Questions</button></a>
<a href="view_responses.php"><button>View Responses</button></a>
<a href="average.php"><button>View Average</button></a>
<a href="rating.php"><button>Rating Table</button></a>
<a href="clear.php"><button class="danger">Clear All</button></a>

</div>

</body>
</html>